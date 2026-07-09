<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SIMORA</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
        }

        .sidebar {
            width: 220px;
            background-color: #0097A7;
            color: white;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
        }

        .sidebar h1 {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .sidebar p {
            font-size: 12px;
            margin-bottom: 30px;
            text-align: center;
            padding: 0 10px;
        }

        .nav-link {
            display: block;
            color: white;
            text-decoration: none;
            width: 100%;
            text-align: left;
            padding: 10px 20px;
            font-size: 16px;
        }

        .nav-link:hover, .nav-link.active {
            background-color: #01579B;
            border-radius: 5px;
        }

        .main {
            flex: 1;
            background-color: #e0f7fa;
            padding: 30px;
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        .stats-container {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            flex: 1;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .buttons {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .btn {
            background-color: #01579B;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            display: inline-block;
        }

        .chart {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .legend {
            font-size: 14px;
        }

        .logout-button {
            margin-top: auto;
        }

        .logout-button form button {
            background-color: white;
            color: #01579B;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        .logout-button form button:hover {
            background-color: #f44336;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        thead {
            background-color: #01579B;
            color: white;
        }

        tbody tr {
            border-bottom: 1px solid #ddd;
        }

        .qr-img {
            width: 80px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h1>SIMORA</h1>
    <p>Sistem Absensi Organisasi Mahasiswa</p>

    <a href="{{ route('admin.dashboard') }}" class="nav-link active">Dashboard</a>
    <a href="{{ route('admin.buat-acara') }}" class="nav-link">Buat Acara</a>
    <a href="{{ route('admin.laporan') }}" class="nav-link">Laporan Absensi</a>

    <div class="logout-button">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>
</div>

<div class="main">
    <div class="header">Halo, Admin</div>

    <div class="stats-container">
        <div class="stat-card">
            <h2>{{ $jumlahAcara }}</h2>
            <p>Jumlah Acara</p>
        </div>
        <div class="stat-card">
            <h2>{{ $totalKehadiran }}</h2>
            <p>Total Kehadiran</p>
        </div>
        <div class="stat-card">
            <h2>{{ $totalAnggota }}</h2>
            <p>Total Anggota</p>
        </div>
    </div>

    <div class="buttons">
        <a href="{{ route('admin.buat-acara') }}" class="btn">Buat Acara</a>
        <a href="{{ route('admin.laporan') }}" class="btn">Laporan Absensi</a>
    </div>

    <div class="chart">
        <canvas id="absensiChart" width="200" height="200"></canvas>
        <div class="legend">
            <div><span style="color: #0D47A1;">●</span> Hadir: {{ $hadir }}</div>
            <div><span style="color: #64B5F6;">●</span> Izin: {{ $izin }}</div>
            <div><span style="color: #B2EBF2;">●</span> Tidak Hadir: {{ $tidakHadir }}</div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">Acara Terbaru</h2>
        <table>
            <thead>
                <tr>
                    <th>Nama Acara</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Ormawa</th>
                    <th>QR Code</th>
                    <th>Laporan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($acaraTerbaru as $acara)
                <tr>
                    <td>{{ $acara->event_name }}</td>
                    <td>{{ \Carbon\Carbon::parse($acara->event_date)->format('d-m-Y') }}</td>
                    <td>{{ $acara->start_time }} - {{ $acara->end_time }}</td>
                    <td>{{ $acara->organizer_name }}</td>
                    <td>
                        @if ($acara->qr_code)
                            <img class="qr-img" src="{{ asset('storage/qr/' . $acara->qr_code) }}" alt="QR Code">
                        @else
                            Belum ada
                        @endif
                    </td>
                    <td><a href="{{ route('admin.laporan.event', $acara->event_id) }}" style="color: #01579B;">Lihat</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('absensiChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Izin', 'Tidak Hadir'],
            datasets: [{
                label: 'Statistik Kehadiran',
                data: [{{ $hadir }}, {{ $izin }}, {{ $tidakHadir }}],
                backgroundColor: ['#0D47A1', '#64B5F6', '#B2EBF2'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { enabled: true }
            }
        }
    });
</script>

</body>
</html>
