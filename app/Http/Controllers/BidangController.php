<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::all();
        return view('admin.bidangs.index', compact('bidangs'));
    }

    public function create()
    {
        return view('admin.bidangs.create');
    }

    public function store(Request $request)
    {
        $request->validate(['nama_bidang' => 'required|unique:bidangs,nama_bidang']);
        Bidang::create($request->only('nama_bidang'));
        return redirect()->route('admin.bidangs.index')->with('success', 'Bidang baru berhasil dibuat!');
    }

    public function destroy(Bidang $bidang)
    {
        if ($bidang->users()->count() || $bidang->pengajuans()->count()) {
            return back()->withErrors('Bidang tidak bisa dihapus karena sudah digunakan.');
        }
        $bidang->delete();
        return back()->with('success', 'Bidang berhasil dihapus.');
    }
}