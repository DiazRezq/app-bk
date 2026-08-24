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
    Schema::create('guru_kelas_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->string('kelas'); // misal: 7A, 7B, 8C
        $table->integer('level'); // 7, 8, 9, 10, 11, 12
        $table->string('tahun_ajaran'); // misal: 2025/2026
        $table->timestamps();

        // Satu guru tidak bisa dapat kelas yang sama di tahun ajaran yang sama
        $table->unique(['kelas', 'tahun_ajaran']);
    });
}

public function down(): void
{
    Schema::dropIfExists('guru_kelas_assignments');
}
};
