@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
            <h1 class="text-3xl font-bold flex items-center gap-4">
                <i class="fas fa-user-cog text-4xl"></i>
                Pengaturan Profil
            </h1>
        </div>

        <div class="p-10">
            <!-- Update Profil -->
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Akun</h2>
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" required 
                                   class="w-full px-5 py-4 border-2 rounded-xl focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ auth()->user()->email }}" required 
                                   class="w-full px-5 py-4 border-2 rounded-xl focus:border-blue-500">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="px-10 py-4 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-lg">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <hr class="my-12 border-gray-300">

            <!-- Ganti Password -->
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Ganti Password</h2>
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Password Lama</label>
                            <input type="password" name="current_password" required 
                                   class="w-full px-5 py-4 border-2 rounded-xl focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Password Baru</label>
                            <input type="password" name="password" required minlength="6"
                                   class="w-full px-5 py-4 border-2 rounded-xl">
                        </div>
                        <div>
                            <label class="block text-lg font-medium text-gray-700 mb-2">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full px-5 py-4 border-2 rounded-xl">
                        </div>
                    </div>
                    <div class="mt-8">
                        <button type="submit" class="px-10 py-4 bg-green-600 text-white rounded-xl hover:bg-green-700 font-bold text-lg">
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection