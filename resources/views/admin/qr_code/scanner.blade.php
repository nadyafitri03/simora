<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>QR Code Acara - SIMORA</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e0f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 500px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        h2 {
            color: #01579B;
            margin-bottom: 20px;
        }

        img {
            margin: 20px 0;
            max-width: 300px;
        }

        .info {
            margin-top: 10px;
            color: #555;
            font-size: 14px;
        }

        a.back {
            display: inline-block;
            margin-top: 20px;
            background-color: #01579B;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }

        a.back:hover {
            background-color: #003f6b;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>QR Code untuk Acara:</h2>
    <p><strong>{{ $event->event_name }}</strong></p>
    <p class="info">Tanggal: {{ \Carbon\Carbon::parse($event->event_date)->format('d-m-Y') }}</p>
    <p class="info">Waktu: {{ $event->start_time }} - {{ $event->end_time }}</p>
    <p class="info">Penyelenggara: {{ $event->organizer_name }}</p>

    <img src="{{ $qr_url }}" alt="QR Code">

    <a href="{{ route('admin.qr_code.index') }}" class="back">← Buat QR Lain</a>
</div>

</body>
</html>
