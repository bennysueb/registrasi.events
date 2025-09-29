<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;

class OnlineCheckinController extends Controller
{
    // Method untuk menampilkan halaman form check-in
    public function show(Event $event)
    {
        // Pastikan hanya event online/hybrid yang bisa diakses
        if ($event->type === 'offline') {
            abort(404);
        }
        return view('online-checkin.show', ['event' => $event]);
    }

    // Method untuk memproses form check-in
    public function store(Request $request, Event $event)
    {
        $request->validate(['email' => 'required|email']);

        // 1. BLOK KODE UNTUK MENGECEK WAKTU SUDAH DIHAPUS
        /*
    $checkinStart = $event->start_date->subMinutes(30);
    $checkinEnd = $event->end_date;
    if (!now()->between($checkinStart, $checkinEnd)) {
        return back()->with('error', 'Check-in window is not open yet or has already closed.');
    }
    */

        // 2. Cari pendaftaran berdasarkan event dan email
        $registration = Registration::where('event_id', $event->id)
            ->where('email', $request->email)
            ->first();

        if (!$registration) {
            return back()->with('error', 'This email is not registered for this event.');
        }

        // 3. Pastikan pendaftar ini adalah peserta online (jika eventnya hybrid)
        if ($event->type === 'hybrid' && $registration->attendance_type !== 'online') {
            return back()->with('error', 'This registration is for offline attendance.');
        }

        // 4. Cek apakah sudah pernah check-in
        if ($registration->checked_in_at) {
            return back()->with('error', 'This email has already been checked in at ' . $registration->checked_in_at->format('H:i T'));
        }

        // 5. Jika semua valid, lakukan check-in
        $registration->update(['checked_in_at' => now()]);

        // 6. Arahkan ke halaman sukses
        return redirect()->route('online.checkin.success', $registration->uuid);
    }

    // Method untuk menampilkan halaman sukses
    public function success(Registration $registration)
    {
        return view('online-checkin.success', ['registration' => $registration]);
    }
}
