<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Attendance;

class QRScanController extends Controller
{
    /**
     * Menampilkan halaman untuk scan QR Code.
     */
    public function index()
    {
        return view('user.scan');
    }

    /**
     * Menyimpan data presensi berdasarkan hasil scan QR Code.
     */
    public function store(Request $request)
    {
        try {
            $qrData = $request->input('qr_data');
            $userId = Auth::id();

            // Misal QR berisi kode event
            $event = Event::where('qr_code', $qrData)->first();

            if (!$event) {
                return back()->with('error', 'QR Code tidak valid.');
            }

            // Cek apakah user sudah presensi
            $existing = Attendance::where('user_id', $userId)
                ->where('event_id', $event->id)
                ->first();

            if ($existing) {
                return back()->with('message', 'Kamu sudah presensi sebelumnya.');
            }

            Attendance::create([
                'user_id' => $userId,
                'event_id' => $event->id,
                'waktu_presensi' => now(),
                'status' => 'Hadir',
            ]);

            return back()->with('success', 'Presensi berhasil!');
        } catch (\Exception $e) {
            Log::error('Presensi gagal: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mencatat presensi.');
        }
    }

    /**
     * Menampilkan riwayat presensi user yang sedang login.
     */
    public function riwayat()
    {
        $userId = Auth::id();

        $data = DB::table('attendance')
            ->join('events', 'attendance.event_id', '=', 'events.event_id')
            ->where('attendance.user_id', $userId)
            ->select(
                'events.event_name',
                'events.organizer_name',
                'events.event_date',
                'attendance.status',
                'attendance.waktu_presensi'
            )
            ->orderBy('events.event_date', 'desc')
            ->get();

        return view('riwayat', ['presensi' => $data]);
    }

    /**
     * Dashboard user — bisa menampilkan halaman scan atau riwayat presensi.
     */
    public function dashboard(Request $request)
    {
        $page = $request->query('page', 'riwayat');
        $presensi = collect();

        if ($page === 'riwayat') {
            $userId = Auth::id();

            $presensi = DB::table('attendance')
                ->join('events', 'attendance.event_id', '=', 'events.event_id')
                ->where('attendance.user_id', $userId)
                ->select(
                    'events.event_name',
                    'events.organizer_name',
                    'events.event_date',
                    'attendance.status'
                )
                ->orderBy('events.event_date', 'desc')
                ->get();
        }

        return view('user.dashboard', compact('page', 'presensi'));
    }
}
