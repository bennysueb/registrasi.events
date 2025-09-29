<?php

namespace App\Livewire;

use App\Models\Event;
use App\Models\User;
use App\Models\Registration;
use App\Notifications\NewRegistrationNotification;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationConfirmationMail;
use Illuminate\Support\Facades\Log;



class EventRegistrationForm extends Component
{
    use WithFileUploads;


    public Event $event;
    // Properti untuk field standar
    public $name = '';
    public $email = '';
    public $phone_number = '';
    // Properti untuk field kustom
    public array $formData = [];
    public bool $success = false;
    public array $combinedFields = [];

    public $attendance_type = 'offline'; // Default 'offline', akan relevan jika event hybrid



    public function mount()
    {
        // Inisialisasi formData untuk field dari InquiryForm (jika ada)
        if ($this->event->inquiryForm) {
            foreach ($this->event->inquiryForm->fields as $field) {
                $this->formData[$field['name']] = '';
            }
        }

        // BARU: Inisialisasi formData untuk field tambahan dari field_config (jika ada)
        if (!empty($this->event->field_config)) {
            foreach ($this->event->field_config as $fieldName => $config) {
                if ($config['active']) {
                    $this->formData[$fieldName] = '';
                }
            }
        }

        // Isi otomatis jika user sudah login
        if (auth()->check()) {
            $user = auth()->user();
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone_number = $user->phone_number;
        }

        $fieldConfig = $this->event->field_config ?? [];
        $this->combinedFields = [];
        $processedConfigFields = [];

        // Prioritas 1: Proses field tambahan dari field_config
        foreach ($fieldConfig as $name => $config) {
            if ($config['active']) {
                $this->formData[$name] = '';

                $type = match ($name) {
                    'tipe_instansi' => 'select',
                    'alamat'        => 'textarea',
                    'tanda_tangan'  => 'signature',
                    default         => 'text',
                };

                $options = [];
                if ($name === 'tipe_instansi' && !empty($config['options'])) {
                    $options = array_map('trim', explode(',', $config['options']));
                }

                // ==========================================================
                // --- INI ADALAH PERBAIKANNYA ---
                // Secara eksplisit tambahkan 'Others' ke dalam array options
                if ($name === 'tipe_instansi') {
                    $options[] = 'Others';
                }
                // ==========================================================

                $this->combinedFields[] = [
                    'name' => $name,
                    'label' => Str::title(str_replace('_', ' ', $name)),
                    'type' => $type,
                    'options' => $options,
                    'required' => $config['required'],
                ];
                $processedConfigFields[] = $name;
            }
        }

        // Prioritas 2: Proses field kustom dari InquiryForm (tidak berubah)
        if ($this->event->inquiryForm) {
            foreach ($this->event->inquiryForm->fields as $field) {
                if (!in_array($field['name'], $processedConfigFields)) {
                    $this->formData[$field['name']] = '';
                    $this->combinedFields[] = $field;
                }
            }
        }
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

    public function register()
    {
        // Cek kuota dan validasi (logika ini sudah bagus dan tidak berubah)
        if ($this->event->quota > 0 && $this->event->remaining_quota <= 0) {
            session()->flash('error', 'Sorry, the registration quota for this event is full.');
            return;
        }

        // ... (validasi lainnya tetap di sini) ...
        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('registrations')->where('event_id', $this->event->id)],
            'phone_number' => 'nullable|string|max:20',
        ];
        if ($this->event->type === 'hybrid') {
            $rules['attendance_type'] = 'required|in:offline,online';
        }
        $this->validate($rules);

        // --- VALIDASI DINAMIS ---
        $customRules = [];
        $fieldConfig = $this->event->field_config ?? [];

        // Validasi untuk field tambahan dari field_config
        foreach ($fieldConfig as $fieldName => $config) {
            if ($config['active'] && $config['required']) {
                $customRules['formData.' . $fieldName] = 'required';

                if ($fieldName === 'tipe_instansi' && ($this->formData['tipe_instansi'] ?? '') === 'others') {
                    $customRules['formData.tipe_instansi_other'] = 'required';
                }
            }
        }

        // Validasi untuk field dari InquiryForm (jika ada)
        if ($this->event->inquiryForm) {
            foreach ($this->event->inquiryForm->fields as $field) {
                if ($field['required']) {
                    $customRules['formData.' . $field['name']] = 'required';
                }
            }
        }

        // Jalankan validasi dinamis jika ada aturannya
        if (!empty($customRules)) {
            $this->validate($customRules);
        }

        // --- PROSES PENYIMPANAN YANG DISEMPURNAKAN ---

        // 1. Siapkan data dasar untuk pendaftaran
        $registrationData = [
            'event_id' => $this->event->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'data' => $this->formData,
            'user_id' => null, // Default user_id adalah null untuk tamu
            'attendance_type' => $this->event->type === 'hybrid' ? $this->attendance_type : $this->event->type,
        ];

        // 2. BARU: Cari pengguna yang sudah ada berdasarkan email yang diinput
        $existingUser = User::where('email', $this->email)->first();

        // 3. BARU: Jika pengguna ditemukan, hubungkan pendaftaran ini dengan akunnya
        if ($existingUser) {
            $registrationData['user_id'] = $existingUser->id;
        }

        // 4. Gunakan ::create() untuk menyimpan data ke database
        $newRegistration = Registration::create($registrationData);

        $this->updateUserProfileFromRegistration($newRegistration);

        // 5. Kirim email konfirmasi
        try {
            // Cek apakah event ini punya template konfirmasi resmi yang sudah dipilih
            if ($this->event->confirmation_template_id) {
                // Ambil template tersebut dari database
                $template = \App\Models\EventEmailTemplate::find($this->event->confirmation_template_id);
                if ($template) {
                    // Kirim email menggunakan Mailable dinamis yang sudah kita buat
                    Mail::to($newRegistration->email)->queue(new \App\Mail\DynamicBroadcastMail($template, $newRegistration));
                }
            }
        } catch (\Exception $e) {
            // Jika email gagal, jangan hentikan proses. Cukup catat errornya.
            Log::error('Dynamic Confirmation Email Failed from Guest Form: ' . $e->getMessage());
        }

        // 6. Kirim notifikasi ke admin (opsional)
        // ...

        return $this->redirectRoute('events.register.success', [
            'event' => $this->event,
            'registration' => $newRegistration
        ]);
    }


    public function render()
    {
        return view('livewire.event-registration-form');
    }
}
