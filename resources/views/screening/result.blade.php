<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Screening - MindCheck</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-tosca { background-color: #E0F7FA; }
        .text-tosca-dark { color: #00695C; }
        .btn-orange { background-color: #FF7043; color: white; }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <div class="bg-white shadow p-4">
        <div class="container mx-auto">
            <a href="{{ url('/') }}" class="font-bold text-gray-700 text-xl">MindCheck</a>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10 flex justify-center">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-4xl">
            
            @if (session('status'))
                <div class="mb-8 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">✅</span>
                        <p class="font-medium">{{ session('status') }}</p>
                    </div>
                    <button onclick="this.parentElement.style.display='none'" class="text-green-500 hover:text-green-700 font-bold text-xl">&times;</button>
                </div>
            @endif
            <div class="text-center mb-10">
                <div class="inline-block p-3 rounded-full bg-red-100 text-red-500 mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-800">Hasil Diagnosis Anda</h1>
                <p class="text-gray-500 mt-2">Berdasarkan analisis algoritma Naive Bayes terhadap gejala yang Anda pilih.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-4">Informasi Pengguna</h3>
                    <div class="space-y-2">
                        <p class="text-gray-700"><span class="font-medium">Nama:</span> {{ $hasil->user->nama_lengkap }}</p>
                        <p class="text-gray-700"><span class="font-medium">Umur:</span> {{ $hasil->user->umur }} Tahun</p>
                        <p class="text-gray-700"><span class="font-medium">Waktu Tes:</span> {{ \Carbon\Carbon::parse($hasil->tanggal)->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                <div class="bg-tosca p-6 rounded-xl border border-cyan-100 flex flex-col items-center justify-center text-center">
                    <h3 class="text-tosca-dark font-bold text-xl mb-1">{{ $hasil->hasil_kategori }}</h3>
                    <div class="text-4xl font-black text-tosca-dark mb-1">{{ $hasil->skor_probabilitas }}%</div>
                    <p class="text-sm text-cyan-700 font-medium">Tingkat Keyakinan Sistem</p>
                </div>
            </div>

            @if($solusi->count() > 0)
            <div class="border-t border-gray-100 pt-8">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                    💡 Rekomendasi & Langkah Selanjutnya
                </h3>
                
                <ul class="space-y-4">
                    @foreach($solusi as $s)
                    <li class="flex items-start gap-3 bg-green-50 p-4 rounded-xl">
                        <span class="text-green-500 mt-1">✔</span>
                        <span class="text-green-900 leading-relaxed">{{ $s->isi_solusi }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                <button onclick="window.print()" class="border border-gray-300 py-3 px-8 rounded-xl font-semibold hover:bg-gray-100 transition-all flex items-center justify-center gap-2">
                    <span>🖨</span> Cetak Laporan
                </button>
                <a href="#" class="btn-orange py-3 px-8 rounded-xl font-semibold text-center shadow-lg hover:bg-orange-600 transition-all">
                    📞 Konsultasi ke Profesional
                </a>
                <a href="{{ url('/screening') }}" class="border border-gray-300 py-3 px-8 rounded-xl font-semibold hover:bg-gray-100 text-center transition-all">
                    Screening Baru
                </a>
            </div>

            <div class="mt-10 bg-yellow-50 p-5 rounded-xl text-xs text-yellow-800 text-center leading-relaxed border border-yellow-100">
                <strong>Disclaimer:</strong> Hasil ini bersifat indikatif berdasarkan pengolahan data statistik dan tidak menggantikan diagnosis medis profesional. 
                Segera konsultasikan dengan psikolog atau psikiater jika Anda merasa gejala yang dialami mengganggu aktivitas sehari-hari secara signifikan.
            </div>

        </div>
    </div>

</body>
</html>