<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ScannerPage extends Component
{
    public function processScan($scannedUuid)
    {
        $scanner = Auth::user();
        $scannedUser = User::where('uuid', $scannedUuid)->first();

        if (!$scannedUser) {
            $this->dispatch('scan-failed', ['error' => 'QR Code not valid.']);
            return;
        }

        if ($scanner->id === $scannedUser->id) {
            $this->dispatch('scan-failed', ['error' => 'You cannot connect with yourself.']);
            return;
        }

        $exhibitor = null;
        $attendee = null;

        if ($scanner->hasRole('Exhibitor') && !$scannedUser->hasRole('Exhibitor')) {
            $exhibitor = $scanner;
            $attendee = $scannedUser;
        } elseif (!$scanner->hasRole('Exhibitor') && $scannedUser->hasRole('Exhibitor')) {
            $exhibitor = $scannedUser;
            $attendee = $scanner;
        } else {
            $this->dispatch('scan-failed', ['error' => 'This QR code is not valid for connection.']);
            return;
        }

        $exhibitor->attendees()->syncWithoutDetaching($attendee->id);

        // Kirim sinyal sukses kembali ke browser
        $this->dispatch('scan-successful', ['exhibitorName' => $exhibitor->nama_instansi]);
    }

    public function render()
    {
        return view('livewire.scanner-page')->layout('layouts.app');
    }
}
