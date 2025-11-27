@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-blue-800">Tambah User Bidang Baru</h1>
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        <div class="space-y-5">
            <div>
                <label class="block font-medium">Nama Lengkap</label>
                <input type="text" name="name" required class="w-full mt-1 px-4 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" required class="w-full mt-1 px-4 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block font-medium">Password</label>
                <input type="password" name="password" required class="w-full mt-1 px-4 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block font-medium">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required class="w-full mt-1 px-4 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block font-medium">NIP (Opsional)</label>
                <input type="text" name="nip" class="w-full mt-1 px-4 py-2 border rounded-lg">
            </div>
            <div>
                <label class="block font-medium">Bidang</label>
                <select name="bidang_id" required class="w-full mt-1 px-4 py-2 border rounded-lg">
                    <option value="">Pilih Bidang</option>
                    @foreach(\App\Models\Bidang::all() as $b)
                        <option value="{{ $b->id }}">{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-3 border rounded-lg">Batal</a>
                <button type="submit" class="px-8 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan User</button>
            </div>
        </div>
    </form>
</div>
@endsection