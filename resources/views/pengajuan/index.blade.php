@extends('layouts.app')
@section('title', 'Pengajuan Saya')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
            Pengajuan Saya
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Kelola dan pantau semua pengajuan belanja operasional yang telah Anda buat
        </p>
    </div>

    <!-- Action Button -->
    <div class="flex justify-between items-center mb-8">
        <div class="flex items-center gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-2xl px-6 py-3">
                <div class="flex items-center gap-3">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                    <span class="text-gray-700">
                        Bidang: <strong class="text-blue-600">{{ auth()->user()->bidang?->nama_bidang ?? 'Belum ditentukan' }}</strong>
                    </span>
                </div>
            </div>
        </div>
        
        <a href="{{ route('pengajuan.create') }}" 
           class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-2xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 inline-flex items-center gap-3 font-semibold">
            <i class="fas fa-plus-circle text-xl group-hover:scale-110 transition-transform"></i>
            Buat Pengajuan Baru
        </a>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Pengajuan</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $pengajuans->total() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-file-alt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Menunggu</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $pengajuans->where('status', 'menunggu_verifikasi')->count() }}
                    </p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-xl">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Disetujui</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $pengajuans->where('status', 'disetujui')->count() }}
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Ditolak</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $pengajuans->where('status', 'ditolak')->count() }}
                    </p>
                </div>
                <div class="bg-red-100 p-3 rounded-xl">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
        <!-- Table Header -->
        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-3">
                <i class="fas fa-list-alt text-blue-600"></i>
                Daftar Pengajuan
            </h2>
        </div>

        <div class="p-6">
            @if($pengajuans->count() > 0)
            <div class="overflow-x-auto rounded-2xl shadow-sm border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50">
                        <tr>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-hashtag text-blue-600"></i>
                                    No. Pengajuan
                                </div>
                            </th>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-tag text-blue-600"></i>
                                    Jenis Belanja
                                </div>
                            </th>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-money-bill-wave text-blue-600"></i>
                                    Estimasi Biaya
                                </div>
                            </th>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-info-circle text-blue-600"></i>
                                    Status
                                </div>
                            </th>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-calendar text-blue-600"></i>
                                    Tanggal
                                </div>
                            </th>
                            <th class="px-8 py-5 text-left text-sm font-bold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-cog text-blue-600"></i>
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($pengajuans as $p)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group {{ $p->status === 'disetujui' ? 'bg-green-50 hover:bg-green-100' : ($p->status === 'ditolak' ? 'bg-red-50 hover:bg-red-100' : '') }}">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-100 p-2 rounded-lg">
                                        <i class="fas fa-file-invoice text-blue-600 text-sm"></i>
                                    </div>
                                    <span class="font-semibold text-gray-900">{{ $p->nomor_pengajuan }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-gray-700 font-medium">{{ $p->jenis_belanja }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-wallet text-green-600"></i>
                                    <span class="font-bold text-gray-900">Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    @if($p->status === 'disetujui')
                                        <div class="bg-green-100 p-2 rounded-lg">
                                            <i class="fas fa-check-circle text-green-600"></i>
                                        </div>
                                        <span class="px-4 py-2 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                            Disetujui
                                        </span>
                                    @elseif($p->status === 'ditolak')
                                        <div class="bg-red-100 p-2 rounded-lg">
                                            <i class="fas fa-times-circle text-red-600"></i>
                                        </div>
                                        <span class="px-4 py-2 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                    @elseif($p->status === 'menunggu_verifikasi')
                                        <div class="bg-yellow-100 p-2 rounded-lg">
                                            <i class="fas fa-clock text-yellow-600"></i>
                                        </div>
                                        <span class="px-4 py-2 rounded-full text-xs font-bold bg-yellow-100 text-yellow-800">
                                            Menunggu Verifikasi
                                        </span>
                                    @else
                                        <div class="bg-gray-100 p-2 rounded-lg">
                                            <i class="fas fa-ellipsis-h text-gray-600"></i>
                                        </div>
                                        <span class="px-4 py-2 rounded-full text-xs font-bold bg-gray-100 text-gray-800">
                                            {{ ucwords(str_replace('_', ' ', $p->status)) }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-2 text-gray-600">
                                    <i class="fas fa-calendar-day text-blue-600"></i>
                                    <span class="font-medium">
                                        {{ $p->submitted_at ? \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y') : '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <a href="{{ route('pengajuan.show', $p) }}" 
                                   class="group inline-flex items-center gap-2 bg-blue-600 text-white px-6 py-3 rounded-xl hover:bg-blue-700 transform hover:scale-105 transition-all duration-200 font-medium">
                                    <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    Menampilkan {{ $pengajuans->firstItem() ?? 0 }} - {{ $pengajuans->lastItem() ?? 0 }} dari {{ $pengajuans->total() }} pengajuan
                </div>
                <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-200">
                    {{ $pengajuans->links() }}
                </div>
            </div>

            @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="max-w-md mx-auto">
                    <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl p-12 mb-6">
                        <i class="fas fa-inbox text-8xl text-blue-300 mb-6"></i>
                        <h3 class="text-2xl font-bold text-gray-700 mb-3">Belum ada pengajuan</h3>
                        <p class="text-gray-500 mb-8">
                            Mulai buat pengajuan pertama Anda untuk mengajukan belanja operasional
                        </p>
                        <a href="{{ route('pengajuan.create') }}" 
                           class="inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-4 rounded-2xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300 font-semibold">
                            <i class="fas fa-plus-circle"></i>
                            Buat Pengajuan Pertama
                        </a>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Animasi tambahan -->
<style>
    .group:hover .group-hover\:scale-110 {
        transform: scale(1.1);
    }
    
    tr {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .shadow-custom {
        box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.1);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi hover untuk rows
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
                this.style.boxShadow = '0 10px 25px -5px rgba(0, 0, 0, 0.1)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    });
</script>
@endsection