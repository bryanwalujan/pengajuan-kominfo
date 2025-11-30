<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bidang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user_bidang')->with('bidang')->latest()->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $bidangs = Bidang::all();
        return view('admin.users.create', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'nip' => 'nullable|string',
            'bidang_id' => 'required|exists:bidangs,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nip' => $request->nip,
            'bidang_id' => $request->bidang_id,
            'role' => 'user_bidang',
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User bidang berhasil ditambahkan!');
    }
}