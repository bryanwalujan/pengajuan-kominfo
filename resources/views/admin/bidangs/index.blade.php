@extends('layouts.app')
@section('content')
<div class="bg-white rounded-xl shadow-lg p-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-blue-800">Daftar Bidang</h1>
        <a href="{{ route('admin.bidangs.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">+ Tambah Bidang</a>
    </div>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Bidang</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($bidangs as $i => $bidang)
            <tr>
                <td class="px-6 py-4">{{ $i+1 }}</td>
                <td class="px-6 py-4">{{ $bidang->nama_bidang }}</td>
                <td class="px-6 py-4">
                    <form action="{{ route('admin.bidangs.destroy', $bidang) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus bidang ini?')" class="text-red-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection