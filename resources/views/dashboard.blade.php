@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    @if(auth()->user()->role === 'user_bidang')
        <!-- USER BIDANG - DESIGN IMPROVED -->
        <div class="text-center py-12">
            <!-- Header dengan gradient yang lebih menarik -->
            <div class="mb-12">
                <h1 class="text-5xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
                    Selamat Datang!
                </h1>
                <div class="inline-flex items-center gap-3 bg-blue-50 border border-blue-200 px-6 py-3 rounded-2xl">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                    <p class="text-xl text-gray-700">
                        Bidang: <strong class="text-blue-600">{{ auth()->user()->bidang?->nama_bidang ?? 'Belum ditentukan' }}</strong>
                    </p>
                </div>
            </div>
            
            <!-- Grid Menu dengan card yang lebih modern -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Card Buat Pengajuan Baru -->
                <div class="group cursor-pointer">
                    <a href="{{ route('pengajuan.create') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-700 p-8 text-white">
                            <div class="flex justify-between items-start">
                                <i class="fas fa-plus-circle text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Buat Pengajuan Baru</h2>
                            <p class="text-gray-600 text-sm">Ajukan permintaan belanja operasional bidang Anda</p>
                        </div>
                    </a>
                </div>

                <!-- Card Pengajuan Saya -->
                <div class="group cursor-pointer">
                    <a href="{{ route('pengajuan.index') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-green-500 to-green-700 p-8 text-white">
                            <div class="flex justify-between items-start">
                                <i class="fas fa-list-alt text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Pengajuan Saya</h2>
                            <p class="text-gray-600 text-sm">Kelola dan pantau pengajuan yang telah dibuat</p>
                        </div>
                    </a>
                </div>

                <!-- Card Ganti Password -->
                <div class="group cursor-pointer">
                    <a href="{{ route('profile.edit') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-600 p-8 text-white">
                            <div class="flex justify-between items-start">
                                <i class="fas fa-key text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Ganti Password</h2>
                            <p class="text-gray-600 text-sm">Perbarui kata sandi untuk keamanan akun</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

    @else
        <!-- ADMIN / KABID / SEKRETARIS / KEPALA DINAS - DESIGN IMPROVED -->
        <div class="text-center py-12">
            <!-- Header -->
            <div class="mb-12">
                <h1 class="text-5xl font-extrabold bg-gradient-to-r from-amber-500 to-orange-600 bg-clip-text text-transparent mb-4">
                    Halo, {{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}!
                </h1>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
                    Anda bertugas meninjau & menyetujui pengajuan belanja operasional
                </p>
            </div>

            <!-- Main Menu Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Card Menunggu Approval -->
                <div class="group cursor-pointer relative">
                    <a href="{{ route('approval.index') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-amber-500 to-orange-600 p-8 text-white relative">
                            @if($waitingCount > 0)
                            <span class="absolute -top-4 -right-4 bg-red-600 text-white rounded-full h-16 w-16 flex items-center justify-center text-xl font-bold shadow-lg animate-pulse border-4 border-white">
                                {{ $waitingCount }}
                            </span>
                            @endif
                            <div class="flex justify-between items-start">
                                <i class="fas fa-tasks text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Menunggu Approval</h2>
                            <p class="text-gray-600 text-sm">Tinjau pengajuan yang membutuhkan persetujuan</p>
                            @if($waitingCount > 0)
                            <div class="mt-4 inline-flex items-center gap-2 bg-red-50 text-red-700 px-4 py-2 rounded-full text-sm font-medium">
                                <i class="fas fa-clock"></i>
                                <span>{{ $waitingCount }} menunggu</span>
                            </div>
                            @endif
                        </div>
                    </a>
                </div>

                <!-- Card Riwayat Pengajuan -->
                <div class="group cursor-pointer">
                    <a href="{{ route('riwayat.index') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-700 p-8 text-white">
                            <div class="flex justify-between items-start">
                                <i class="fas fa-history text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Riwayat Pengajuan</h2>
                            <p class="text-gray-600 text-sm">Lihat semua riwayat pengajuan yang telah diproses</p>
                        </div>
                    </a>
                </div>

                <!-- Card Ganti Password -->
                <div class="group cursor-pointer">
                    <a href="{{ route('profile.edit') }}" 
                       class="block bg-white rounded-3xl shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                        <div class="bg-gradient-to-br from-teal-500 to-cyan-600 p-8 text-white">
                            <div class="flex justify-between items-start">
                                <i class="fas fa-key text-6xl opacity-90 group-hover:scale-110 transition-transform"></i>
                                <div class="bg-white/20 rounded-full p-3">
                                    <i class="fas fa-arrow-right text-lg"></i>
                                </div>
                            </div>
                        </div>
                        <div class="p-8">
                            <h2 class="text-2xl font-bold text-gray-800 mb-3">Ganti Password</h2>
                            <p class="text-gray-600 text-sm">Perbarui keamanan akun Anda</p>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Admin Only Features -->
            @if(auth()->user()->role === 'admin')
            <div class="mt-16">
                <h3 class="text-2xl font-bold text-gray-800 mb-8">Administrasi Sistem</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <!-- Kelola User Bidang -->
                    <div class="group cursor-pointer">
                        <a href="{{ route('admin.users.index') }}" 
                           class="block bg-white rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-6 text-white">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-user-plus text-4xl opacity-90"></i>
                                    <div class="text-left">
                                        <h3 class="text-xl font-bold">Kelola User Bidang</h3>
                                        <p class="text-sm opacity-90">Manajemen akses pengguna</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Kelola Bidang -->
                    <div class="group cursor-pointer">
                        <a href="{{ route('admin.bidangs.index') }}" 
                           class="block bg-white rounded-2xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-br from-teal-500 to-cyan-600 p-6 text-white">
                                <div class="flex items-center gap-4">
                                    <i class="fas fa-sitemap text-4xl opacity-90"></i>
                                    <div class="text-left">
                                        <h3 class="text-xl font-bold">Kelola Bidang</h3>
                                        <p class="text-sm opacity-90">Struktur organisasi</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    @endif
</div>

<!-- Tambahkan sedikit animasi untuk interaktivitas -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi hover yang lebih smooth
        const cards = document.querySelectorAll('.group');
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
    .group {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Gradient text support untuk browser lama */
    @supports not (background-clip: text) {
        .bg-clip-text {
            background: none;
            color: #1e40af; /* Fallback color untuk blue */
        }
    }
</style>
@endsection