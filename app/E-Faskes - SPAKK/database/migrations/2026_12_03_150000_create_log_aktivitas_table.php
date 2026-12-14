<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();

            // NULL user_id with pelaku "Sistem" means the scheduler did it. The name is copied
            // so the log still reads well after an account is deleted.
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pelaku', 160);

            $table->string('aksi', 40)->index();       // e.g. pemesanan.kedaluwarsa, stok.lepas
            $table->text('deskripsi');
            $table->string('subjek_tipe', 40)->nullable();
            $table->unsignedBigInteger('subjek_id')->nullable();
            $table->json('data')->nullable();
            $table->string('ip_address', 45)->nullable();

            $table->timestamp('created_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
