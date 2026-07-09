<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Generator;

class QRCodeController extends Controller
{
    // Tampilkan daftar event
    public function index()
    {
        $events = Event::orderBy('event_date', 'desc')->get();
        return view('admin.qr_code.index', compact('events'));
    }

    // Generate QR Code saat dipilih event-nya
    public function submit(Request $request)
{
    $validated = $request->validate([
        'event_id' => 'required|exists:events,event_id',
    ]);

    $event = Event::findOrFail($validated['event_id']);

    // QR data
    $qrData = $event->event_id;
    $filename = 'qr_' . $event->event_id . '_' . time() . '.png';

    // Gunakan GD backend secara eksplisit
    $qr = new Generator();
    $qrImage = $qr
        ->format('png')
        ->size(300)
        ->errorCorrection('H')
        ->generate($qrData);

    Storage::put('public/qr/' . $filename, $qrImage);

    $event->qr_code = $filename;
    $event->save();

    return view('admin.qr_code.scanner', [
        'qr_filename' => $filename,
        'event' => $event,
    ]);
}
}
