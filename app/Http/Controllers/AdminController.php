<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Event;

class AdminController extends Controller
{
    /**
     * Menampilkan halaman dashboard admin.
     */
    public function dashboard()
    {
        // Statistik utama
    $jumlahAcara = Event::count();
    $totalKehadiran = DB::table('attendance')->where('status', 'Hadir')->count();
    $totalAnggota = DB::table('tbl_users')->where('role', 'anggota')->count();

    $hadir = DB::table('attendance')->where('status', 'Hadir')->count();
    $izin = DB::table('attendance')->where('status', 'Izin')->count();
    $tidakHadir = DB::table('attendance')->where('status', 'Tidak Hadir')->count();

    $acaraTerbaru = Event::orderBy('event_date', 'desc')->take(5)->get();

    return view('admin.dashboard', compact(
        'jumlahAcara',
        'totalKehadiran',
        'totalAnggota',
        'hadir',
        'izin',
        'tidakHadir',
        'acaraTerbaru'
     ));
    }
}