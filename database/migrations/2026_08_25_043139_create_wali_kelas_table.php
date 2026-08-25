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
    Schema::create('wali_kelas', function (Blueprint $table) {
        $table->id();
        $table->string('kelas')->unique();
        $table->string('nama_wali');
        $table->string('tahun_ajaran');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('wali_kelas');
}
};
