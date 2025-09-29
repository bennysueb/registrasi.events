<?php

namespace App\Livewire\Exhibitor;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Dashboard extends Component
{
    use WithPagination;

    public $user;
    // public $qrCode; // <-- HAPUS ATAU BERI KOMENTAR PADA PROPERTI INI

    /**
     * Method ini berjalan saat komponen dimuat.
     */
    public function mount()
    {
        // Cukup ambil data user yang sedang login
        $this->user = Auth::user();

        // JANGAN buat QR Code di sini
    }

    /**
     * Render tampilan.
     */
    public function render()
    {
        // Ambil data peserta yang terhubung dengan exhibitor ini
        $attendees = $this->user->attendees()->paginate(10);

        // ======================================================
        // BARU: Buat QR Code di sini, langsung di dalam render()
        // ======================================================
        $url = route('scan.connect', ['uuid' => $this->user->uuid]);
        $qrCode = QrCode::size(300)->generate($url);


        return view('livewire.exhibitor.dashboard', [
            'attendees' => $attendees,
            'qrCode' => $qrCode, // Kirim QR code sebagai variabel biasa ke view
        ])
            ->layout('layouts.app');
    }
}
