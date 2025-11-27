<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = Pengajuan::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        return view('pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_belanja' => 'required|string|max:255',
            'rincian_barang' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'estimasi_biaya' => 'required|integer|min:1',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $last = Pengajuan::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count() + 1;

        $nomor = "KOMINFO/BL/" . now()->format('Y/m/') . str_pad($last, 3, '0', STR_PAD_LEFT);

        $data = $request->all();
        $data['user_id'] = auth()->id();
        $data['bidang_id'] = auth()->user()->bidang_id;
        $data['nomor_pengajuan'] = $nomor;
        $data['status'] = 'menunggu_verifikasi';
        $data['current_step'] = 1;
        $data['submitted_at'] = now();

        if ($request->hasFile('lampiran')) {
            $data['lampiran'] = $request->file('lampiran')->store('lampiran', 'public');
        }

        Pengajuan::create($data);

        return redirect()->route('pengajuan.index')->with('success', 'Pengajuan berhasil diajukan!');
    }

    public function show(Pengajuan $pengajuan)
    {
        if ($pengajuan->user_id !== auth()->id()) {
            abort(403);
        }
        return view('pengajuan.show', compact('pengajuan'));
    }

    public function getSubmittedAtAttribute($value)
{
    return $value ? \Carbon\Carbon::parse($value) : null;
}
}