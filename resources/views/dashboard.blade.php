@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="max-w-7xl mx-auto">
    @if(auth()->user()->role === 'user_bidang')
        <!-- USER BIDANG -->
        <div class="text-center py-16">
            <h1 class="text-5xl font-extrabold text-blue-800 mb-4">Selamat Datang!</h1>
            <p class="text-2xl text-gray-700 mb-10">
                Bidang: <strong class="text-blue-600">{{ auth()->user()->bidang?->nama_bidang ?? 'Belum ditentukan' }}</strong>
            </p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-6xl mx-auto">
                <a href="{{ route('pengajuan.create') }}" 
                   class="bg-gradient-to-br from-blue-600 to-blue-800 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition duration-300">
                    <i class="fas fa-plus-circle text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Buat Pengajuan Baru</h2>
                </a>

                <a href="{{ route('pengajuan.index') }}" 
                   class="bg-gradient-to-br from-green-600 to-green-800 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition duration-300">
                    <i class="fas fa-list-alt text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Pengajuan Saya</h2>
                </a>

                <!-- Tombol Ganti Password di Dashboard -->
                <a href="{{ route('profile.edit') }}" 
                   class="bg-gradient-to-br from-purple-600 to-pink-600 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition duration-300">
                    <i class="fas fa-key text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Ganti Password</h2>
                    <p class="text-sm opacity-90 mt-3">Ubah kata sandi akun Anda</p>
                </a>
            </div>

            <div class="mt-16">
                <a href="{{ route('riwayat.index') }}" class="text-xl text-blue-600 hover:underline font-medium">
                    Lihat Riwayat Semua Pengajuan
                </a>
            </div>
        </div>

    @else
        <!-- ADMIN / KABID / SEKRETARIS / KEPALA DINAS -->
        <div class="text-center py-16">
            <h1 class="text-5xl font-extrabold text-amber-600 mb-6">
                Halo, {{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}!
            </h1>
            <p class="text-2xl text-gray-700 mb-12">Anda bertugas meninjau & menyetujui pengajuan belanja</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 max-w-6xl mx-auto">
                <a href="{{ route('approval.index') }}" 
                   class="bg-gradient-to-br from-amber-500 to-orange-600 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition relative">
                    <i class="fas fa-tasks text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Menunggu Approval</h2>
                    @if($waitingCount > 0)
                        <span class="absolute -top-6 -right-6 bg-red-600 text-white rounded-full h-16 w-16 flex items-center justify-center text-3xl font-bold shadow-lg animate-pulse">
                            {{ $waitingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('riwayat.index') }}" 
                   class="bg-gradient-to-br from-purple-600 to-purple-800 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition">
                    <i class="fas fa-history text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Riwayat Pengajuan</h2>
                </a>

                <!-- Tombol Ganti Password untuk role tinggi -->
                <a href="{{ route('profile.edit') }}" 
                   class="bg-gradient-to-br from-teal-600 to-cyan-700 text-white p-16 rounded-3xl shadow-2xl hover:shadow-3xl transform hover:scale-105 transition">
                    <i class="fas fa-key text-8xl mb-6"></i>
                    <h2 class="text-3xl font-bold">Ganti Password</h2>
                    <p class="text-sm opacity-90 mt-3">Keamanan akun Anda</p>
                </a>
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="mt-16 grid grid-cols-1 md:grid-cols-2 gap-10 max-w-4xl mx-auto">
                <a href="{{ route('admin.users.index') }}" class="bg-gradient-to-br from-indigo-600 to-purple-700 text-white p-10 rounded-2xl shadow-xl hover:shadow-2xl transition text-center">
                    <i class="fas fa-user-plus text-6xl mb-4"></i>
                    <h3 class="text-2xl font-bold">Kelola User Bidang</h3>
                </a>
                <a href="{{ route('admin.bidangs.index') }}" class="bg-gradient-to-br from-teal-600 to-cyan-700 text-white p-10 rounded-2xl shadow-xl hover:shadow-2xl transition text-center">
                    <i class="fas fa-sitemap text-6xl mb-4"></i>
                    <h3 class="text-2xl font-bold">Kelola Bidang</h3>
                </a>
            </div>
            @endif
        </div>
    @endif
</div>
@endsection