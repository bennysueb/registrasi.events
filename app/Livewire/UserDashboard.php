<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\User;
use App\Models\InquiryForm;
use App\Models\InquiryFormSubmission;
use App\Models\InquiryFormField;
use Carbon\Carbon;

class UserDashboard extends Component
{
    // Properti untuk menampung semua event yang akan ditampilkan
    public $allEvents;

    // Properti untuk menyimpan ID event yang sudah diikuti pengguna
    public $myRegistrations;

    // Properti untuk menangani modal form kustom
    public $showCustomFieldsModal = false;
    public ?Event $eventToRegister = null;
    public $customFormData = [];

    public $showAttendanceTypeModal = false;
    public ?Event $eventForAttendanceChoice = null;
    public $selectedAttendanceType = '';

    /**
     * Method ini berjalan saat komponen pertama kali dimuat.
     * Kita gunakan untuk mengambil semua data awal.
     */
    public function mount()
    {
        // Ambil semua event yang aktif dan akan datang
        $this->allEvents = Event::where('is_active', true)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        // Ambil ID event yang sudah diikuti oleh pengguna yang sedang login
        $this->myRegistrations = Auth::user()->registrations()->get()->keyBy('event_id');
    }

    private function refreshMyRegistrations()
    {
        // Fungsi ini akan dipanggil setelah registrasi berhasil
        $this->myRegistrations = Auth::user()->registrations()->get()->keyBy('event_id');
    }


    /**
     * Method ini dipanggil saat pengguna mengklik tombol "Ikuti Event".
     */
    public function joinEvent($eventId)
    {
        $event = Event::findOrFail($eventId);
        $user = Auth::user();

        // LANGKAH 1: Cek apakah pengguna sudah terdaftar
        $isAlreadyRegistered = Registration::where('event_id', $event->id)
            ->where('email', $user->email)
            ->exists();

        if ($isAlreadyRegistered) {
            session()->flash('error', 'You are already registered for this event.');
            return;
        }

        // LANGKAH 2: Cek kuota
        if ($event->quota > 0 && $event->remaining_quota <= 0) {
            session()->flash('error', 'Sorry, the registration quota for this event is full.');
            return;
        }

        // LANGKAH 3: Cek tipe event untuk menentukan alur selanjutnya
        if ($event->type === 'hybrid') {
            // Jika hybrid, tampilkan modal untuk memilih tipe kehadiran
            $this->eventForAttendanceChoice = $event;
            $this->selectedAttendanceType = 'online'; // Pilihan default
            $this->showAttendanceTypeModal = true;
        } else {
            // Jika online atau offline, langsung proses pendaftaran
            $this->processRegistration($event, $event->type);
        }
    }


    public function submitAttendanceType()
    {
        $this->validate(['selectedAttendanceType' => 'required|in:online,offline']);

        $this->processRegistration($this->eventForAttendanceChoice, $this->selectedAttendanceType);

        $this->showAttendanceTypeModal = false;
        $this->reset('eventForAttendanceChoice', 'selectedAttendanceType');
    }

    private function processRegistration(Event $event, $attendanceType)
    {
        $user = Auth::user();

        // Cek apakah ada field kustom yang wajib diisi
        $requiredFields = [];
        if ($event->inquiryForm) {
            foreach ($event->inquiryForm->fields as $field) {
                if ($field['required']) {
                    $requiredFields[] = $field;
                }
            }
        }

        if (empty($requiredFields)) {
            // KASUS A: TIDAK ADA form kustom, langsung daftarkan pengguna
            Registration::create([
                'event_id' => $event->id,
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'data' => [],
                'attendance_type' => $attendanceType, // Simpan tipe kehadiran
            ]);

            if ($event->confirmation_template_id) {
                $template = \App\Models\EventEmailTemplate::find($event->confirmation_template_id);
                if ($template) {
                    Mail::to($newRegistration->email)->queue(new \App\Mail\DynamicBroadcastMail($template, $newRegistration));
                }
            }

            $this->refreshMyRegistrations();
            session()->flash('message', 'You have successfully registered for ' . $event->name . '!');
            $this->dispatch('$refresh');
        } else {
            // KASUS B: ADA form kustom, tampilkan modalnya
            $this->eventToRegister = $event;
            $this->customFormData['attendance_type'] = $attendanceType; // Simpan tipe kehadiran untuk nanti
            foreach ($requiredFields as $field) {
                $this->customFormData[$field['name']] = '';
            }
            $this->showCustomFieldsModal = true;

            $this->dispatch('custom-form-modal-shown');
        }
    }


    /**
     * Method ini dipanggil saat form di dalam modal di-submit.
     */
    public function submitCustomFields()
    {
        $user = Auth::user();
        $event = $this->eventToRegister;

        $attendanceType = $this->customFormData['attendance_type'];
        unset($this->customFormData['attendance_type']);

        // Validasi field kustom
        $rules = [];
        foreach ($event->inquiryForm->fields as $field) {
            if ($field['required']) {
                $rules['customFormData.' . $field['name']] = ['required'];
            }
        }
        $this->validate($rules);

        // Buat pendaftaran baru dengan data dari akun dan form kustom
        $newRegistration = Registration::create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone_number' => $user->phone_number,
            'data' => $this->customFormData,
            'attendance_type' => $attendanceType,
        ]);

        if ($event->confirmation_template_id) {
            $template = \App\Models\EventEmailTemplate::find($event->confirmation_template_id);
            if ($template) {
                Mail::to($newRegistration->email)->queue(new \App\Mail\DynamicBroadcastMail($template, $newRegistration));
            }
        }

        $this->updateUserProfileFromRegistration($newRegistration);
        // Tutup modal, reset properti, dan beri notifikasi
        $this->showCustomFieldsModal = false;
        $this->refreshMyRegistrations(); // Panggil fungsi refresh
        $this->reset(['eventToRegister', 'customFormData']);
        session()->flash('message', 'You have successfully registered for ' . $event->name . '!');

        $this->dispatch('$refresh');
    }

    private function updateUserProfileFromRegistration(Registration $registration)
    {
        // Cek apakah pendaftaran ini terhubung ke seorang pengguna
        if ($user = $registration->user) {
            // Daftar field yang ingin kita sinkronkan
            $fieldsToSync = ['nama_instansi', 'tipe_instansi', 'jabatan', 'alamat', 'tanda_tangan', 'phone_number'];

            $profileNeedsUpdate = false;

            foreach ($fieldsToSync as $field) {
                // Cek jika field di profil pengguna masih kosong DAN ada data baru dari form
                if (empty($user->{$field}) && !empty($registration->{$field} ?? $registration->data[$field] ?? null)) {

                    // Ambil data baru
                    $newData = $registration->{$field} ?? $registration->data[$field];

                    // Update properti di model User
                    $user->{$field} = $newData;
                    $profileNeedsUpdate = true;
                }
            }

            // Simpan ke database hanya jika ada perubahan
            if ($profileNeedsUpdate) {
                $user->save();
            }
        }
    }
    /**
     * Render tampilan.
     */
    public function render()
    {
        return view('livewire.user-dashboard')->layout('layouts.app');
    }
}
