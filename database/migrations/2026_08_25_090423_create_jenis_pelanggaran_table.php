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
    Schema::create('jenis_pelanggaran', function (Blueprint $table) {
        $table->id();
        $table->enum('kategori', ['pelanggaran_ringan', 'pelanggaran_sedang', 'pelanggaran_berat', 'pelanggaran_sangat_berat', 'reward']);
        $table->string('sub_kategori')->nullable(); // misal: Etika dan Sikap, Prestasi Akademik
        $table->text('deskripsi');
        $table->integer('poin'); // negatif untuk pelanggaran, positif untuk reward
        $table->string('konsekuensi')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('jenis_pelanggaran');
}
};
