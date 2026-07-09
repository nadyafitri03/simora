<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PresensiController extends Controller
{
    public function scan($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $event = Event::findOrFail($id);
        $userId = Auth::id();

        // Cek apakah user sudah presensi
        $cekPresensi = Attendance::where('event_id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($cekPresensi) {
            return redirect()->route('presensi.riwayat')->with('message', 'Kamu sudah melakukan presensi.');
        }

        // Simpan presensi
        Attendance::create([
            'event_id' => $id,
            'user_id' => $userId,
            'status' => 'Hadir',
            'waktu_presensi' => now(),
        ]);

        return redirect()->route('presensi.riwayat')->with('message', 'Presensi berhasil!');
    }

    public function riwayat()
    {
        $userId = Auth::id();

        $presensi = DB::table('attendance')
            ->join('events', 'attendance.event_id', '=', 'events.event_id')
            ->select(
                'events.event_name',
                'events.organizer_name',
                'events.event_date',
                'attendance.status',
                'attendance.waktu_presensi'
            )
            ->where('attendance.user_id', $userId)
            ->orderBy('events.event_date', 'desc')
            ->get();

        return view('presensi.riwayat', compact('presensi'));
    }
}
