<?php

namespace App\Livewire\Admin\Checkin;

use App\Models\Event;
use App\Models\Registration;
use Livewire\Component;

class CameraScanner extends Component
{
    public Event $event;
    public $lastScanned = [];
    public $manualUuid = ''; // Untuk input handheld scanner

    public function mount(Event $event)
    {
        $this->event = $event;
    }

    // Method untuk input manual dari handheld scanner
    public function manualCheckIn()
    {
        $this->checkIn($this->manualUuid);
        $this->manualUuid = ''; // Kosongkan input setelah submit
    }

    public function checkIn($inputValue)
    {
        if (empty($inputValue)) {
            return;
        }

        // BARIS BARU: Ambil bagian terakhir dari URL/path
        $uuid = basename($inputValue);

        $registration = Registration::where('uuid', $uuid)->first();

        if (!$registration) {
            $this->lastScanned = ['status' => 'error', 'message' => 'TIKET TIDAK DITEMUKAN.'];
            $this->dispatch('scan-failed');
            return;
        }

        if ($registration->event_id !== $this->event->id) {
            $this->lastScanned = ['status' => 'error', 'message' => 'TIKET INI UNTUK EVENT YANG BERBEDA.'];
            $this->dispatch('scan-failed');
            return;
        }

        if ($registration->checked_in_at) {
            $this->lastScanned = ['status' => 'warning', 'message' => $registration->name . ' SUDAH PERNAH CHECK-IN pada ' . $registration->checked_in_at->format('d M Y, H:i:s')];
            $this->dispatch('scan-failed');
            $this->dispatch('scan-finished');
            return;
        }

        $registration->update(['checked_in_at' => now()]);
        $this->lastScanned = ['status' => 'success', 'message' => 'BERHASIL! Selamat datang, ' . $registration->name];

        $this->dispatch('scan-successful');
        $this->dispatch('scan-finished');
    }

    public function render()
    {
        return view('livewire.admin.checkin.camera-scanner')->layout('layouts.app');
    }
}
