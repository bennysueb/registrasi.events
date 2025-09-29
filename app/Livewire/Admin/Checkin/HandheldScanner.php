<?php

namespace App\Livewire\Admin\Checkin;

use App\Models\Event;
use App\Models\Registration;
use Livewire\Component;

class HandheldScanner extends Component
{
    public Event $event;
    public $manualUuid = '';

    public function mount(Event $event)
    {
        $this->event = $event;
    }

    public function checkIn()
    {
        $uuid = basename($this->manualUuid);
        $registration = Registration::where('uuid', $uuid)->first();

        if (!$registration || $registration->event_id !== $this->event->id) {
            session()->flash('error', 'TICKET NOT FOUND OR INVALID.');
            $this->manualUuid = '';
            $this->dispatch('refocus-scanner-input');
            return;
        }
        if ($registration->checked_in_at) {
            session()->flash('warning', $registration->name . ' has already been checked in.');
            $this->manualUuid = '';
            $this->dispatch('refocus-scanner-input');
            return;
        }
        $registration->update(['checked_in_at' => now()]);
        session()->flash('success', 'Success! Welcome, ' . $registration->name);
        $this->manualUuid = '';
        $this->dispatch('refocus-scanner-input');
    }

    public function render()
    {
        return view('livewire.admin.checkin.handheld-scanner')->layout('layouts.app');
    }
}
