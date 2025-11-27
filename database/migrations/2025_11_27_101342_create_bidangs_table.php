<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bidangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bidang');
            $table->timestamps();
        });

        // Data awal
        DB::table('bidangs')->insert([
            ['nama_bidang' => 'Sekretariat'],
            ['nama_bidang' => 'Multimedia'],
            ['nama_bidang' => 'Persandian'],
            ['nama_bidang' => 'e-Gov'],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bidangs');
    }
};