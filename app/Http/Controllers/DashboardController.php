<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $waitingCount = 0;

        if (in_array($user->role, ['admin', 'kabid', 'sekretaris', 'kepala_dinas'])) {
            $waitingCount = Pengajuan::where('status', 'menunggu_verifikasi')
                ->when($user->role === 'admin', fn($q) => $q->where('current_step', 1))
                ->when($user->role === 'kabid', fn($q) => $q->where('current_step', 2)->where('bidang_id', $user->bidang_id))
                ->when($user->role === 'sekretaris', fn($q) => $q->where('current_step', 3))
                ->when($user->role === 'kepala_dinas', fn($q) => $q->where('current_step', 4))
                ->count();
        }

        return view('dashboard', compact('waitingCount'));
    }
}