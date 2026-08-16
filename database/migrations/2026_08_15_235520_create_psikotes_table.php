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
    Schema::create('psikotes', function (Blueprint $table) {
    $table->id();
    $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
    $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
    $table->string('nama_tes');
    $table->string('biro_psikotes')->nullable();
    $table->date('tanggal_tes');
    $table->string('file_hasil'); // path file PDF
    $table->text('catatan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('psikotes');
    }
};
