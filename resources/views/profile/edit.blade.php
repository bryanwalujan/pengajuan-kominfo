@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <!-- Header dengan gradient yang lebih menarik -->
    <div class="text-center mb-12">
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 text-white mb-4 shadow-lg">
            <i class="fas fa-user-circle text-3xl"></i>
        </div>
        <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-2">
            Pengaturan Profil
        </h1>
        <p class="text-gray-600 text-lg max-w-md mx-auto">
            Kelola informasi akun dan keamanan Anda
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Sidebar Navigasi Profil -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="bg-gradient-to-r from-blue-500 to-blue-700 p-6 text-white">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-white/20 flex items-center justify-center">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-xl">{{ auth()->user()->name }}</h3>
                            <p class="text-blue-100 text-sm mt-1">{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-4">
                    <div class="space-y-2">
                        <a href="#informasi-akun" class="flex items-center gap-3 p-3 rounded-xl bg-blue-50 text-blue-700 font-medium transition-all hover:bg-blue-100">
                            <i class="fas fa-user-edit w-5 text-center"></i>
                            <span>Informasi Akun</span>
                        </a>
                        <a href="#ganti-password" class="flex items-center gap-3 p-3 rounded-xl text-gray-700 font-medium transition-all hover:bg-gray-100">
                            <i class="fas fa-key w-5 text-center"></i>
                            <span>Ganti Password</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="mt-6 bg-gradient-to-r from-purple-50 to-indigo-50 border border-purple-200 rounded-2xl p-6">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center text-purple-600 flex-shrink-0">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-purple-800 mb-1">Tips Keamanan</h4>
                        <p class="text-purple-700 text-sm">Gunakan password yang kuat dan unik untuk melindungi akun Anda.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten Utama -->
        <div class="lg:col-span-8">
            <!-- Update Profil -->
            <div id="informasi-akun" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 mb-8">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white p-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        Informasi Akun
                    </h2>
                    <p class="text-gray-600 mt-1">Perbarui informasi profil dan kontak Anda</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-user text-blue-500 text-sm"></i>
                                    Nama Lengkap
                                </label>
                                <input type="text" name="name" value="{{ auth()->user()->name }}" required 
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                                <p class="text-sm text-gray-500 mt-1">Nama lengkap Anda yang akan ditampilkan</p>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-envelope text-blue-500 text-sm"></i>
                                    Email
                                </label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" required 
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300">
                                <p class="text-sm text-gray-500 mt-1">Alamat email aktif Anda</p>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-xl hover:from-blue-600 hover:to-blue-800 font-bold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-save"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Ganti Password -->
            <div id="ganti-password" class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
                <div class="border-b border-gray-200 bg-gradient-to-r from-gray-50 to-white p-6">
                    <h2 class="text-2xl font-bold text-gray-800 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center text-green-600">
                            <i class="fas fa-key"></i>
                        </div>
                        Ganti Password
                    </h2>
                    <p class="text-gray-600 mt-1">Perbarui kata sandi untuk keamanan akun Anda</p>
                </div>

                <div class="p-8">
                    <form action="{{ route('profile.password') }}" method="POST">
                        @csrf @method('PATCH')
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="block text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-lock text-red-500 text-sm"></i>
                                    Password Lama
                                </label>
                                <div class="relative">
                                    <input type="password" name="current_password" required 
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-red-500 focus:ring-2 focus:ring-red-200 transition-all duration-300 pr-10">
                                    <i class="fas fa-eye-slash absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer toggle-password"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Masukkan password saat ini</p>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-lock text-green-500 text-sm"></i>
                                    Password Baru
                                </label>
                                <div class="relative">
                                    <input type="password" name="password" required minlength="6"
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 pr-10">
                                    <i class="fas fa-eye-slash absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer toggle-password"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Minimal 6 karakter</p>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-lg font-semibold text-gray-700 flex items-center gap-2">
                                    <i class="fas fa-lock text-green-500 text-sm"></i>
                                    Konfirmasi Password
                                </label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" required
                                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all duration-300 pr-10">
                                    <i class="fas fa-eye-slash absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 cursor-pointer toggle-password"></i>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Ulangi password baru</p>
                            </div>
                        </div>
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-green-500 to-green-700 text-white rounded-xl hover:from-green-600 hover:to-green-800 font-bold text-lg shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                                <i class="fas fa-key"></i>
                                Ubah Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Script untuk toggle password visibility -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        const toggleButtons = document.querySelectorAll('.toggle-password');
        
        toggleButtons.forEach(button => {
            button.addEventListener('click', function() {
                const input = this.previousElementSibling;
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                // Toggle icon
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            });
        });

        // Smooth scroll untuk navigasi sidebar
        const sidebarLinks = document.querySelectorAll('a[href^="#"]');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Update active state
                sidebarLinks.forEach(l => l.parentElement.classList.remove('bg-blue-50', 'text-blue-700'));
                sidebarLinks.forEach(l => l.classList.remove('bg-blue-100'));
                
                this.parentElement.classList.add('bg-blue-50', 'text-blue-700');
                this.classList.add('bg-blue-100');
                
                // Scroll to target
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animasi hover untuk card
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>

<style>
    /* Tambahan style untuk memperhalus transisi */
    .bg-white {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Gradient text support untuk browser lama */
    @supports not (background-clip: text) {
        .bg-clip-text {
            background: none;
            color: #1e40af; /* Fallback color untuk blue */
        }
    }
    
    /* Style untuk form inputs yang lebih baik */
    input:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
</style>
@endsection