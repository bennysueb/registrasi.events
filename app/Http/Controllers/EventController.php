<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // Method untuk menampilkan daftar semua event aktif
    public function index()
    {
        $events = Event::where('is_active', true)
            ->where('start_date', '>=', now())
            ->orderBy('start_date', 'asc')
            ->get();

        return view('event.index', ['events' => $events]);
    }

    // Method untuk menampilkan satu event berdasarkan slug
    public function show(Event $event)
    {
        // Pastikan hanya event aktif yang bisa diakses
        if (!$event->is_active) {
            abort(404);
        }

        return view('event.show', ['event' => $event]);
    }
}
