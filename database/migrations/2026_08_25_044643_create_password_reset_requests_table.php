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
    Schema::create('password_reset_requests', function (Blueprint $table) {
        $table->id();
        $table->foreignId('guru_id')->constrained('users')->cascadeOnDelete();
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        $table->string('password_baru')->nullable(); // disimpan setelah guru set password baru
        $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
        $table->timestamp('approved_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('password_reset_requests');
}
};
