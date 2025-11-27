<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\PengajuanApproval;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $pengajuans = Pengajuan::where('status', 'menunggu_verifikasi')
            ->when($user->role === 'admin', fn($q) => $q->where('current_step', 1))
            ->when($user->role === 'kabid', fn($q) => $q->where('current_step', 2)->where('bidang_id', $user->bidang_id))
            ->when($user->role === 'sekretaris', fn($q) => $q->where('current_step', 3))
            ->when($user->role === 'kepala_dinas', fn($q) => $q->where('current_step', 4))
            ->with('user', 'bidang')
            ->latest()
            ->get();

        return view('approval.index', compact('pengajuans'));
    }

    public function approve(Request $request, Pengajuan $pengajuan)
    {
        $this->checkStep($pengajuan);

        PengajuanApproval::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'step' => $pengajuan->current_step,
            'status' => 'approved',
            'catatan' => $request->catatan,
            'approved_at' => now(),
        ]);

        if ($pengajuan->current_step >= 4) {
            $pengajuan->update(['status' => 'disetujui']);
        } else {
            $pengajuan->increment('current_step');
        }

        return back()->with('success', 'Pengajuan disetujui!');
    }

    public function reject(Request $request, Pengajuan $pengajuan)
    {
        $request->validate(['alasan' => 'required|string']);
        $this->checkStep($pengajuan);

        PengajuanApproval::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => auth()->id(),
            'step' => $pengajuan->current_step,
            'status' => 'rejected',
            'catatan' => $request->alasan,
            'approved_at' => now(),
        ]);

        $pengajuan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan,
            'current_step' => 1,
        ]);

        return back()->with('success', 'Pengajuan ditolak & dikembalikan ke pengaju.');
    }

    private function checkStep($pengajuan)
    {
        $user = auth()->user();
        $expected = match($user->role) {
            'admin' => 1,
            'kabid' => 2,
            'sekretaris' => 3,
            'kepala_dinas' => 4,
            default => 0
        };

        if ($pengajuan->current_step !== $expected) {
            abort(403);
        }
    }
}