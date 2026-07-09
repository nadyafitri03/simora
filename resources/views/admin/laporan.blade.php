<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kehadiran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9f9f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .export-btn {
            text-align: right;
            margin-bottom: 15px;
        }

        .export-btn a {
            padding: 8px 16px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #2980b9;
            color: #fff;
        }

        tr:nth-child(even) {
            background-color: #f0f8ff;
        }
    </style>
</head>
<body>

    <h2>Laporan Kehadiran Anggota</h2>

    <div class="export-btn">
        <a href="{{ route('admin.laporan.export') }}" target="_blank">Export PDF</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Nama Acara</th>
                <th>Waktu Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $i => $item)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->nim }}</td>
                <td>{{ $item->event_name }}</td>
                <td>{{ $item->waktu_hadir }}</td>
            </tr>
            @endforeach

            @if (count($data) === 0)
            <tr>
                <td colspan="5">Belum ada presensi yang tercatat.</td>
            </tr>
            @endif
        </tbody>
    </table>

</body>
</html>
