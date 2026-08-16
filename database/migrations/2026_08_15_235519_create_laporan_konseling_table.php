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
       Schema::create('laporan_konseling', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->nullable()->constrained('bookings')->nullOnDelete();
        $table->foreignId('siswa_id')->constrained('users')->cascadeOnDelete();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->date('tanggal');
        $table->text('hasil_konseling');
        $table->text('rekomendasi')->nullable();
        $table->enum('status_perkembangan', ['baik', 'cukup', 'perlu_perhatian'])->default('cukup');
        $table->timestamps();
      });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_konseling');
    }
};
