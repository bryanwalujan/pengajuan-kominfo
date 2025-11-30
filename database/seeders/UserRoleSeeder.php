<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Bidang;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan bidang sudah ada
        $sekretariat = Bidang::where('nama_bidang', 'Sekretariat')->first();
        $multimedia  = Bidang::where('nama_bidang', 'Multimedia')->first();
        $persandian  = Bidang::where('nama_bidang', 'Persandian')->first();
        $egov        = Bidang::where('nama_bidang', 'e-Gov')->first();

        // 1. Admin (bisa lihat semua)
        User::updateOrCreate(['email' => 'admin@kominfo.tomohon'], [
            'name'       => 'Admin Kominfo',
            'password'   => Hash::make('admin123'),
            'role'       => 'admin',
            'nip'        => '198001012009011001',
        ]);

        // 2. Kepala Bidang masing-masing
        User::updateOrCreate(['email' => 'kabid.sekretariat@kominfo.tomohon'], [
            'name'       => 'Kabid Sekretariat',
            'password'   => Hash::make('kabid123'),
            'role'       => 'kabid',
            'bidang_id'  => $sekretariat->id,
            'nip'        => '198203152010012002',
        ]);

        User::updateOrCreate(['email' => 'kabid.multimedia@kominfo.tomohon'], [
            'name'       => 'Kabid Multimedia',
            'password'   => Hash::make('kabid123'),
            'role'       => 'kabid',
            'bidang_id'  => $multimedia->id,
        ]);

        // Tambahkan kabid lain jika perlu...

        // 3. Sekretaris Dinas
        User::updateOrCreate(['email' => 'sekretaris@kominfo.tomohon'], [
            'name'     => 'Sekretaris Dinas',
            'password' => Hash::make('sekre123'),
            'role'     => 'sekretaris',
            'nip'      => '197903202005011003',
        ]);

        // 4. Kepala Dinas (final approver)
        User::updateOrCreate(['email' => 'kepala@kominfo.tomohon'], [
            'name'     => 'Kepala Dinas Kominfo',
            'password' => Hash::make('kepala123'),
            'role'     => 'kepala_dinas',
            'nip'      => '197501012003121001',
        ]);

        // 5. Contoh User Bidang biasa
        User::updateOrCreate(['email' => 'user.sekretariat@kominfo.tomohon'], [
            'name'      => 'Staf Sekretariat',
            'password'  => Hash::make('user123'),
            'role'      => 'user_bidang',
            'bidang_id' => $sekretariat->id,
        ]);
    }
}