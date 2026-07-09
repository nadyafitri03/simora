<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QR Code Acara</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        .qrcode {
            margin: 20px auto;
        }
        .btn {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            background-color: #3490dc;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #2779bd;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>QR Code untuk Acara</h2>

        <p><strong>Nama Acara:</strong> {{ $event->event_name }}</p>
        <p><strong>Tanggal:</strong> {{ $event->event_date }}</p>
        <p><strong>Waktu:</strong> {{ $event->start_time }} - {{ $event->end_time }}</p>
        <p><strong>Penyelenggara:</strong> {{ $event->organizer_name }}</p>

        <div class="qrcode">
            {!! $qrCode !!}
        </div>

        <a href="#" class="btn" onclick="downloadQR()">⬇ Download QR</a>
        <a href="{{ route('admin.dashboard') }}" class="btn">⬅ Kembali ke Dashboard</a>
    </div>

    <script>
        function downloadQR() {
            const qrImg = document.querySelector('.qrcode img');
            if (!qrImg) {
                alert('QR Code tidak ditemukan.');
                return;
            }

            const link = document.createElement('a');
            link.href = qrImg.src;
            link.download = 'qrcode.png';
            link.click();
        }
    </script>
</body>
</html>
