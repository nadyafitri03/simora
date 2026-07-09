<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function create()
    {
        return view('admin.buat_acara'); // pastikan file ini ada di resources/views/admin/buat_acara.blade.php
    }
public function store(Request $request)
{
    // validasi

    $event = Event::create([
        'event_name' => $request->event_name,
        'event_date' => $request->event_date,
        'start_time' => $request->start_time,
        'end_time' => $request->end_time,
        'organizer_name' => $request->organizer_name,
        'description' => $request->description,
    ]);

    $qrContent = $event->event_id; // isi QR: ID acara
    $filename = 'qr_' . $event->event_id . '.png';
    $qrImage = QrCode::format('png')->size(300)->generate($qrContent);
    Storage::put("public/qr/{$filename}", $qrImage);

    // Simpan nama file QR ke database
    $event->qr_code = $filename;
    $event->save();

    return redirect()->route('admin.dashboard')->with('success', 'Acara berhasil dibuat beserta QR Code!');
}


public function showQRCode($id)
{
    $event = DB::table('events')->where('event_id', $id)->first();

    if (!$event) abort(404);

    $url = route('presensi.qr', ['id' => $id]); // pastikan route ini ada dan sesuai
    $qrCode = \QrCode::size(300)->generate($url);

    return view('admin.qrcode', [
        'event' => $event,
        'qrCode' => $qrCode
    ]);
}

}
