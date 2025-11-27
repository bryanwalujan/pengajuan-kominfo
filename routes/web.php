<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BidangController;   
use App\Http\Controllers\ProfileController;   

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // HANYA USER_BIDANG
    Route::middleware('role:user_bidang')->group(function () {
        Route::get('/pengajuan-saya', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan-saya/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan-saya', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan-saya/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    });

    // HANYA ADMIN YANG BISA KELOLA USER & BIDANG
    Route::middleware('role:admin')->group(function () {
        Route::resource('admin/users', AdminUserController::class)
             ->names([
                 'index' => 'admin.users.index',
                 'create' => 'admin.users.create',
                 'store' => 'admin.users.store',
             ]);

        Route::resource('admin/bidangs', BidangController::class)
             ->except(['show'])
             ->names([
                 'index' => 'admin.bidangs.index',
                 'create' => 'admin.bidangs.create',
                 'store' => 'admin.bidangs.store',
                 'destroy' => 'admin.bidangs.destroy',
             ]);
    });

    // APPROVAL
    Route::middleware('role:admin,kabid,sekretaris,kepala_dinas')->group(function () {
        Route::get('/approval', [ApprovalController::class, 'index'])->name('approval.index');
        Route::post('/approval/{pengajuan}/approve', [ApprovalController::class, 'approve'])->name('approval.approve');
        Route::post('/approval/{pengajuan}/reject', [ApprovalController::class, 'reject'])->name('approval.reject');
    });

    // RIWAYAT
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
    Route::get('/riwayat/{pengajuan}', [RiwayatController::class, 'show'])->name('riwayat.show');

    // HANYA ADMIN BISA HAPUS RIWAYAT
    Route::middleware('role:admin')->group(function () {
        Route::delete('/riwayat/{pengajuan}', [RiwayatController::class, 'destroy'])
             ->name('riwayat.destroy');
    });

    // GANTI EMAIL & PASSWORD (SEMUA USER)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});