@extends('layouts.app')
@section('title', 'Riwayat Pengajuan')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header dengan gradient yang menarik -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-purple-600 to-indigo-700 bg-clip-text text-transparent mb-4">
            Riwayat Pengajuan Belanja
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Pantau dan kelola semua riwayat pengajuan belanja operasional
        </p>
        
        @if(auth()->user()->role === 'admin')
        <div class="inline-flex items-center gap-2 bg-red-50 border border-red-200 px-4 py-2 rounded-full mt-4">
            <i class="fas fa-shield-alt text-red-600"></i>
            <span class="text-red-700 font-medium">Mode Admin: Dapat menghapus data</span>
        </div>
        @endif
    </div>

    <!-- Filter Section dengan card yang lebih menarik -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8 border border-gray-100">
        <div class="p-8">
            <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center gap-3">
                <i class="fas fa-filter text-purple-600"></i>
                Filter Riwayat
            </h2>
            
            <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <!-- Status Filter -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-tag text-gray-400"></i>
                    </div>
                    <select name="status" class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring focus:ring-purple-200 transition-all duration-300 bg-white">
                        <option value="semua">Semua Status</option>
                        <option value="menunggu_verifikasi" {{ request('status')=='menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="disetujui" {{ request('status')=='disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak" {{ request('status')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Bidang Filter -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-building text-gray-400"></i>
                    </div>
                    <select name="bidang_id" class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring focus:ring-purple-200 transition-all duration-300 bg-white">
                        <option value="">Semua Bidang</option>
                        @foreach(\App\Models\Bidang::orderBy('nama_bidang')->get() as $b)
                            <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->nama_bidang }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Bulan Filter -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar-alt text-gray-400"></i>
                    </div>
                    <input type="number" name="bulan" min="1" max="12" placeholder="Bulan" value="{{ request('bulan') }}"
                           class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring focus:ring-purple-200 transition-all duration-300 text-center">
                </div>

                <!-- Tahun Filter -->
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-calendar text-gray-400"></i>
                    </div>
                    <input type="number" name="tahun" min="2020" placeholder="Tahun" value="{{ request('tahun') }}"
                           class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:border-purple-500 focus:ring focus:ring-purple-200 transition-all duration-300 text-center">
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2">
                        <i class="fas fa-search"></i>
                        Terapkan
                    </button>
                    <a href="{{ route('riwayat.index') }}" class="flex-1 bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white px-6 py-3 rounded-xl font-bold transition-all duration-300 transform hover:scale-105 flex items-center justify-center gap-2">
                        <i class="fas fa-redo"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Riwayat dengan desain yang lebih modern -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100">
        <!-- Header Tabel -->
        <div class="border-b border-gray-200">
            <div class="px-8 py-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center gap-3">
                        <i class="fas fa-history text-purple-600"></i>
                        Daftar Riwayat Pengajuan
                    </h2>
                    <div class="text-sm text-gray-500">
                        Total: <span class="font-bold text-purple-600">{{ $pengajuans->total() }}</span> data
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-hashtag text-purple-600"></i>
                                No. Pengajuan
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-user text-purple-600"></i>
                                Pengaju
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-building text-purple-600"></i>
                                Bidang
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-shopping-cart text-purple-600"></i>
                                Jenis Belanja
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-money-bill-wave text-purple-600"></i>
                                Biaya
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-tag text-purple-600"></i>
                                Status
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-calendar text-purple-600"></i>
                                Tanggal
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase">
                            <div class="flex items-center gap-2">
                                <i class="fas fa-cog text-purple-600"></i>
                                Aksi
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengajuans as $p)
                    <tr class="hover:bg-gray-50 transition-all duration-300 group 
                        {{ $p->status === 'disetujui' ? 'bg-green-50 hover:bg-green-100' : 
                           ($p->status === 'ditolak' ? 'bg-red-50 hover:bg-red-100' : 'bg-yellow-50 hover:bg-yellow-100') }}">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-purple-100 p-2 rounded-lg">
                                    <i class="fas fa-file-invoice text-purple-600"></i>
                                </div>
                                <span class="font-bold text-purple-700 group-hover:text-purple-900 transition-colors">
                                    {{ $p->nomor_pengajuan }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 p-2 rounded-full">
                                    <i class="fas fa-user text-blue-600 text-sm"></i>
                                </div>
                                <span class="font-medium text-gray-800">{{ $p->user->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                <i class="fas fa-building text-blue-600"></i>
                                {{ $p->bidang->nama_bidang }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <span class="text-gray-700 font-medium">{{ Str::limit($p->jenis_belanja, 40) }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="bg-green-100 p-2 rounded-lg">
                                    <i class="fas fa-coins text-green-600"></i>
                                </div>
                                <span class="font-bold text-green-700">
                                    Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $statusConfig = [
                                    'disetujui' => ['color' => 'green', 'icon' => 'check-circle'],
                                    'ditolak' => ['color' => 'red', 'icon' => 'times-circle'],
                                    'menunggu_verifikasi' => ['color' => 'yellow', 'icon' => 'clock']
                                ];
                                $config = $statusConfig[$p->status] ?? ['color' => 'gray', 'icon' => 'question-circle'];
                            @endphp
                            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs font-bold
                                bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800">
                                <i class="fas fa-{{ $config['icon'] }}"></i>
                                {{ ucwords(str_replace('_', ' ', $p->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-gray-600">
                                <i class="fas fa-calendar-day text-gray-400"></i>
                                <span class="font-medium">
                                    {{ $p->submitted_at ? \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y') : '-' }}
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <!-- Tombol Detail -->
                                <a href="{{ route('riwayat.show', $p) }}" 
                                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 shadow-md">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>

                                <!-- Tombol Hapus (HANYA ADMIN) -->
                                @if(auth()->user()->role === 'admin')
                                <form action="{{ route('riwayat.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('⚠️ PERINGATAN!\n\nAnda akan menghapus PERMANEN pengajuan:\n#{{ $p->nomor_pengajuan }}\n\n• Lampiran akan dihapus\n• Semua approval hilang\n• Tidak bisa dikembalikan!\n\nYakin ingin melanjutkan?')"
                                            class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-all duration-300 transform hover:scale-105 shadow-md">
                                        <i class="fas fa-trash-alt"></i>
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-16">
                            <div class="flex flex-col items-center justify-center">
                                <div class="bg-gray-100 p-8 rounded-full mb-6">
                                    <i class="fas fa-inbox text-6xl text-gray-400"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-gray-500 mb-2">Tidak ada riwayat pengajuan</h3>
                                <p class="text-gray-400 max-w-md">Belum ada data riwayat pengajuan yang sesuai dengan filter yang Anda terapkan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination dengan styling yang lebih baik -->
        @if($pengajuans->hasPages())
        <div class="border-t border-gray-200">
            <div class="px-8 py-6">
                {{ $pengajuans->appends(request()->query())->links('vendor.pagination.tailwind') }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Animasi untuk interaktivitas -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Animasi hover untuk baris tabel
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(5px)';
            });
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
            });
        });

        // Animasi untuk tombol
        const buttons = document.querySelectorAll('button, a');
        buttons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                if(this.classList.contains('transform')) {
                    this.style.transform = 'scale(1.05)';
                }
            });
            btn.addEventListener('mouseleave', function() {
                if(this.classList.contains('transform')) {
                    this.style.transform = 'scale(1)';
                }
            });
        });
    });
</script>

<style>
    /* Tambahan style untuk memperhalus transisi */
    .group {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Style untuk pagination kustom */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 0.5rem;
    }
    
    .pagination li {
        display: inline-block;
    }
    
    .pagination li a,
    .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .pagination li a {
        background-color: white;
        border: 1px solid #e5e7eb;
        color: #6b7280;
    }
    
    .pagination li a:hover {
        background-color: #f9fafb;
        border-color: #d1d5db;
    }
    
    .pagination li.active span {
        background-color: #8b5cf6;
        color: white;
        border-color: #8b5cf6;
    }
    
    .pagination li.disabled span {
        background-color: #f3f4f6;
        color: #9ca3af;
        border-color: #e5e7eb;
    }
</style>
@endsection