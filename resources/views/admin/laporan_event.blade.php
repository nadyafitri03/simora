<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Presensi Acara</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #01579B;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .back-btn {
            margin-top: 20px;
            display: inline-block;
            background: #01579B;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #004b88;
        }
    </style>
</head>
<body>

    <h2>Laporan Presensi Acara: {{ $event->event_name }}</h2>
    <p>Tanggal: {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }} | Penyelenggara: {{ $event->organizer_name }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Status</th>
                <th>Waktu Presensi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nim }}</td>
                <td>{{ $item->status }}</td>
                <td>{{ $item->waktu_presensi }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada presensi untuk acara ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('admin.dashboard') }}" class="back-btn">← Kembali ke Dashboard</a>

</body>
</html>
