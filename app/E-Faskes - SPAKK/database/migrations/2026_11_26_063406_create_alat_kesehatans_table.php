<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Final shape of the equipment table, written as if it had been made like this from the start:
// the held-back units column (ditahan) and the denda rate (D41, D42).
// It replaces the original create migration and makes two later ones redundant; see the delivery note.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->string('nama_alat', 128)->unique();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('stok')->default(0);       // available
            $table->unsignedInteger('dibooking')->default(0);
            $table->unsignedInteger('dipinjam')->default(0);
            $table->unsignedInteger('ditahan')->default(0);    // held back by a return or a complaint
            $table->unsignedInteger('tarif_denda_harian')->default(0); // Rupiah per day
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_kesehatan');
    }
};
