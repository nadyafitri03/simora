<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Generate QR Code - SIMORA</title>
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
        }

        h2 {
            text-align: center;
            color: #01579B;
            margin-bottom: 30px;
        }

        select, button {
            width: 100%;
            padding: 10px;
            border: 2px solid #B2EBF2;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        button {
            background-color: #01579B;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #0097A7;
        }

        .back-link {
            text-align: center;
            margin-top: 10px;
            display: block;
            color: #01579B;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Generate QR Code</h2>

    <form method="POST" action="{{ route('admin.qr.submit') }}">
        @csrf

        <label for="event_id">Pilih Acara:</label>
        <select name="event_id" id="event_id" required>
            <option value="">-- Pilih Acara --</option>
            @foreach ($events as $event)
                <option value="{{ $event->event_id }}">
                    {{ $event->event_name }} ({{ \Carbon\Carbon::parse($event->event_date)->format('d-m-Y') }})
                </option>
            @endforeach
        </select>

        <button type="submit">Buat QR Code</button>
    </form>

    <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
</div>

</body>
</html>
