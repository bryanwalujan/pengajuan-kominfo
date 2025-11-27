@extends('layouts.app')
@section('title', 'Pengajuan Saya')

@section('content')
<div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
        <h1 class="text-3xl font-bold">Pengajuan Saya</h1>
    </div>
    <div class="p-8">
        <div class="text-right mb-6">
            <a href="{{ route('pengajuan.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-flex items-center gap-2">
                <i class="fas fa-plus"></i> Buat Pengajuan Baru
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">No. Pengajuan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Jenis</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Biaya</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($pengajuans as $p)
                    <tr class="{{ $p->status === 'disetujui' ? 'bg-green-50' : ($p->status === 'ditolak' ? 'bg-red-50' : '') }}">
                        <td class="px-6 py-4 font-medium">{{ $p->nomor_pengajuan }}</td>
                        <td class="px-6 py-4">{{ $p->jenis_belanja }}</td>
                        <td class="px-6 py-4">Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-4 py-2 rounded-full text-xs font-bold
                                {{ $p->status === 'disetujui' ? 'bg-green-100 text-green-800' : 
                                   ($p->status === 'ditolak' ? 'bg-red-100 text-red-800' : 
                                   ($p->status === 'menunggu_verifikasi' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800')) }}">
                                {{ ucwords(str_replace('_', ' ', $p->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $p->submitted_at ? \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('pengajuan.show', $p) }}" class="text-indigo-600 hover:underline font-medium">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-20 text-gray-500">
                            <i class="fas fa-inbox text-8xl mb-6 text-gray-300"></i>
                            <p class="text-2xl">Belum ada pengajuan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-8">{{ $pengajuans->links() }}</div>
    </div>
</div>
@endsection