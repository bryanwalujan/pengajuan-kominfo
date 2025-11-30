<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Pengajuan Belanja - Kominfo Tomohon')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Poppins', sans-serif;
        }
        .navbar-gradient {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
        }
        .nav-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        .mobile-menu {
            transition: all 0.3s ease-in-out;
        }
        .notification-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }
        .logo-link:hover {
            text-decoration: none;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen font-sans">

    <!-- Navbar -->
    <nav class="navbar-gradient text-white nav-shadow sticky top-0 z-50">
        <div class="container mx-auto px-4 sm:px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo dan Nama Aplikasi -->
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-4 logo-link text-white hover:text-white no-underline">
                    <!-- Logo -->
                    <div class="w-20 mb-4">
                        <img src="{{ asset('img/logo.png') }}" 
                                alt="Logo" 
                                class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-xl sm:text-2xl font-bold text-white">Kominfo Tomohon</h1>
                        <p class="text-xs sm:text-sm opacity-90 hidden sm:block">Sistem Pengajuan Belanja Operasional</p>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-6">
                    <!-- Informasi Pengguna -->
                    <div class="text-right mr-4">
                        <p class="font-bold text-lg">{{ auth()->user()->name }}</p>
                        <p class="text-xs opacity-90">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                    </div>

                    <!-- Tombol Ganti Password -->
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-white/15 hover:bg-white/25 px-4 py-3 rounded-xl font-medium transition flex items-center gap-2 backdrop-blur-sm border border-white/10">
                        <i class="fas fa-key"></i>
                        <span>Ganti Password</span>
                    </a>

                    <!-- Tombol Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="bg-red-500/90 hover:bg-red-600 px-5 py-3 rounded-xl font-medium transition flex items-center gap-2 shadow-md">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>

                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button id="mobile-menu-button" class="text-white p-2 rounded-lg bg-white/10">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu (Hidden by default) -->
            <div id="mobile-menu" class="mobile-menu hidden lg:hidden mt-4 pb-2 border-t border-white/20 pt-4">
                <div class="flex flex-col space-y-4">
                    <!-- Informasi Pengguna -->
                    <div class="text-center bg-white/10 p-4 rounded-xl">
                        <p class="font-bold text-lg">{{ auth()->user()->name }}</p>
                        <p class="text-sm opacity-90">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                    </div>

                    <!-- Tombol Ganti Password -->
                    <a href="{{ route('profile.edit') }}" 
                       class="bg-white/15 hover:bg-white/25 px-4 py-3 rounded-xl font-medium transition flex items-center justify-center gap-2 backdrop-blur-sm border border-white/10">
                        <i class="fas fa-key"></i>
                        <span>Ganti Password</span>
                    </a>

                    <!-- Tombol Logout -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="bg-red-500/90 hover:bg-red-600 px-5 py-3 rounded-xl font-medium transition flex items-center justify-center gap-2 shadow-md w-full">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Message -->
    <div class="container mx-auto px-4 sm:px-6 mt-6">
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start gap-3 shadow-sm">
                <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                <div>
                    <p class="font-medium">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            </div>
        @endif
        
        @if(session('error') || $errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 shadow-sm">
                <div class="flex items-start gap-3">
                    <i class="fas fa-exclamation-triangle text-red-500 text-xl mt-0.5"></i>
                    <div>
                        <p class="font-medium">Terjadi Kesalahan</p>
                        <p>{{ session('error') ?? 'Periksa kembali input Anda.' }}</p>
                        
                        @if($errors->any())
                            <ul class="mt-2 list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Tombol Kembali (akan muncul di semua halaman kecuali dashboard) -->
    @if(Route::currentRouteName() !== 'dashboard')
    <div class="container mx-auto px-4 sm:px-6 mt-6">
        <a href="javascript:history.back()" 
           class="inline-flex items-center gap-3 bg-gray-700 hover:bg-gray-800 text-white px-6 py-3 rounded-xl font-medium shadow-md transition transform hover:-translate-y-0.5">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>
    @endif

    <!-- Content -->
    <main class="container mx-auto px-4 sm:px-6 py-8">
        @yield('content')
    </main>

    <script>
        // Mobile Menu Toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
            
            // Ubah ikon menu
            const icon = this.querySelector('i');
            if (mobileMenu.classList.contains('hidden')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            } else {
                icon.classList.remove('fa-bars');
                icon.classList.add('fa-times');
            }
        });

        // Tutup mobile menu ketika klik di luar
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            
            if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                mobileMenu.classList.add('hidden');
                
                // Reset ikon menu
                const icon = mobileMenuButton.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });
    </script>
</body>
</html>