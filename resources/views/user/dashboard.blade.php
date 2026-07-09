<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #00cfe8;
            display: flex;
            height: 100vh;
        }
        .sidebar a.active {
            background-color: #035f73 !important;
        }
    </style>
</head>
<body>
    <div class="sidebar bg-[#007b8f] w-[220px] p-5 text-white flex flex-col">
        <h2 class="text-lg font-bold">SIMORA</h2>
        <small class="mb-6">Sistem Absensi Organisasi Mahasiswa</small>
        <a href="?page=riwayat" class="block py-2 px-3 mb-2 rounded bg-[#023246] hover:bg-[#035f73] {{ request('page') === 'riwayat' ? 'active' : '' }}">Riwayat Absensi</a>
        <a href="?page=scan" class="block py-2 px-3 mb-2 rounded bg-[#023246] hover:bg-[#035f73] {{ request('page') === 'scan' ? 'active' : '' }}">Scan QR Code</a>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto">
            @csrf
            <button type="submit" class="w-full text-left py-2 px-3 rounded bg-[#023246] hover:bg-[#035f73]">Keluar</button>
        </form>
    </div>

    <div class="content flex-1 p-8 overflow-auto bg-cyan-100">
        @if(request('page') === 'scan')
            <h1 class="text-2xl font-bold mb-4">Pindai Kode Presensi</h1>
            <div class="bg-white p-6 rounded-xl shadow w-[400px] h-[400px] mx-auto">
                <video id="preview" class="w-full h-full rounded"></video>
            </div>
            <form id="scan-form" method="POST" action="{{ route('user.scan.store') }}">
                @csrf
                <input type="hidden" name="qr_data" id="qr_data">
            </form>
            <script>
                let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
                scanner.addListener('scan', function (content) {
                    document.getElementById('qr_data').value = content;
                    document.getElementById('scan-form').submit();
                });

                Instascan.Camera.getCameras().then(function (cameras) {
                    if (cameras.length > 0) {
                        scanner.start(cameras[0]);
                    } else {
                        alert('Kamera tidak tersedia');
                    }
                }).catch(function (e) {
                    console.error(e);
                });
            </script>
        @else
            <h1 class="text-2xl font-bold mb-4">Halo, Mahasiswa!</h1>
            <p class="mb-6">Selamat datang di SIMORA</p>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-xl font-semibold mb-4">Riwayat Absensi Saya:</h3>
                <table class="w-full table-auto border-collapse">
                    <thead class="bg-[#007b8f] text-white">
                        <tr>
                            <th class="text-left py-2 px-4">Kegiatan</th>
                            <th class="text-left py-2 px-4">Nama Ormawa</th>
                            <th class="text-left py-2 px-4">Tanggal</th>
                            <th class="text-left py-2 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800">
    @isset($presensi)
        @forelse($presensi as $row)
            <tr class="border-b">
                <td class="py-2 px-4">{{ $row->event->event_name ?? '-' }}</td>
                <td class="py-2 px-4">{{ $row->event->organizer_name ?? '-' }}</td>
                <td class="py-2 px-4">{{ \Carbon\Carbon::parse($row->waktu_presensi)->format('d-m-Y') }}</td>
                <td class="py-2 px-4">{{ $row->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-gray-500">Belum ada presensi</td>
            </tr>
        @endforelse
    @else
        <tr>
            <td colspan="4" class="text-center py-4 text-gray-400">Data tidak tersedia</td>
        </tr>
    @endisset
</tbody>
                </table>
            </div>
        @endif
    </div>
</body>
</html>