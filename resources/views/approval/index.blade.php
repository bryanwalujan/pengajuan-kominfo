@extends('layouts.app')
@section('title', 'Menunggu Approval')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-gradient-to-br from-white to-amber-50 rounded-3xl shadow-2xl overflow-hidden border border-amber-100">
        <!-- Header dengan gradient yang lebih menarik -->
        <div class="bg-gradient-to-r from-amber-500 to-orange-600 text-white p-8 relative overflow-hidden">
            <div class="absolute inset-0 bg-white/10 transform -skew-y-6 origin-top-right"></div>
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="bg-white/20 p-4 rounded-2xl">
                            <i class="fas fa-clipboard-check text-3xl"></i>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">Menunggu Persetujuan Anda</h1>
                            <p class="mt-1 text-amber-100">Anda sebagai: <strong>{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</strong></p>
                        </div>
                    </div>
                    <div class="bg-white/20 px-4 py-2 rounded-full">
                        <span class="text-xl font-bold">{{ $pengajuans->count() }} Pengajuan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Konten utama -->
        <div class="p-8 space-y-8">
            @forelse($pengajuans as $p)
            <div class="bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-200 overflow-hidden">
                <div class="p-8 space-y-6">
                    <!-- Header pengajuan -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-gray-100">
                        <div class="flex items-center gap-4">
                            <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                                #{{ $p->nomor_pengajuan }}
                            </span>
                            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-medium flex items-center gap-2">
                                <i class="fas fa-building"></i>
                                {{ $p->bidang->nama_bidang }}
                            </span>
                        </div>
                        <div class="text-sm text-gray-500 flex items-center gap-2">
                            <i class="far fa-clock"></i>
                            Diajukan: {{ \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <!-- Detail pengajuan -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Informasi pengajuan -->
                        <div class="space-y-6">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-800 mb-3 flex items-center gap-3">
                                    <i class="fas fa-shopping-cart text-blue-500"></i>
                                    {{ $p->jenis_belanja }}
                                </h3>
                                <p class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-xl border border-gray-200">
                                    {{ $p->rincian_barang }}
                                </p>
                            </div>

                            <!-- Grid informasi detail -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl border border-gray-200">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-user text-purple-500"></i>
                                        <span class="font-medium text-gray-600">Pengaju</span>
                                    </div>
                                    <strong class="text-lg text-gray-800">{{ $p->user->name }}</strong>
                                </div>
                                
                                <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl border border-gray-200">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-boxes text-green-500"></i>
                                        <span class="font-medium text-gray-600">Jumlah</span>
                                    </div>
                                    <strong class="text-lg text-gray-800">{{ $p->jumlah }} unit</strong>
                                </div>
                                
                                <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl border border-gray-200">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="fas fa-coins text-amber-500"></i>
                                        <span class="font-medium text-gray-600">Estimasi Biaya</span>
                                    </div>
                                    <strong class="text-lg text-green-600">Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}</strong>
                                </div>
                                
                                <div class="bg-gradient-to-br from-gray-50 to-white p-4 rounded-xl border border-gray-200">
                                    <div class="flex items-center gap-3 mb-2">
                                        <i class="far fa-calendar text-blue-500"></i>
                                        <span class="font-medium text-gray-600">Tanggal Pengajuan</span>
                                    </div>
                                    <strong class="text-lg text-gray-800">{{ \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y') }}</strong>
                                </div>
                            </div>

                            <!-- Lampiran -->
                            @if($p->lampiran)
                            <div class="flex items-center gap-3">
                                <i class="fas fa-paperclip text-gray-400"></i>
                                <a href="{{ asset('storage/'.$p->lampiran) }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-2 transition-colors">
                                    <i class="fas fa-external-link-alt text-sm"></i>
                                    Lihat Lampiran
                                </a>
                            </div>
                            @endif
                        </div>

                        <!-- Form approval -->
                        <div class="space-y-6">
                            <!-- Form Setujui -->
                            <form action="{{ route('approval.approve', $p) }}" method="POST" 
                                  class="bg-gradient-to-br from-green-50 to-emerald-100 p-6 rounded-2xl border border-green-200">
                                @csrf
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-green-500 p-2 rounded-full">
                                        <i class="fas fa-check text-white text-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-bold text-green-800">Setujui Pengajuan</h4>
                                </div>
                                <textarea name="catatan" rows="3" 
                                          placeholder="Tambahkan catatan persetujuan (opsional)"
                                          class="w-full px-4 py-3 border border-green-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all resize-none"></textarea>
                                <button type="submit" 
                                        class="w-full mt-4 bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-xl hover:from-green-600 hover:to-green-700 font-bold text-lg shadow-lg transition-all duration-300 flex items-center justify-center gap-3">
                                    <i class="fas fa-check-circle"></i>
                                    SETUJUI PENGAJUAN
                                </button>
                            </form>

                            <!-- Form Tolak -->
                            <form action="{{ route('approval.reject', $p) }}" method="POST"
                                  class="bg-gradient-to-br from-red-50 to-pink-100 p-6 rounded-2xl border border-red-200">
                                @csrf
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-red-500 p-2 rounded-full">
                                        <i class="fas fa-times text-white text-lg"></i>
                                    </div>
                                    <h4 class="text-xl font-bold text-red-800">Tolak Pengajuan</h4>
                                </div>
                                <textarea name="alasan" rows="3" 
                                          placeholder="Berikan alasan penolakan..."
                                          required
                                          class="w-full px-4 py-3 border border-red-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all resize-none"></textarea>
                                <button type="submit" 
                                        class="w-full mt-4 bg-gradient-to-r from-red-500 to-red-600 text-white py-4 rounded-xl hover:from-red-600 hover:to-red-700 font-bold text-lg shadow-lg transition-all duration-300 flex items-center justify-center gap-3">
                                    <i class="fas fa-times-circle"></i>
                                    TOLAK PENGAJUAN
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <!-- State kosong -->
            <div class="text-center py-20">
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 w-32 h-32 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i class="fas fa-check-double text-6xl text-gray-400"></i>
                </div>
                <h3 class="text-3xl font-bold text-gray-600 mb-4">Tidak Ada Pengajuan Menunggu</h3>
                <p class="text-xl text-gray-500 max-w-md mx-auto">
                    Semua pengajuan telah diproses. Silakan kembali nanti untuk meninjau pengajuan baru.
                </p>
            </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Animasi tambahan -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi untuk form buttons
        const approveButtons = document.querySelectorAll('button[type="submit"]');
        approveButtons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-2px)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Animasi untuk card pengajuan
        const pengajuanCards = document.querySelectorAll('.bg-white.rounded-2xl');
        pengajuanCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate-fade-in-up');
        });
    });
</script>

<style>
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fade-in-up 0.5s ease-out forwards;
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f5f9;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection