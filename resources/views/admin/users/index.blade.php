@extends('layouts.app')
@section('content')
<div class="max-w-7xl mx-auto py-8 px-4">
    <!-- Header Section -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent mb-3">
            Daftar User Bidang
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">
            Kelola semua pengguna yang memiliki akses untuk mengelola pengajuan belanja operasional
        </p>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden">
        <!-- Card Header -->
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-8 py-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 rounded-full p-3">
                        <i class="fas fa-users text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Semua Pengguna Sistem</h2>
                        <p class="text-blue-100 text-sm">Total {{ $users->count() }} user aktif</p>
                    </div>
                </div>
                <a href="{{ route('admin.users.create') }}" 
                   class="bg-white text-blue-600 px-6 py-3 rounded-xl hover:bg-blue-50 transform hover:scale-105 transition-all duration-200 font-semibold flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <i class="fas fa-user-plus text-sm"></i>
                    Tambah User Baru
                </a>
            </div>
        </div>

        <!-- Table Container -->
        <div class="p-6">
            <!-- Search and Filters -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 justify-between items-start sm:items-center">
                <div class="relative w-full sm:w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" id="searchInput" 
                           class="pl-10 pr-4 py-2 w-full border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                           placeholder="Cari user...">
                </div>
                
            </div>

            <!-- Table -->
            <div class="overflow-x-auto rounded-2xl border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-user text-blue-500 text-sm"></i>
                                    Nama User
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-envelope text-blue-500 text-sm"></i>
                                    Email
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-building text-blue-500 text-sm"></i>
                                    Bidang
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-id-card text-blue-500 text-sm"></i>
                                    NIP
                                </div>
                            </th>
                        
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                        <tr class="hover:bg-blue-50 transition-all duration-200 group">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full w-10 h-10 flex items-center justify-center text-white font-semibold text-sm">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors duration-200">
                                            {{ $user->name }}
                                        </div>
                                        <div class="text-xs text-gray-500">User Aktif</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-gray-900">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    <i class="fas fa-building mr-1 text-xs"></i>
                                    {{ $user->bidang->nama_bidang }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-gray-900 flex items-center gap-2">
                                    @if($user->nip)
                                        <i class="fas fa-check-circle text-green-500 text-sm"></i>
                                        {{ $user->nip }}
                                    @else
                                        <span class="text-gray-400 italic">-</span>
                                    @endif
                                </div>
                            </td>
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Table Footer -->
            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500 text-sm"></i>
                    <span>Menampilkan {{ $users->count() }} dari {{ $users->count() }} user</span>
                </div>
                <div class="flex items-center gap-4">
                    <button class="px-4 py-2 border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200 flex items-center gap-2">
                        <i class="fas fa-chevron-left text-xs"></i>
                        Sebelumnya
                    </button>
                    <span class="text-gray-700 font-medium">Halaman 1</span>
                    <button class="px-4 py-2 border border-gray-300 rounded-xl hover:bg-gray-50 transition-all duration-200 flex items-center gap-2">
                        Selanjutnya
                        <i class="fas fa-chevron-right text-xs"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

<!-- Styles -->
<style>
    .hover\:bg-blue-50:hover {
        background-color: rgba(59, 130, 246, 0.05);
    }
    
    table tbody tr {
        transition: all 0.3s ease;
    }
    
    table tbody tr:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }
</style>

<!-- Script untuk interaksi -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('tbody tr');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Hover effects for buttons
        const actionButtons = document.querySelectorAll('button');
        actionButtons.forEach(button => {
            button.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
            });
            button.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Smooth animations for table rows
        tableRows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.5s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endsection