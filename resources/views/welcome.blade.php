<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MindCheck - Deteksi Dini Kesehatan Mental</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Warna khusus sesuai desain kamu */
        .bg-tosca { background-color: #E0F7FA; }
        .text-tosca-dark { color: #00695C; }
        .btn-tosca { background-color: #00796B; color: white; }
        .btn-tosca:hover { background-color: #004D40; }
    </style>
</head>
<body class="bg-tosca font-sans">

    <nav class="p-6">
        <div class="container mx-auto flex justify-between items-center">
            <div class="text-2xl font-bold text-tosca-dark flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                MindCheck
            </div>

            {{-- ============================================================= --}}
            {{-- [FITUR SECURITY]: Tombol Login/Register atau info user --}}
            {{-- ============================================================= --}}
            <div class="flex items-center gap-4">
                @auth
                    <span class="text-tosca-dark font-semibold">Halo, {{ Auth::user()->name }}!</span>
                    <a href="{{ route('screening.index') }}" class="btn-tosca px-4 py-2 rounded-full text-sm font-bold transition duration-300">
                        Mulai Screening
                    </a>
                    <a href="{{ route('screening.riwayat') }}" class="text-tosca-dark font-semibold hover:underline text-sm">
                        Riwayat
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 font-semibold hover:underline text-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-tosca-dark font-semibold hover:underline">Login</a>
                    <a href="{{ route('register') }}" class="btn-tosca px-4 py-2 rounded-full text-sm font-bold transition duration-300">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    @auth
        <div class="container mx-auto px-6 py-2">
            <div class="bg-white/60 backdrop-blur rounded-xl p-4 shadow-sm">
                <h1 class="text-2xl font-bold text-gray-800">
                    Selamat datang kembali, {{ Auth::user()->name }}! 👋
                </h1>
                <p class="text-sm text-gray-500">Mau melakukan screening ulang hari ini?</p>
            </div>
        </div>
    @endauth

    <div class="container mx-auto px-6 py-12 flex flex-col-reverse md:flex-row items-center">
        <div class="w-full md:w-1/2">
            <h1 class="text-4xl md:text-5xl font-bold text-tosca-dark mb-6 leading-tight">
                Deteksi Dini Kesehatan Mental Anda Secara Mandiri
            </h1>
            <p class="text-lg text-gray-700 mb-8">
                Metode ilmiah Naive Bayes untuk screening Stres, Kecemasan, dan Depresi.
            </p>
            
            @auth
                <a href="{{ route('screening.index') }}" class="btn-tosca px-8 py-3 rounded-full font-bold text-lg transition duration-300 shadow-lg">
                    Mulai Screening
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-tosca px-8 py-3 rounded-full font-bold text-lg transition duration-300 shadow-lg">
                    Login untuk Mulai Screening
                </a>
            @endauth
        </div>

        <div class="w-full md:w-1/2 flex justify-center mb-10 md:mb-0">
            <img src="https://images.unsplash.com/photo-1701416050615-10bd79bab13f?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" 
                 alt="Meditasi" 
                 class="rounded-3xl shadow-2xl w-full max-w-md object-cover h-64 md:h-80 grayscale">
        </div>
    </div>

</body>
</html>