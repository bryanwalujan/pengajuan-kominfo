<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('nip')->nullable();
            $table->unsignedBigInteger('bidang_id')->nullable();
            $table->enum('role', ['user_bidang','admin','kabid','sekretaris','kepala_dinas']);
            $table->rememberToken();
            $table->timestamps();

            $table->foreign('bidang_id')->references('id')->on('bidangs')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};