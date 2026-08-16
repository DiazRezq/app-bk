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
       Schema::create('questions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('instrument_id')->constrained()->cascadeOnDelete();
        $table->text('pertanyaan');
        $table->enum('tipe_jawaban', ['text', 'pilihan_ganda', 'skala'])->default('text');
        $table->json('opsi_jawaban')->nullable();
        $table->integer('urutan')->default(0);
        $table->timestamps();
       });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
