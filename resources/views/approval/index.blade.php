@extends('layouts.app')
@section('title', 'Menunggu Approval')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-amber-500 to-orange-600 text-white p-8">
            <h1 class="text-3xl font-bold flex items-center gap-4">
                <i class="fas fa-clipboard-check text-4xl"></i>
                Menunggu Persetujuan Anda ({{ $pengajuans->count() }})
            </h1>
            <p class="mt-2 text-xl">Anda sebagai: <strong>{{ ucwords(str_replace('_', ' ', auth()->user()->role)) }}</strong></p>
        </div>

        <div class="p-8 space-y-8">
            @forelse($pengajuans as $p)
            <div class="border-2 border-gray-200 rounded-2xl p-8 hover:shadow-xl transition">
                <div class="flex flex-col lg:flex-row justify-between gap-8">
                    <div class="flex-1">
                        <div class="flex items-center gap-6 mb-4">
                            <span class="text-2xl font-bold text-blue-700">#{{ $p->nomor_pengajuan }}</span>
                            <span class="bg-blue-100 text-blue-800 px-4 py-2 rounded-full font-medium">{{ $p->bidang->nama_bidang }}</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">{{ $p->jenis_belanja }}</h3>
                        <p class="text-gray-700 mb-6 leading-relaxed">{{ $p->rincian_barang }}</p>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-lg">
                            <div><span class="font-medium text-gray-600">Pengaju:</span><br><strong>{{ $p->user->name }}</strong></div>
                            <div><span class="font-medium text-gray-600">Jumlah:</span><br><strong>{{ $p->jumlah }} unit</strong></div>
                            <div><span class="font-medium text-green-600">Estimasi:</span><br><strong>Rp {{ number_format($p->estimasi_biaya, 0, ',', '.') }}</strong></div>
                            <div><span class="font-medium text-gray-600">Diajukan:</span><br><strong>{{ \Carbon\Carbon::parse($p->submitted_at)->format('d/m/Y H:i') }}</strong></div>
                        </div>

                        @if($p->lampiran)
                        <div class="mt-6">
                            <a href="{{ asset('storage/'.$p->lampiran) }}" target="_blank" class="text-blue-600 hover:underline font-medium">
                                <i class="fas fa-paperclip"></i> Lihat Lampiran
                            </a>
                        </div>
                        @endif
                    </div>

                    <div class="flex flex-col gap-6 lg:w-96">
                        <form action="{{ route('approval.approve', $p) }}" method="POST">
                            @csrf
                            <textarea name="catatan" rows="3" placeholder="Catatan persetujuan (opsional)" class="w-full px-5 py-4 border-2 rounded-xl mb-3"></textarea>
                            <button type="submit" class="w-full bg-green-600 text-white py-5 rounded-xl hover:bg-green-700 font-bold text-xl shadow-lg transition">
                                <i class="fas fa-check mr-3"></i> SETUJUI
                            </button>
                        </form>

                        <form action="{{ route('approval.reject', $p) }}" method="POST">
                            @csrf
                            <textarea name="alasan" rows="3" placeholder="Alasan penolakan..." required class="w-full px-5 py-4 border-2 border-red-300 rounded-xl mb-3"></textarea>
                            <button type="submit" class="w-full bg-red-600 text-white py-5 rounded-xl hover:bg-red-700 font-bold text-xl shadow-lg transition">
                                <i class="fas fa-times mr-3"></i> TOLAK
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="text-center py-20">
                <i class="fas fa-check-double text-9xl text-gray-300 mb-8"></i>
                <p class="text-3xl text-gray-600">Tidak ada pengajuan yang menunggu persetujuan Anda</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection