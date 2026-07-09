<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Scan QR Code</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://rawgit.com/schmich/instascan-builds/master/instascan.min.js"></script>
</head>
<body class="bg-cyan-100 flex items-center justify-center h-screen">

    <div class="bg-white p-6 rounded-xl shadow w-[400px]">
        <h1 class="text-xl font-bold mb-4 text-center">Pindai Kode Presensi</h1>
        
        <video id="preview" class="w-full h-64 rounded border border-gray-300" autoplay playsinline muted></video>

        {{-- Notifikasi sukses --}}
        @if(session('success'))
            <div class="mt-4 p-2 bg-green-100 text-green-700 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi error --}}
        @if(session('error'))
            <div class="mt-4 p-2 bg-red-100 text-red-700 rounded">
                {{ session('error') }}
            </div>
        @endif

        {{-- Notifikasi lainnya --}}
        @if(session('message'))
            <div class="mt-4 p-2 bg-yellow-100 text-yellow-700 rounded">
                {{ session('message') }}
            </div>
        @endif

        {{-- Form untuk submit hasil scan --}}
        <form id="scan-form" method="POST" action="{{ route('user.scan.store') }}">
            @csrf
            <input type="hidden" name="qr_data" id="qr_data">
        </form>
    </div>

    <script>
        let scanner = new Instascan.Scanner({ video: document.getElementById('preview') });
        scanner.addListener('scan', function (content) {
            document.getElementById('qr_data').value = content;
            document.getElementById('scan-form').submit();
        });

        Instascan.Camera.getCameras().then(function (cameras) {
            if (cameras.length > 0) {
                let backCam = cameras.find(cam => cam.name.toLowerCase().includes('back'));
                scanner.start(backCam || cameras[0]);
            } else {
                alert('Kamera tidak tersedia.');
            }
        }).catch(function (e) {
            console.error('Gagal mengakses kamera:', e);
            alert('Gagal mengakses kamera. Pastikan sudah memberi izin kamera di browser.');
        });
    </script>
</body>
</html>
        