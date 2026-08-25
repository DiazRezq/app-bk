<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('poin_siswa', function (Blueprint $table) {
        $table->id();
        $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('jenis_pelanggaran_id')->constrained('jenis_pelanggaran')->cascadeOnDelete();
        $table->integer('poin'); // nilai aktual yang diberikan (bisa berbeda dari master)
        $table->text('keterangan')->nullable();
        $table->date('tanggal');
        $table->string('semester'); // misal: 2026/2027-1
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('poin_siswa');
}
};
