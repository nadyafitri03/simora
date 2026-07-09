<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Attendance;

class UserController extends Controller
{
   public function dashboard()
{
    $userId = Auth::id();

    $presensi = Attendance::with('event')
        ->where('user_id', $userId)
        ->orderByDesc('waktu_presensi')
        ->get();

    foreach ($presensi as $p) {
        \Log::info('EVENT DEBUG', [
            'kegiatan' => $p->event->event_name ?? 'null',
            'ormawa'   => $p->event->organizer_name ?? 'null',
        ]);
    }

    return view('user.dashboard', [
        'presensi' => $presensi
    ]);
}

}
