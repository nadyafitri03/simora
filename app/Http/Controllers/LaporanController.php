<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class LaporanController extends Controller
{
    public function index()
    {
        $data = DB::table('presensis')
            ->join('tbl_users', 'presensis.user_id', '=', 'tbl_users.user_id')
            ->join('events', 'presensis.event_id', '=', 'events.event_id')
            ->select(
                'tbl_users.nama',
                'tbl_users.nim',
                'events.event_name as event_name',
                'presensis.waktu_hadir'
            )
            ->orderBy('presensis.created_at', 'desc')
            ->get();

        return view('admin.laporan', compact('data'));
    }

    public function exportPdf()
    {
        $data = DB::table('presensis')
            ->join('tbl_users', 'presensis.user_id', '=', 'tbl_users.user_id')
            ->join('events', 'presensis.event_id', '=', 'events.event_id')
            ->select(
                'tbl_users.nama',
                'tbl_users.nim',
                'events.event_name as event_name',
                'presensis.waktu_hadir'
            )
            ->orderBy('presensis.created_at', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.laporan_pdf', compact('data'));
        return $pdf->download('laporan_kehadiran.pdf');
    }

    public function laporanEvent($id)
{
    $event = DB::table('events')->where('event_id', $id)->first();

    $data = DB::table('attendance')
        ->join('tbl_users', 'attendance.user_id', '=', 'tbl_users.user_id')
        ->where('attendance.event_id', $id)
        ->select('tbl_users.nama', 'tbl_users.nim', 'attendance.status', 'attendance.waktu_presensi')
        ->get();

    return view('admin.laporan_event', compact('event', 'data'));
}

}
