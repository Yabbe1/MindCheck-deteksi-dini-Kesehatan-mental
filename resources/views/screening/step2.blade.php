<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Langkah 2: Gejala - MindCheck</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .bg-tosca { background-color: #E0F7FA; }
        .text-tosca-dark { color: #00695C; }
        .btn-tosca { background-color: #00796B; color: white; }
        .btn-tosca:hover { background-color: #004D40; }
        /* Style untuk radio button custom biar mirip desain */
        input[type="radio"]:checked + span {
            background-color: #E0F7FA;
            border-color: #00796B;
            color: #00796B;
            font-weight: bold;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans">

    <div class="bg-white shadow-sm p-4 sticky top-0 z-50">
        <div class="container mx-auto flex items-center justify-between">
            <span class="text-gray-600 font-semibold">MindCheck Screening</span>
            <div class="text-sm text-tosca-dark font-bold">70% Selesai</div>
        </div>
        <div class="w-full bg-gray-200 h-2 mt-2">
            <div class="bg-tosca-dark h-2 w-3/4 transition-all duration-500"></div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10 flex justify-center">
        <div class="w-full max-w-3xl">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm mb-6 border-l-4 border-tosca-dark">
                <h2 class="text-xl font-bold text-tosca-dark">Langkah 2: Kuesioner Gejala</h2>
                <p class="text-gray-500">Pilih seberapa sering Anda mengalami gejala berikut dalam 2 minggu terakhir.</p>
            </div>

            <form action="{{ route('screening.process') }}" method="POST">
                @csrf

                @foreach($daftar_gejala as $index => $gejala)
                <div class="bg-white p-6 rounded-xl shadow-sm mb-4">
                    <div class="flex items-start gap-4">
                        <div class="bg-tosca text-tosca-dark font-bold rounded-full w-8 h-8 flex items-center justify-center flex-shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <div class="w-full">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">{{ $gejala->nama_gejala }}</h3>
                            
                            <div class="flex flex-col sm:flex-row gap-4">
                                <label class="cursor-pointer flex-1">
                                    <input type="radio" name="jawaban[{{ $gejala->id_gejala }}]" value="1" class="hidden" required>
                                    <span class="block text-center border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                                        Sering
                                    </span>
                                </label>

                                <label class="cursor-pointer flex-1">
                                    <input type="radio" name="jawaban[{{ $gejala->id_gejala }}]" value="0.5" class="hidden">
                                    <span class="block text-center border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                                        Kadang-kadang
                                    </span>
                                </label>

                                <label class="cursor-pointer flex-1">
                                    <input type="radio" name="jawaban[{{ $gejala->id_gejala }}]" value="0" class="hidden">
                                    <span class="block text-center border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                                        Tidak Pernah
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="btn-tosca font-bold py-3 px-8 rounded-full shadow-lg text-lg transform hover:scale-105 transition">
                        Lihat Hasil Screening →
                    </button>
                </div>
            </form>

        </div>
    </div>

</body>
</html>