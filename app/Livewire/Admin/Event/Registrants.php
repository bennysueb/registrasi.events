<?php

namespace App\Livewire\Admin\Event;

use App\Models\Event;
use Livewire\Component;
use Livewire\WithPagination;
use App\Mail\EventBroadcastMail;
use Illuminate\Support\Facades\Mail;
use App\Models\Registration;
use App\Jobs\SendEventBroadcast;
use App\Exports\RegistrantsExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Mail\FeedbackInvitationMail;
use App\Models\BroadcastTemplate;


class Registrants extends Component
{
    use WithPagination;

    public $search = '';
    public Event $event;
    public $broadcastSubject = '';
    public $broadcastContent = '';

    public $selectedRegistrants = [];
    public $selectAll = false;

    public $templates;

    public function mount(Event $event)
    {
        $this->event = $event;
        $this->templates = $this->event->broadcastTemplates;
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatedSelectAll($value)
    {
        if ($value) {
            // Jika dicentang, ambil semua ID pendaftar di halaman saat ini
            $this->selectedRegistrants = $this->event->registrations()
                ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
                ->pluck('id')->map(fn($id) => (string)$id);
        } else {
            // Jika tidak dicentang, kosongkan pilihan
            $this->selectedRegistrants = [];
        }
    }

    public function render()
    {
        $registrants = $this->event->registrations()
            ->when($this->search, fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
            ->latest()
            ->paginate(20);

        // Jika user pindah halaman, reset "Select All"
        if (!in_array($this->selectAll, [true, false])) {
            $this->selectAll = false;
            $this->selectedRegistrants = [];
        }

        return view('livewire.admin.event.registrants', [
            'registrants' => $registrants
        ])->layout('layouts.app');
    }

    public function sendBroadcast()
    {
        $this->validate([
            'broadcastSubject' => 'required|string',
            'broadcastContent' => 'required|string',
            'selectedRegistrants' => 'required|array|min:1'
        ], [
            'selectedRegistrants.required' => 'Please select at least one registrant.'
        ]);

        $recipients = Registration::whereIn('id', $this->selectedRegistrants)->get();

        foreach ($recipients as $recipient) {
            // --- MULAI PERUBAHAN ---
            // 1. Siapkan data asli untuk mengganti placeholder
            $placeholders = [
                '[nama_peserta]'      => $recipient->name,
                '[nama_event]'        => $this->event->name,
                '[link_event_detail]' => route('events.show', $this->event),
                '[nama_instansi]'     => $recipient->user->nama_instansi ?? $recipient->data['nama_instansi'] ?? 'N/A',
                '[jabatan]'           => $recipient->user->jabatan ?? $recipient->data['jabatan'] ?? 'N/A',
                '[link_sertifikat]'   => route('admin.certificate.download', $recipient),
                '[link_e_tiket]'      => route('tickets.qrcode', $recipient->uuid),
                '[link_check_in]'     => route('checkin.scan', $recipient->uuid),
                '[link_feedback]'     => $this->event->is_feedback_active ? route('feedback.show', ['event' => $this->event, 'registration' => $recipient->uuid]) : '#',
            ];

            // 2. Ganti placeholder di subject dan content
            $finalSubject = str_replace(array_keys($placeholders), array_values($placeholders), $this->broadcastSubject);
            $finalContent = str_replace(array_keys($placeholders), array_values($placeholders), $this->broadcastContent);

            // 3. Logika untuk tombol aksi dinamis
            $isOnlineAttendance = ($this->event->type === 'online') ||
                ($this->event->type === 'hybrid' && $recipient->attendance_type === 'online');

            if ($isOnlineAttendance) {
                $actionUrl = $this->event->meeting_link;
                $actionText = 'Gabung Event Online';
            } else {
                $actionUrl = route('tickets.qrcode', $recipient->uuid);
                $actionText = 'Lihat E-Tiket Anda';
            }

            // Buat HTML untuk tombol dan ganti placeholder [tombol_aksi]
            $actionButtonHtml = '<a href="' . $actionUrl . '" style="background-color: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;">' . $actionText . '</a>';
            $finalContent = str_replace('[tombol_aksi]', $actionButtonHtml, $finalContent);

            // 4. Kirim email dengan konten yang sudah diubah
            Mail::to($recipient->email)->send(new EventBroadcastMail($finalSubject, $finalContent));
            // --- SELESAI PERUBAHAN ---
        }

        $this->broadcastSubject = '';
        $this->broadcastContent = '';
        $this->selectedRegistrants = [];
        $this->selectAll = false;

        session()->flash('message', 'Email broadcast has been sent to ' . $recipients->count() . ' selected registrants.');
    }

    public function toggleCheckIn($registrationId)
    {
        $registration = Registration::findOrFail($registrationId);

        if ($registration->checked_in_at) {
            // Jika sudah check-in, batalkan (set ke null)
            $registration->update(['checked_in_at' => null]);
            session()->flash('message', $registration->name . "'s check-in has been undone.");
        } else {
            // Jika belum, lakukan check-in
            $registration->update(['checked_in_at' => now()]);
            session()->flash('message', $registration->name . ' has been checked in successfully.');
        }
    }

    public function sendFeedbackLink($registrationId)
    {
        $registration = Registration::findOrFail($registrationId);

        // Keamanan: Pastikan hanya yang sudah check-in dan belum pernah dikirimi email
        if (!$registration->checked_in_at) {
            session()->flash('message', 'Error: Participant has not checked in yet.');
            return;
        }

        if ($registration->feedback_email_sent_at) {
            session()->flash('message', 'Info: Feedback link has already been sent to this participant.');
            return;
        }

        // Kirim email menggunakan Mailable yang baru kita buat
        Mail::to($registration->email)->send(new FeedbackInvitationMail($this->event, $registration));

        // Tandai bahwa email sudah terkirim dengan mengisi timestamp
        $registration->update(['feedback_email_sent_at' => now()]);

        session()->flash('message', 'Feedback invitation has been sent to ' . $registration->name);
    }

    public function saveTemplate()
    {
        $this->validate([
            'broadcastSubject' => 'required|string|max:255',
            'broadcastContent' => 'required|string',
        ]);

        // Logika "Update or Create" yang kita diskusikan
        $this->event->broadcastTemplates()->updateOrCreate(
            ['subject' => $this->broadcastSubject], // Kondisi untuk mencari
            ['content' => $this->broadcastContent]  // Data untuk diupdate atau dibuat
        );

        $this->templates = $this->event->broadcastTemplates()->get(); // Refresh daftar template
        session()->flash('message', 'Template "' . $this->broadcastSubject . '" has been saved.');
    }

    public function loadTemplate($templateId)
    {
        $template = BroadcastTemplate::findOrFail($templateId);
        $this->broadcastSubject = $template->subject;
        $this->broadcastContent = $template->content;

        // Kirim event ke browser untuk update CKEditor
        $this->dispatch('template-loaded', content: $this->broadcastContent);
        session()->flash('message', 'Template "' . $template->subject . '" has been loaded.');
    }

    public function deleteTemplate($templateId)
    {
        // Pastikan template yang dihapus milik event ini demi keamanan
        BroadcastTemplate::where('id', $templateId)->where('event_id', $this->event->id)->delete();
        $this->templates = $this->event->broadcastTemplates()->get(); // Refresh daftar template
        session()->flash('message', 'Template has been deleted.');
    }

    // --- METHOD BARU UNTUK EXPORT ---
    public function export()
    {
        $fileName = 'registrants-' . $this->event->slug . '-' . now()->format('Y-m-d') . '.xlsx';

        return Excel::download(new RegistrantsExport($this->event), $fileName);
    }
}
