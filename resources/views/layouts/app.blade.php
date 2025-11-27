<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengajuan Belanja - Kominfo Tomohon')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="bg-gradient-to-r from-blue-700 to-blue-900 text-white shadow-2xl">
        <div class="container mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-5">
                <i class="fas fa-city text-4xl"></i>
                <div>
                    <h1 class="text-2xl font-bold">Kominfo Tomohon</h1>
                    <p class="text-sm opacity-90">Sistem Pengajuan Belanja Operasional</p>
                </div>
            </div>

            <div class="flex items-center gap-8">
                <div class="text-right">
                    <p class="font-bold text-lg">{{ auth()->user()->name }}</p>
                    <p class="text-xs opacity-90">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                </div>

                <!-- Tombol Ganti Password -->
                <a href="{{ route('profile.edit') }}" 
                   class="bg-white/20 hover:bg-white/30 px-5 py-3 rounded-xl font-medium transition flex items-center gap-3 backdrop-blur">
                    <i class="fas fa-key"></i>
                    Ganti Password
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 hover:bg-red-700 px-6 py-3 rounded-xl font-medium transition">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Flash Message -->
    <div class="container mx-auto px-6 mt-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6 flex items-center gap-3">
                <i class="fas fa-check-circle text-2xl"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error') || $errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6">
                <i class="fas fa-exclamation-triangle mr-3"></i>
                {{ session('error') ?? 'Terjadi kesalahan. Periksa kembali input Anda.' }}
            </div>
        @endif
    </div>

    <!-- Tombol Kembali (akan muncul di semua halaman kecuali dashboard) -->
    @if(Route::currentRouteName() !== 'dashboard')
    <div class="container mx-auto px-6 mt-6">
        <a href="javascript:history.back()" 
           class="inline-flex items-center gap-3 bg-gray-700 hover:bg-gray-800 text-white px-8 py-4 rounded-xl font-bold shadow-lg transition transform hover:scale-105">
            <i class="fas fa-arrow-left text-xl"></i>
            Kembali
        </a>
    </div>
    @endif

    <!-- Content -->
    <main class="container mx-auto px-6 py-10">
        @yield('content')
    </main>
</body>
</html>