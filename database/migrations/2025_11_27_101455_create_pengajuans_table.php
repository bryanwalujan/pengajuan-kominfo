<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bidang_id')->constrained('bidangs');
            $table->string('jenis_belanja');
            $table->text('rincian_barang');
            $table->integer('jumlah');
            $table->bigInteger('estimasi_biaya');
            $table->string('lampiran')->nullable();
            $table->text('keterangan')->nullable();
            
            $table->enum('status', ['draft','menunggu_verifikasi','disetujui','ditolak','revisi'])
                  ->default('draft');
            $table->text('alasan_penolakan')->nullable();
            $table->tinyInteger('current_step')->default(1); // 1=admin,2=kabid,3=sekretaris,4=kepala_dinas
            $table->timestamp('submitted_at')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};