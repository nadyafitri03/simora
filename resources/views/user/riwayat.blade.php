<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cyan-400 font-sans min-h-screen p-8">

    <h1 class="text-3xl font-bold mb-6 text-black">Riwayat Absensi Saya</h1>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-cyan-600 text-white">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Kegiatan</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Ormawa</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Tanggal</th>
                    <th class="px-4 py-2 text-left text-sm font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($presensi as $row)
                    <tr>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ $row->event_name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-800">{{ $row->organizer_name }}</td>
                        <td class="px-4 py-2 text-sm text-gray-800">
                            {{ \Carbon\Carbon::parse($row->event_date)->format('d-m-Y') }}
                        </td>
                        <td class="px-4 py-2 text-sm font-semibold 
                            @if($row->status === 'Hadir') text-green-600 
                            @elseif($row->status === 'Izin') text-yellow-600 
                            @else text-red-600 
                            @endif">
                            {{ $row->status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-4 text-center text-gray-500">
                            Belum ada presensi tercatat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
