<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('masukan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('alat_id')->constrained('alat_kesehatan')->restrictOnDelete();

            // Set when the feedback comes from a returned loan unit. NULL for feedback sent
            // from the item page. The unique index lets a unit have at most one feedback
            // (MySQL allows many NULLs in a unique index), so the rule holds in the database.
            $table->foreignId('pinjam_detail_id')->nullable()->unique()
                ->constrained('pinjam_detail')->restrictOnDelete();

            $table->string('jenis', 10);                 // ulasan | keluhan
            $table->string('sentimen', 10)->nullable();  // positif | negatif (ulasan only)
            $table->string('kategori', 16)->nullable();  // rusak | kebersihan | layanan | pemesanan | lainnya (keluhan only)
            $table->text('pesan')->nullable();           // up to 1,000 characters (validated)

            $table->string('status', 10)->default('Baru'); // Baru | Ditinjau | Selesai
            $table->text('catatan_internal')->nullable();
            $table->foreignId('ditangani_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('ditangani_pada')->nullable();

            $table->unsignedInteger('jumlah_ditahan')->default(0); // units held back through this complaint

            $table->timestamps();

            $table->index('status');
            $table->index(['alat_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('masukan');
    }
};
