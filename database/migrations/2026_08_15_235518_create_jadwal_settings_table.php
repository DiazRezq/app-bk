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
    Schema::create('jadwal_settings', function (Blueprint $table) {
    $table->id();
    $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
    $table->time('jam_buka')->default('07:00:00');
    $table->time('jam_tutup')->default('14:30:00');
    $table->integer('durasi_slot_menit')->default(30);
    $table->json('hari_aktif')->default('["Senin","Selasa","Rabu","Kamis","Jumat"]');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_settings');
    }
};
