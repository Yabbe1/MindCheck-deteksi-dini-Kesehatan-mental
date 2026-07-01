<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Screening - MindCheck</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-tosca { background-color: #E0F7FA; }
        .text-tosca-dark { color: #00695C; }
        .btn-tosca { background-color: #00796B; color: white; }
        .btn-tosca:hover { background-color: #004D40; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <div class="bg-white shadow-sm p-4">
        <div class="container mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-gray-600 font-semibold flex items-center gap-2">
                ← Kembali ke Beranda
            </a>
            <div class="text-tosca-dark font-bold">Riwayat Screening</div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10">
        <div class="bg-white p-8 rounded-2xl shadow-lg max-w-3xl mx-auto">
            
            <h2 class="text-2xl font-bold text-tosca-dark mb-2">Riwayat Diagnosis Anda</h2>
            <p class="text-gray-500 mb-6">Berikut adalah semua hasil screening yang pernah Anda lakukan.</p>

            @if($riwayat->isEmpty())
                <div class="text-center py-10">
                    <p class="text-gray-400 text-lg">Belum ada riwayat screening.</p>
                    <a href="{{ route('screening.index') }}" class="btn-tosca inline-block mt-4 px-6 py-2 rounded-full font-bold transition duration-300">
                        Mulai Screening Pertama
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="py-3 px-4 text-sm font-bold text-gray-600">No</th>
                                <th class="py-3 px-4 text-sm font-bold text-gray-600">Tanggal</th>
                                <th class="py-3 px-4 text-sm font-bold text-gray-600">Hasil Kategori</th>
                                <th class="py-3 px-4 text-sm font-bold text-gray-600">Skor (%)</th>
                                <th class="py-3 px-4 text-sm font-bold text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayat as $index => $item)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                                    <td class="py-3 px-4 text-sm text-gray-700">{{ $index + 1 }}</td>
                                    <td class="py-3 px-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y, H:i') }}</td>
                                    <td class="py-3 px-4">
                                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold
                                            @if(str_contains(strtolower($item->hasil_kategori), 'depresi')) bg-red-100 text-red-700
                                            @elseif(str_contains(strtolower($item->hasil_kategori), 'kecemasan')) bg-yellow-100 text-yellow-700
                                            @elseif(str_contains(strtolower($item->hasil_kategori), 'stres')) bg-orange-100 text-orange-700
                                            @else bg-green-100 text-green-700
                                            @endif">
                                            {{ $item->hasil_kategori }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm font-bold text-tosca-dark">{{ $item->skor_probabilitas }}%</td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('screening.result', $item->id_screening) }}" class="text-tosca-dark font-semibold hover:underline text-sm">
                                            Lihat Detail →
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

</body>
</html>
