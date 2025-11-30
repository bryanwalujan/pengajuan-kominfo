@extends('layouts.app')
@section('title', 'Tambah Bidang Baru')

@section('content')
<div class="max-w-4xl mx-auto py-8">
    <!-- Header Section -->
    <div class="mb-8 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-teal-500 to-blue-500 rounded-full mb-4 shadow-lg">
            <i class="fas fa-plus-circle text-white text-2xl"></i>
        </div>
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-teal-600 to-blue-600 bg-clip-text text-transparent mb-4">
            Tambah Bidang Baru
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Tambahkan bidang baru ke dalam struktur organisasi
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-teal-500 to-blue-600 px-8 py-6 text-white">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-full p-3">
                    <i class="fas fa-building text-2xl"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold">Form Bidang Baru</h2>
                    <p class="text-teal-100 opacity-90">Isi informasi bidang di bawah ini</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="p-8">
            <form action="{{ route('admin.bidangs.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Input Field -->
                <div class="space-y-2">
                    <label class="block text-lg font-semibold text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-tag text-teal-500"></i>
                        Nama Bidang
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-building text-gray-400"></i>
                        </div>
                        <input type="text" name="nama_bidang" required 
                               class="w-full pl-10 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-300 shadow-sm"
                               placeholder="Contoh: Sekretariat, Multimedia, Persandian, e-Gov"
                               value="{{ old('nama_bidang') }}">
                    </div>
                    @error('nama_bidang')
                        <div class="flex items-center gap-2 mt-2 text-red-500">
                            <i class="fas fa-exclamation-circle"></i>
                            <p class="text-sm">{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.bidangs.index') }}" 
                       class="px-8 py-4 border border-gray-300 rounded-xl hover:bg-gray-50 font-medium flex items-center justify-center gap-2 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <button type="submit" 
                            class="px-8 py-4 bg-gradient-to-r from-teal-500 to-blue-500 text-white rounded-xl hover:shadow-lg font-semibold flex items-center justify-center gap-2 transition-all duration-300 transform hover:-translate-y-1">
                        <i class="fas fa-save"></i>
                        Simpan Bidang
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tips Section -->
    <div class="mt-8 bg-gradient-to-r from-teal-50 to-blue-50 border border-teal-200 rounded-2xl p-6 max-w-2xl mx-auto">
        <div class="flex items-start gap-3">
            <div class="bg-teal-100 rounded-full p-2 mt-1">
                <i class="fas fa-lightbulb text-teal-600"></i>
            </div>
            <div>
                <h3 class="font-semibold text-teal-800 mb-1">Tips Penamaan Bidang</h3>
                <p class="text-sm text-teal-700">
                    Gunakan nama yang jelas dan deskriptif. Contoh: "Sekretariat", "Bidang Multimedia", 
                    "Subbagian Persandian", dll. Pastikan nama belum digunakan sebelumnya.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Animasi dan Interaksi -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animasi input focus
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-teal-200');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-teal-200');
        });
    });

    // Animasi tombol submit
    const submitBtn = document.querySelector('button[type="submit"]');
    submitBtn.addEventListener('mouseenter', function() {
        this.classList.add('shadow-xl');
    });
    
    submitBtn.addEventListener('mouseleave', function() {
        this.classList.remove('shadow-xl');
    });

    // Validasi form dengan feedback visual
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const input = document.querySelector('input[name="nama_bidang"]');
        
        if (!input.value.trim()) {
            e.preventDefault();
            input.classList.add('border-red-500', 'bg-red-50');
            
            // Animasi shake
            input.classList.add('animate-shake');
            setTimeout(() => {
                input.classList.remove('animate-shake');
            }, 500);
        }
    });
});
</script>

<style>
/* Animasi shake untuk validasi */
@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    75% { transform: translateX(5px); }
}

.animate-shake {
    animation: shake 0.5s ease-in-out;
}

/* Transisi halus untuk semua elemen */
* {
    transition-property: color, background-color, border-color, transform, box-shadow;
    transition-duration: 300ms;
    transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
}

/* Efek hover untuk card */
.bg-white:hover {
    transform: translateY(-2px);
}
</style>
@endsection