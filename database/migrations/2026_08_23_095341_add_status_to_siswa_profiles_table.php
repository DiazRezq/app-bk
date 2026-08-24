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
    Schema::table('siswa_profiles', function (Blueprint $table) {
        $table->enum('status', ['aktif', 'lulus'])->default('aktif')->after('foto');
        $table->string('tahun_lulus')->nullable()->after('status');
        $table->string('tahun_ajaran')->nullable()->after('tahun_lulus'); // misal: 2025/2026
    });
}

public function down(): void
{
    Schema::table('siswa_profiles', function (Blueprint $table) {
        $table->dropColumn(['status', 'tahun_lulus', 'tahun_ajaran']);
    });
}
};
