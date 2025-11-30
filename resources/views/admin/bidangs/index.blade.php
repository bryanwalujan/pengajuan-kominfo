@extends('layouts.app')
@section('title', 'Daftar Bidang')

@section('content')
<div class="max-w-7xl mx-auto py-8">
    <!-- Header Section -->
    <div class="mb-8 text-center">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent mb-4">
            Manajemen Bidang
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Kelola struktur bidang organisasi dengan mudah dan efisien
        </p>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-700 px-8 py-6 text-white">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 rounded-full p-3">
                        <i class="fas fa-sitemap text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">Daftar Bidang</h2>
                        <p class="text-blue-100 opacity-90">Total {{ $bidangs->count() }} bidang terdaftar</p>
                    </div>
                </div>
                <a href="{{ route('admin.bidangs.create') }}" 
                   class="bg-white text-blue-600 px-6 py-3 rounded-xl hover:bg-blue-50 transform hover:scale-105 transition-all duration-300 font-semibold flex items-center gap-2 shadow-lg">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Bidang Baru
                </a>
            </div>
        </div>

        <!-- Table Section -->
        <div class="p-8">
            @if($bidangs->count() > 0)
            <div class="overflow-x-auto rounded-2xl border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-hashtag text-blue-500"></i>
                                    No
                                </div>
                            </th>
                            <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-building text-blue-500"></i>
                                    Nama Bidang
                                </div>
                            </th>
                            <th class="px-8 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-cog text-blue-500"></i>
                                    Aksi
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($bidangs as $i => $bidang)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 font-semibold">
                                        {{ $i+1 }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-lg p-2">
                                        <i class="fas fa-building text-white text-sm"></i>
                                    </div>
                                    <span class="text-lg font-medium text-gray-800">{{ $bidang->nama_bidang }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <form action="{{ route('admin.bidangs.destroy', $bidang) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus bidang {{ $bidang->nama_bidang }}?')" 
                                            class="bg-red-50 text-red-600 px-4 py-2 rounded-lg hover:bg-red-100 transform hover:scale-105 transition-all duration-300 font-medium flex items-center gap-2 group-hover:bg-red-50">
                                        <i class="fas fa-trash-alt"></i>
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl p-8 max-w-md mx-auto">
                    <div class="bg-white rounded-full p-4 w-20 h-20 mx-auto mb-4 shadow-lg">
                        <i class="fas fa-building text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Bidang</h3>
                    <p class="text-gray-500 mb-6">Mulai dengan menambahkan bidang pertama Anda</p>
                    <a href="{{ route('admin.bidangs.create') }}" 
                       class="bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-3 rounded-xl hover:shadow-lg transform hover:scale-105 transition-all duration-300 inline-flex items-center gap-2">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Bidang Pertama
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Informasi Footer -->
    <div class="mt-8 text-center">
        <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 px-6 py-3 rounded-2xl">
            <i class="fas fa-info-circle text-blue-500"></i>
            <p class="text-sm text-gray-600">
                Bidang yang dihapus akan hilang secara permanen dari sistem
            </p>
        </div>
    </div>
</div>

<!-- Sweet Alert untuk Konfirmasi Hapus -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tambahkan animasi hover untuk rows
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });

    // Konfirmasi hapus yang lebih menarik
    const deleteForms = document.querySelectorAll('form[action*="destroy"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            const bidangName = this.getAttribute('action').split('/').pop();
            
            if (!confirm(`Yakin ingin menghapus bidang ini? Tindakan ini tidak dapat dibatalkan.`)) {
                e.preventDefault();
            } else {
                // Animasi loading
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
                button.disabled = true;
            }
        });
    });
});
</script>

<style>
/* Animasi tambahan */
tbody tr {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Custom scrollbar untuk tabel */
.overflow-x-auto::-webkit-scrollbar {
    height: 8px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 10px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}
</style>
@endsection