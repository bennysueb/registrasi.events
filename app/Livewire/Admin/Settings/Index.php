<?php

namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use App\Models\Setting; // Kita akan buat model ini sebentar lagi
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Config;


class Index extends Component
{
    use WithFileUploads;

    // Properti untuk setiap pengaturan
    public $settings;
    public $appName, $appLogo, $appFavicon, $metaTitle, $metaDescription, $metaKeywords, $contactEmail;

    public $mailHost, $mailPort, $mailUsername, $mailPassword, $mailEncryption, $mailFromAddress, $mailFromName;
    public $testEmailRecipient = '';

    // Properti untuk upload file baru
    public $newLogo;
    public $newFavicon;

    public function mount()
    {
        // Panggil method untuk memuat pengaturan dari database
        $this->loadSettings();
    }

    public function loadSettings()
    {
        // Ambil semua pengaturan, gunakan key sebagai array key agar mudah diakses
        $settings = Setting::all()->keyBy('key');

        // Tetapkan nilai ke properti publik
        $this->appName = $settings['app_name']->value ?? config('app.name');
        $this->appLogo = $settings['app_logo']->value ?? null;
        $this->appFavicon = $settings['app_favicon']->value ?? null;
        $this->metaTitle = $settings['meta_title']->value ?? '';
        $this->metaDescription = $settings['meta_description']->value ?? '';
        $this->metaKeywords = $settings['meta_keywords']->value ?? '';
        $this->contactEmail = $settings['contact_email']->value ?? '';
        $this->testEmailRecipient = auth()->user()->email;

        // Memuat pengaturan email
        $this->mailHost = $settings['mail_host']->value ?? config('mail.mailers.smtp.host');
        $this->mailPort = $settings['mail_port']->value ?? config('mail.mailers.smtp.port');
        $this->mailUsername = $settings['mail_username']->value ?? config('mail.mailers.smtp.username');
        $this->mailPassword = $settings['mail_password']->value ?? config('mail.mailers.smtp.password');
        $this->mailEncryption = $settings['mail_encryption']->value ?? config('mail.mailers.smtp.encryption');
        $this->mailFromAddress = $settings['mail_from_address']->value ?? config('mail.from.address');
        $this->mailFromName = $settings['mail_from_name']->value ?? config('mail.from.name');
    }

    public function save()
    {
        // Validasi input
        $this->validate([
            'appName' => 'required|string|max:255',
            'newLogo' => 'nullable|image|max:1024', // max 1MB
            'newFavicon' => 'nullable|image|mimes:ico,png|max:1024', // max 512KB
            'metaTitle' => 'nullable|string|max:255',
            'metaDescription' => 'nullable|string',
            'metaKeywords' => 'nullable|string',
            'contactEmail' => 'nullable|email',

            // Validasi baru untuk email
            'mailHost' => 'nullable|string',
            'mailPort' => 'nullable|integer',
            'mailUsername' => 'nullable|string',
            'mailPassword' => 'nullable|string',
            'mailEncryption' => 'nullable|string|in:tls,ssl',
            'mailFromAddress' => 'nullable|email',
            'mailFromName' => 'nullable|string',
        ]);

        // Simpan pengaturan teks
        Setting::updateOrCreate(['key' => 'app_name'], ['value' => $this->appName]);
        Setting::updateOrCreate(['key' => 'meta_title'], ['value' => $this->metaTitle]);
        Setting::updateOrCreate(['key' => 'meta_description'], ['value' => $this->metaDescription]);
        Setting::updateOrCreate(['key' => 'meta_keywords'], ['value' => $this->metaKeywords]);
        Setting::updateOrCreate(['key' => 'contact_email'], ['value' => $this->contactEmail]);

        // Menyimpan pengaturan email
        Setting::updateOrCreate(['key' => 'mail_host'], ['value' => $this->mailHost]);
        Setting::updateOrCreate(['key' => 'mail_port'], ['value' => $this->mailPort]);
        Setting::updateOrCreate(['key' => 'mail_username'], ['value' => $this->mailUsername]);
        Setting::updateOrCreate(['key' => 'mail_password'], ['value' => $this->mailPassword]);
        Setting::updateOrCreate(['key' => 'mail_encryption'], ['value' => $this->mailEncryption]);
        Setting::updateOrCreate(['key' => 'mail_from_address'], ['value' => $this->mailFromAddress]);
        Setting::updateOrCreate(['key' => 'mail_from_name'], ['value' => $this->mailFromName]);

        // Proses upload logo jika ada file baru
        if ($this->newLogo) {
            $logoPath = $this->newLogo->store('logos', 'public');
            Setting::updateOrCreate(['key' => 'app_logo'], ['value' => $logoPath]);
        }

        // Proses upload favicon jika ada file baru
        if ($this->newFavicon) {
            $faviconPath = $this->newFavicon->store('favicons', 'public');
            Setting::updateOrCreate(['key' => 'app_favicon'], ['value' => $faviconPath]);
        }

        // Membersihkan cache setelah pengaturan diperbarui
        Artisan::call('cache:clear');

        // Beri pesan sukses
        session()->flash('message', 'Settings saved successfully.');

        // Muat ulang pengaturan untuk menampilkan path file yang baru
        $this->loadSettings();

        // Reset file input
        $this->newLogo = null;
        $this->newFavicon = null;
    }

    public function sendTestEmail()
    {
        // 1. Validasi semua data yang diperlukan
        $this->validate([
            'testEmailRecipient' => 'required|email',
            'mailHost' => 'required|string',
            'mailPort' => 'required|integer',
            'mailUsername' => 'required|string',
            'mailPassword' => 'required|string',
            'mailFromAddress' => 'required|email',
            'mailFromName' => 'required|string',
        ]);

        try {
            // 2. Terapkan pengaturan dari form secara manual ke konfigurasi Laravel
            Config::set('mail.mailers.smtp.host', $this->mailHost);
            Config::set('mail.mailers.smtp.port', $this->mailPort);
            Config::set('mail.mailers.smtp.encryption', $this->mailEncryption);
            Config::set('mail.mailers.smtp.username', $this->mailUsername);
            Config::set('mail.mailers.smtp.password', $this->mailPassword);
            Config::set('mail.from.address', $this->mailFromAddress);
            Config::set('mail.from.name', $this->mailFromName);

            // 3. Ambil alamat email tujuan dari form
            $recipient = $this->testEmailRecipient;

            // 4. Kirim email secara langsung (bukan dispatch job)
            Mail::raw('This is a direct test email from your application to verify the SMTP settings.', function ($message) use ($recipient) {
                $message->to($recipient)
                    ->subject('Direct SMTP Configuration Test');
            });

            // 5. Jika berhasil, tampilkan notifikasi sukses
            session()->flash('mail_success', 'Test email sent successfully to ' . $recipient);
        } catch (\Exception $e) {
            // 6. Jika gagal, tangkap error dan tampilkan pesan
            session()->flash('mail_error', 'Failed to send email. Error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.admin.settings.index')
            ->layout('layouts.app'); // Sesuaikan dengan layout admin Anda
    }
}
