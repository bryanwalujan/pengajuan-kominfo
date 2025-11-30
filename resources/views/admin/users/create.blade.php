@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <!-- Header Section -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent mb-3">
            Tambah User Bidang Baru
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Tambahkan pengguna baru untuk mengelola pengajuan belanja operasional
        </p>
    </div>

    <!-- Form Container -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Form Header -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-8 py-6">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-user-plus text-white text-xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-white">Informasi User Baru</h2>
                    <p class="text-indigo-100 text-sm">Lengkapi data berikut untuk membuat akun baru</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <form action="{{ route('admin.users.store') }}" method="POST" class="p-8">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Kolom Kiri -->
                <div class="space-y-6">
                    <!-- Nama Lengkap -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-user text-indigo-500 text-sm"></i>
                            Nama Lengkap
                        </label>
                        <input type="text" name="name" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300"
                               placeholder="Masukkan nama lengkap">
                    </div>

                    <!-- Email -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-envelope text-indigo-500 text-sm"></i>
                            Email
                        </label>
                        <input type="email" name="email" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300"
                               placeholder="contoh@email.com">
                    </div>

                    <!-- NIP -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-id-card text-indigo-500 text-sm"></i>
                            NIP (Opsional)
                        </label>
                        <input type="text" name="nip" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300"
                               placeholder="Masukkan NIP">
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="space-y-6">
                    <!-- Password -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-lock text-indigo-500 text-sm"></i>
                            Password
                        </label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300"
                               placeholder="Minimal 8 karakter">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-lock text-indigo-500 text-sm"></i>
                            Konfirmasi Password
                        </label>
                        <input type="password" name="password_confirmation" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300"
                               placeholder="Ulangi password">
                    </div>

                    <!-- Bidang -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                            <i class="fas fa-building text-indigo-500 text-sm"></i>
                            Bidang
                        </label>
                        <select name="bidang_id" required 
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 group-hover:border-indigo-300 appearance-none bg-white">
                            <option value="">Pilih Bidang</option>
                            @foreach(\App\Models\Bidang::all() as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-700 mt-12">
                            <i class="fas fa-chevron-down text-sm"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-end items-center mt-10 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.users.index') }}" 
                   class="w-full sm:w-auto px-8 py-3 border-2 border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 font-medium flex items-center justify-center gap-2">
                    <i class="fas fa-arrow-left text-sm"></i>
                    Kembali ke Daftar
                </a>
                <button type="submit" 
                        class="w-full sm:w-auto px-8 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-200 font-semibold flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                    <i class="fas fa-save text-sm"></i>
                    Simpan User Baru
                </button>
            </div>
        </form>
    </div>

    <!-- Informasi Tambahan -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-2xl p-6">
        <div class="flex items-start gap-4">
            <div class="bg-blue-100 rounded-full p-3 mt-1">
                <i class="fas fa-info-circle text-blue-600 text-lg"></i>
            </div>
            <div>
                <h3 class="font-semibold text-blue-800 mb-2">Informasi Penting</h3>
                <ul class="text-blue-700 text-sm space-y-2">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-blue-500 text-xs"></i>
                        Pastikan email yang dimasukkan valid dan aktif
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-blue-500 text-xs"></i>
                        Password harus minimal 8 karakter dan mudah diingat
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check-circle text-blue-500 text-xs"></i>
                        User akan langsung dapat mengakses sistem setelah dibuat
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Style tambahan untuk form yang lebih menarik -->
<style>
    .group input:focus, .group select:focus {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
    }
    
    select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
        background-position: right 0.5rem center;
        background-repeat: no-repeat;
        background-size: 1.5em 1.5em;
        padding-right: 2.5rem;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
</style>

<!-- Script untuk interaksi yang lebih smooth -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi untuk input fields
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-indigo-200');
            });
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-indigo-200');
            });
        });
        
        // Animasi hover untuk tombol
        const buttons = document.querySelectorAll('button, a[href]');
        buttons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection