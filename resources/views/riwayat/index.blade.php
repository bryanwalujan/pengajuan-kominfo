@extends('layouts.app')
@section('title', 'Riwayat Pengajuan'))

@section('content')
<div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
    <div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white p-8">
        <div class="flex justify-between items-center">
            <h1 class="text-3xl font-bold">Riwayat Pengajuan Belanja</h1>
            @if(auth()->user()->role === 'admin')
                <span class="bg-red-600/20 text-white px-4 py-2 rounded-full text-sm font-medium">
                    Mode Admin: Bisa Hapus Data
                </span>
            @endif
        </div>
    </div>

    <!-- Filter -->
    <div class="p-8 border-b bg-gray-50">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-6">
            <select name="status" class="px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-purple-500 focus:ring focus:ring-purple-200 transition">
                <option value="semua">Semua Status</option>
                <option value="menunggu_verifikasi" {{ request('status')=='menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="disetujui" {{ request('status')=='disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status')=='ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <select name="bidang_id" class="px-5 py-4 border-2 border-gray-300 rounded-xl focus:border-purple-500">
                <option value="">Semua Bidang</option>
                @foreach(\App\Models\Bidang::orderBy('nama_bidang')->get() as $b)
                    <option value="{{ $b->id }}" {{ request('bidang_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_bidang }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="bulan" min="1" max="12" placeholder="Bulan" value="{{ request('bulan') }}"
                   class="px-5 py-4 border-2 border-gray-300 rounded-xl text-center">

            <input type="number" name="tahun" min="2020" placeholder="Tahun" value="{{ request('tahun') }}"
                   class="px-5 py-4 border-2 border-gray-300 rounded-xl text-center">

            <div class="flex gap-4">
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-4 rounded-xl font-bold shadow-lg transition">
                    Filter
                </button>
                <a href="{{ route('riwayat.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-4 rounded-xl font-bold transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat -->
    <div class="p-8">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No. Pengajuan</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Pengaju</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Bidang</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Jenis Belanja</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Biaya</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($pengajuans as $p)
                    <tr class="hover:bg-gray-50 transition {{ $p->status === 'disetujui' ? 'bg-green-50' : ($p->status === 'ditolak' ? 'bg-red-50' : '') }}">
                        <td class="px-6 py-4 font-bold text-blue-700">{{ $p->nomor_pengajuan }}</td>
                        <td class="px-6 py-4">{{ $p->user->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                {{ $p->bidang->nama_bidang }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ Str::limit($p->jenis_belanja, 40) }}</td>
                        <td class="px-6 py-4 font-semibold text-green-700">
                            Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-4 py-2 inline-flex text-xs leading-5 font-bold rounded-full
                                {{ $p->status === 'disetujui' ? 'bg-green-100 text-green-800' : 
                                   ($p->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucwords(str_replace('_', ' ', $p->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $p->submitted_at ? \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm font-medium">
                            <!-- Tombol Detail (semua role bisa) -->
                            <a href="{{ route('riwayat.show', $p) }}" 
                               class="text-indigo-600 hover:text-indigo-900 mr-4 font-bold">
                                Detail
                            </a>

                            <!-- Tombol Hapus (HANYA ADMIN) -->
                            @if(auth()->user()->role === 'admin')
                                <form action="{{ route('riwayat.destroy', $p) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('⚠️ PERINGATAN!\n\nAnda akan menghapus PERMANEN pengajuan:\n#{{ $p->nomor_pengajuan }}\n\n• Lampiran akan dihapus\n• Semua approval hilang\n• Tidak bisa dikembalikan!\n\nYakin ingin melanjutkan?')"
                                            class="text-red-600 hover:text-red-800 font-bold transition">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-20">
                            <i class="fas fa-inbox text-9xl text-gray-200 mb-6"></i>
                            <p class="text-2xl text-gray-500 font-medium">Tidak ada riwayat pengajuan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-10 flex justify-center">
            {{ $pengajuans->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection