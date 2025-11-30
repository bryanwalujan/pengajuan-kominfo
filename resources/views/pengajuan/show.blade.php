@extends('layouts.app')
@section('title', 'Detail Pengajuan #' . $pengajuan->nomor_pengajuan)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header Section -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
            Detail Pengajuan
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Informasi lengkap dan riwayat persetujuan untuk pengajuan belanja operasional
        </p>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
        <!-- Header Card -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                <div>
                    <h1 class="text-3xl font-bold mb-2">#{{ $pengajuan->nomor_pengajuan }}</h1>
                    <div class="flex items-center gap-3">
                        <div class="bg-blue-500/20 p-2 rounded-xl">
                            <i class="fas fa-user text-xl"></i>
                        </div>
                        <span class="text-blue-100">Oleh: {{ $pengajuan->user->name }}</span>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-2xl">
                        <div class="text-center">
                            <p class="text-sm text-blue-100">Estimasi Biaya</p>
                            <p class="text-2xl font-bold">Rp {{ number_format($pengajuan->estimasi_biaya, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    
                    <div class="bg-white/20 backdrop-blur-sm p-4 rounded-2xl">
                        <div class="text-center">
                            <p class="text-sm text-blue-100"></p>
                            <span class="px-4 py-2 rounded-full text-sm font-bold
                                {{ $pengajuan->status === 'disetujui' ? 'bg-green-500 text-white' : 
                                   ($pengajuan->status === 'ditolak' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white') }}">
                                {{ ucwords(str_replace('_', ' ', $pengajuan->status)) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Informasi Pengajuan -->
                <div class="bg-gradient-to-br from-gray-50 to-blue-50 rounded-2xl p-8 shadow-sm border border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <div class="bg-blue-100 p-3 rounded-xl">
                            <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                        </div>
                        Informasi Pengajuan
                    </h2>
                    
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl shadow-sm">
                                <i class="fas fa-building text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Bidang</p>
                                <p class="text-lg font-semibold text-gray-800">{{ $pengajuan->bidang->nama_bidang }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl shadow-sm">
                                <i class="fas fa-tag text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Jenis Belanja</p>
                                <p class="text-lg font-semibold text-gray-800">{{ $pengajuan->jenis_belanja }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl shadow-sm">
                                <i class="fas fa-list text-purple-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Rincian Barang</p>
                                <p class="text-lg font-semibold text-gray-800">{{ $pengajuan->rincian_barang }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl shadow-sm">
                                <i class="fas fa-boxes text-orange-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Jumlah</p>
                                <p class="text-lg font-semibold text-gray-800">{{ $pengajuan->jumlah }} unit</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start gap-4">
                            <div class="bg-white p-3 rounded-xl shadow-sm">
                                <i class="fas fa-calendar text-red-600"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-500">Tanggal Pengajuan</p>
                                <p class="text-lg font-semibold text-gray-800">
                                    {{ $pengajuan->submitted_at ? \Carbon\Carbon::parse($pengajuan->submitted_at)->format('d F Y') : '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Lampiran -->
                    @if($pengajuan->lampiran)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <a href="{{ asset('storage/'.$pengajuan->lampiran) }}" target="_blank" 
                           class="group inline-flex items-center gap-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-4 rounded-xl hover:shadow-xl transform hover:scale-105 transition-all duration-300 font-medium">
                            <i class="fas fa-paperclip text-xl group-hover:scale-110 transition-transform"></i>
                            Lihat Lampiran
                        </a>
                    </div>
                    @endif
                </div>

                <!-- Riwayat Persetujuan -->
                <div class="bg-gradient-to-br from-gray-50 to-indigo-50 rounded-2xl p-8 shadow-sm border border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                        <div class="bg-indigo-100 p-3 rounded-xl">
                            <i class="fas fa-history text-indigo-600 text-xl"></i>
                        </div>
                        Riwayat Persetujuan
                    </h2>
                    
                    <div class="space-y-6">
                        @forelse($pengajuan->approvals as $a)
                        <div class="relative">
                            <!-- Timeline connector -->
                            @if(!$loop->last)
                            <div class="absolute left-6 top-12 w-0.5 h-16 bg-gray-300"></div>
                            @endif
                            
                            <div class="flex gap-4">
                                <div class="flex-shrink-0">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center 
                                        {{ $a->status === 'approved' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                        <i class="fas {{ $a->status === 'approved' ? 'fa-check' : 'fa-times' }} text-lg"></i>
                                    </div>
                                </div>
                                
                                <div class="flex-1 bg-white rounded-xl p-5 shadow-sm border border-gray-200 hover:shadow-md transition-shadow duration-300">
                                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                                        <h3 class="font-bold text-lg text-gray-800">{{ $a->user->name }}</h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">
                                            {{ ucwords(str_replace('_', ' ', $a->user->role)) }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ \Carbon\Carbon::parse($a->approved_at)->format('d F Y H:i') }}</span>
                                    </div>
                                    
                                    @if($a->catatan)
                                    <div class="bg-gray-50 rounded-lg p-4 border-l-4 
                                        {{ $a->status === 'approved' ? 'border-green-500' : 'border-red-500' }}">
                                        <p class="text-gray-700 italic">"{{ $a->catatan }}"</p>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="bg-gray-50 rounded-2xl p-8">
                                <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
                                <h3 class="text-xl font-bold text-gray-600 mb-2">Belum ada persetujuan</h3>
                                <p class="text-gray-500">Riwayat persetujuan akan muncul di sini</p>
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-between items-center pt-8 border-t border-gray-200">
                <div class="text-sm text-gray-500">
                    Terakhir diupdate: {{ $pengajuan->updated_at ? \Carbon\Carbon::parse($pengajuan->updated_at)->format('d F Y H:i') : '-' }}
                </div>
                
                <div class="flex gap-4">
                    <a href="javascript:history.back()" 
                       class="group inline-flex items-center gap-3 border-2 border-gray-300 text-gray-700 px-8 py-4 rounded-2xl hover:bg-gray-50 hover:border-gray-400 transform hover:scale-105 transition-all duration-300 font-medium">
                        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                        Kembali
                    </a>
                    
                    @if($pengajuan->status === 'menunggu_verifikasi')
                    <button class="group inline-flex items-center gap-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-8 py-4 rounded-2xl hover:shadow-xl transform hover:scale-105 transition-all duration-300 font-medium">
                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                        Edit Pengajuan
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Animasi tambahan -->
<style>
    .group:hover .group-hover\:scale-110 {
        transform: scale(1.1);
    }
    
    .shadow-custom {
        box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.1);
    }
    
    .backdrop-blur-sm {
        backdrop-filter: blur(8px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi hover untuk cards
        const cards = document.querySelectorAll('.bg-white');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'all 0.3s ease';
            });
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Animasi timeline items
        const timelineItems = document.querySelectorAll('.relative');
        timelineItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                item.style.transition = 'all 0.5s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
            }, index * 200);
        });
    });
</script>
@endsection