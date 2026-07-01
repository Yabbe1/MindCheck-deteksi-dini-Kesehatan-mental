<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Langkah 1: Data Diri - MindCheck</title>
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
                ← Kembali
            </a>
            <div class="text-sm text-tosca-dark font-bold">30% Selesai</div>
        </div>
        <div class="w-full bg-gray-200 h-2 mt-2">
            <div class="bg-tosca-dark h-2 w-1/3 transition-all duration-500"></div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10 flex justify-center">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-lg">
            
            <h2 class="text-2xl font-bold text-tosca-dark mb-2">Langkah 1: Data Diri</h2>
            <p class="text-gray-500 mb-6">Mohon isi data diri Anda untuk melanjutkan screening</p>

            <form action="{{ route('screening.storeData') }}" method="POST" novalidate>
                @csrf 
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="w-full bg-gray-100 border @error('nama_lengkap') border-red-500 @else border-gray-300 @enderror rounded-lg py-3 px-4 focus:outline-none focus:border-tosca-dark" placeholder="Masukkan nama lengkap" value="{{ old('nama_lengkap') }}" required>
                    @error('nama_lengkap')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Umur</label>
                    <input type="number" name="umur" class="w-full bg-gray-100 border @error('umur') border-red-500 @else border-gray-300 @enderror rounded-lg py-3 px-4 focus:outline-none focus:border-tosca-dark" placeholder="Masukkan umur" value="{{ old('umur') }}" required>
                    @error('umur')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-bold mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full bg-gray-100 border @error('jenis_kelamin') border-red-500 @else border-gray-300 @enderror rounded-lg py-3 px-4 focus:outline-none focus:border-tosca-dark" required>
                        <option value="" disabled {{ old('jenis_kelamin') ? '' : 'selected' }}>Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="w-full btn-tosca font-bold py-3 px-4 rounded-full transition duration-300 shadow-md flex justify-center items-center gap-2">
                    Lanjutkan 
                    <span>→</span>
                </button>
            </form>

        </div>
    </div>

</body>
</html>