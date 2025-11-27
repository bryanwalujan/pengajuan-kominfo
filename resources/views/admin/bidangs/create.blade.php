@extends('layouts.app')
@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-teal-700 mb-8 text-center">Tambah Bidang Baru</h1>

    <form action="{{ route('admin.bidangs.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Bidang</label>
            <input type="text" name="nama_bidang" required 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                   placeholder="Contoh: Sekretariat, Multimedia, Persandian, e-Gov">
            @error('nama_bidang')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-4">
            <a href="{{ route('admin.bidangs.index') }}" 
               class="px-6 py-3 border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" 
                    class="px-8 py-3 bg-teal-600 text-white rounded-lg hover:bg-teal-700 font-semibold shadow-lg">
                Simpan Bidang
            </button>
        </div>
    </form>
</div>
@endsection