@extends('layouts.app')
@section('title', 'Detail Pengajuan #{{ $pengajuan->nomor_pengajuan }}')

@section('content')
<div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden">
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
        <h1 class="text-3xl font-bold">Detail Pengajuan #{{ $pengajuan->nomor_pengajuan }}</h1>
    </div>

    <div class="p-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Informasi Pengajuan</h2>
                <table class="w-full text-lg">
                    <tr><td class="py-3 font-medium text-gray-600">Pengaju</td><td class="py-3">: {{ $pengajuan->user->name }}</td></tr>
                    <tr><td class="py-3 font-medium text-gray-600">Bidang</td><td class="py-3">: {{ $pengajuan->bidang->nama_bidang }}</td></tr>
                    <tr><td class="py-3 font-medium text-gray-600">Jenis Belanja</td><td class="py-3">: {{ $pengajuan->jenis_belanja }}</td></tr>
                    <tr><td class="py-3 font-medium text-gray-600">Rincian</td><td class="py-3">: {{ $pengajuan->rincian_barang }}</td></tr>
                    <tr><td class="py-3 font-medium text-gray-600">Jumlah</td><td class="py-3">: {{ $pengajuan->jumlah }} unit</td></tr>
                    <tr><td class="py-3 font-medium text-green-600 text-xl">Estimasi Biaya</td><td class="py-3 text-xl">: Rp {{ number_format($pengajuan->estimasi_biaya, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-3 font-medium text-gray-600">Status</td><td class="py-3">
                        <span class="px-5 py-2 rounded-full text-lg font-bold
                            {{ $pengajuan->status === 'disetujui' ? 'bg-green-100 text-green-800' : 
                               ($pengajuan->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                            {{ ucwords(str_replace('_', ' ', $pengajuan->status)) }}
                        </span>
                    </td></tr>
                </table>

                @if($pengajuan->lampiran)
                <div class="mt-8">
                    <a href="{{ asset('storage/'.$pengajuan->lampiran) }}" target="_blank" class="inline-flex items-center gap-3 bg-blue-600 text-white px-6 py-4 rounded-xl hover:bg-blue-700 text-lg font-medium">
                        <i class="fas fa-paperclip"></i> Lihat Lampiran
                    </a>
                </div>
                @endif
            </div>

            <div>
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Riwayat Persetujuan</h2>
                <div class="space-y-6">
                    @forelse($pengajuan->approvals as $a)
                    <div class="border-l-4 {{ $a->status === 'approved' ? 'border-green-500' : 'border-red-500' }} pl-6">
                        <p class="font-bold text-lg">{{ $a->user->name }}</p>
                        <p class="text-sm text-gray-600">{{ ucwords(str_replace('_', ' ', $a->user->role)) }}</p>
                        <p class="text-sm mt-1">{{ $a->status === 'approved' ? 'Menyetujui' : 'Menolak' }} - {{ \Carbon\Carbon::parse($a->approved_at)->format('d/m/Y H:i') }}</p>
                        @if($a->catatan)
                            <p class="italic text-gray-700 mt-2">"{{ $a->catatan }}"</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-gray-500 italic">Belum ada persetujuan</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="mt-12 text-right">
            <a href="javascript:history.back()" class="px-8 py-4 border-2 border-gray-300 rounded-xl hover:bg-gray-50 text-lg font-medium">
                Kembali
            </a>
        </div>
    </div>
</div>
@endsection