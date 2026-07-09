<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Acara - SIMORA</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #e0f7fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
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

        label {
            font-weight: bold;
            color: #01579B;
        }

        input[type="text"],
        input[type="date"],
        input[type="time"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #B2EBF2;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-bottom: 10px;
        }

        button {
            background-color: #01579B;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            width: 100%;
            cursor: pointer;
        }

        button:hover {
            background-color: #0097A7;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #01579B;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .success-message {
            color: green;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Form Buat Acara</h2>

        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('event.store') }}">
            @csrf

            <label for="event_name">Nama Acara</label>
            <input type="text" name="event_name" id="event_name" value="{{ old('event_name') }}" required>
            @error('event_name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="event_date">Tanggal Acara</label>
            <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" required>
            @error('event_date')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="start_time">Waktu Mulai</label>
            <input type="time" name="start_time" id="start_time" value="{{ old('start_time') }}" required>
            @error('start_time')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="end_time">Waktu Selesai</label>
            <input type="time" name="end_time" id="end_time" value="{{ old('end_time') }}" required>
            @error('end_time')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="organizer_name">Nama Penyelenggara</label>
            <input type="text" name="organizer_name" id="organizer_name" value="{{ old('organizer_name') }}" required>
            @error('organizer_name')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Deskripsi (opsional)</label>
            <textarea name="description" id="description">{{ old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Acara</button>
        </form>

        <a href="{{ route('admin.dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
    </div>

</body>
</html>
