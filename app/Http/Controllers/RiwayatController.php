<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Pengajuan::with(['user', 'bidang', 'approvals.user'])
            ->orderByDesc('submitted_at');

        // Filter umum
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }
        if ($request->filled('bidang_id') && $request->bidang_id != '') {
            $query->where('bidang_id', $request->bidang_id);
        }
        if ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereYear('submitted_at', $request->tahun)
                  ->whereMonth('submitted_at', $request->bulan);
        }

        // === HAK AKSES RIWAYAT ===
        if ($user->role === 'user_bidang') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhereIn('status', ['disetujui', 'ditolak']);
            });
        }

        if ($user->role === 'kabid') {
            $query->where(function ($q) use ($user) {
                $q->where('bidang_id', $user->bidang_id)
                  ->orWhereIn('status', ['disetujui', 'ditolak']);
            });
        }

        // Admin, sekretaris, kepala_dinas → bisa lihat semua (tanpa filter)
        // Tidak perlu tambahan kondisi

        $pengajuans = $query->paginate(15)->withQueryString();

        $bidangs = \App\Models\Bidang::orderBy('nama_bidang')->get();
        $statusOptions = [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'disetujui'           => 'Disetujui',
            'ditolak'             => 'Ditolak',
            'revisi'              => 'Revisi',
        ];

        return view('riwayat.index', compact('pengajuans', 'bidangs', 'statusOptions'));
    }

    public function show(Pengajuan $pengajuan)
    {
        $user = auth()->user();

        // Hanya izinkan jika:
        // 1. Pengaju sendiri
        // 2. Atau pengajuan sudah final (disetujui/ditolak)
        // 3. Atau user admin / sekretaris / kepala_dinas / kabid dari bidang yang sama
        $isOwner = $pengajuan->user_id === $user->id;
        $isFinal = in_array($pengajuan->status, ['disetujui', 'ditolak']);
        $isAdminLevel = in_array($user->role, ['admin', 'sekretaris', 'kepala_dinas']);
        $isKabidCorrect = $user->role === 'kabid' && $pengajuan->bidang_id === $user->bidang_id;

        if (!$isOwner && !$isFinal && !$isAdminLevel && !$isKabidCorrect) {
            abort(403, 'Anda tidak diizinkan melihat detail pengajuan ini.');
        }

        $pengajuan->load('user', 'bidang', 'approvals.user');

        // Gunakan view yang sama dengan pengajuan.show agar tampilan konsisten
        return view('pengajuan.show', compact('pengajuan'));
    }

    public function destroy(Pengajuan $pengajuan)
{
    // Hapus lampiran jika ada
    if ($pengajuan->lampiran && \Storage::disk('public')->exists($pengajuan->lampiran)) {
        \Storage::disk('public')->delete($pengajuan->lampiran);
    }

    $pengajuan->approvals()->delete();
    $pengajuan->delete();

    return back()->with('success', 'Riwayat pengajuan berhasil dihapus permanen!');
}
}