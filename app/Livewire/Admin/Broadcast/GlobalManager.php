<?php

namespace App\Livewire\Admin\Broadcast;

use App\Models\EventEmailTemplate;
use App\Models\Registration;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\GlobalBroadcastMail;

class GlobalManager extends Component
{
    use WithFileUploads, WithPagination;

    // Properti untuk form modal
    public $showModal = false;
    public $editingTemplateId;
    public $subject;
    public $content;
    public $banner;
    public $existingBannerPath;

    // Properti untuk modal pengiriman
    public $showSendModal = false;
    public $templateToSendId;
    public $sendTarget = 'test';
    public $testEmail;
    public $totalRecipients = 0;

    protected $rules = [
        'subject' => 'required|string|max:255',
        'content' => 'required|string',
        'banner' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->testEmail = auth()->user()->email;
        $this->totalRecipients = Registration::distinct()->count('email');
    }

    public function create()
    {
        $this->resetForm();
        $this->showModal = true;
        $this->dispatch('init-create-modal');
    }

    public function edit($templateId)
    {
        $template = EventEmailTemplate::findOrFail($templateId);
        $this->editingTemplateId = $template->id;
        $this->subject = $template->subject;
        $this->content = $template->content;
        $this->existingBannerPath = $template->banner_path;

        $this->showModal = true;
        $this->dispatch('set-content', content: $this->content);
    }

    public function save()
    {
        $this->validate();

        $data = [
            'event_id' => null, // Selalu NULL karena ini template global
            'subject' => $this->subject,
            'content' => $this->content,
        ];

        if ($this->banner) {
            if ($this->editingTemplateId && $this->existingBannerPath) {
                Storage::disk('public')->delete($this->existingBannerPath);
            }
            $data['banner_path'] = $this->banner->store('email-banners', 'public');
        }

        EventEmailTemplate::updateOrCreate(['id' => $this->editingTemplateId], $data);

        session()->flash('message', 'Template global berhasil disimpan.');
        $this->closeModal();
    }

    public function delete($templateId)
    {
        $template = EventEmailTemplate::findOrFail($templateId);
        if ($template->banner_path) {
            Storage::disk('public')->delete($template->banner_path);
        }
        $template->delete();
        session()->flash('message', 'Template global berhasil dihapus.');
    }

    public function openSendModal($templateId)
    {
        $this->templateToSendId = $templateId;
        $this->showSendModal = true;
    }

    public function sendEmail()
    {
        $this->validate([
            'testEmail' => 'required_if:sendTarget,test|email',
        ]);

        $template = EventEmailTemplate::find($this->templateToSendId);
        if (!$template) {
            session()->flash('error', 'Template tidak ditemukan.');
            return;
        }

        if ($this->sendTarget === 'test') {
            $testRecipient = (object)[
                'name' => auth()->user()->name,
                'email' => $this->testEmail,
            ];
            Mail::to($this->testEmail)->queue(new GlobalBroadcastMail($template, $testRecipient));
            session()->flash('message', 'Email tes berhasil dikirim ke ' . $this->testEmail);
        } elseif ($this->sendTarget === 'all') {
            // Ambil semua pendaftar unik
            $recipients = Registration::query()
                ->select('name', 'email')
                ->groupBy('email')
                ->get();

            foreach ($recipients as $recipient) {
                Mail::to($recipient->email)->queue(new GlobalBroadcastMail($template, $recipient));
            }
            session()->flash('message', 'Broadcast email sedang diproses untuk ' . $recipients->count() . ' penerima.');
        }

        $this->showSendModal = false;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingTemplateId = null;
        $this->subject = '';
        $this->content = '';
        $this->banner = null;
        $this->existingBannerPath = null;
    }

    public function render()
    {
        $templates = EventEmailTemplate::whereNull('event_id')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.broadcast.global-manager', [
            'templates' => $templates
        ])->layout('layouts.app');
    }
}
