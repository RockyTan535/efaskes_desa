<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Final shape of the loan tables, written as if they had been made like this from the start:
// denda columns (D41, D42), the extension columns (D20) and the report indexes (NFR-06).
// It replaces the original create migration and makes three later ones redundant; see the delivery note.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjam', function (Blueprint $table) {
            $table->id();
            $table->string('no_pinjam', 20)->unique();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('petugas_pinjam_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tgl_pinjam')->index();
            $table->timestamps();
        });

        // One row per unit lent (decision D4)
        Schema::create('pinjam_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pinjam_id')->constrained('pinjam')->cascadeOnDelete();
            $table->foreignId('alat_id')->constrained('alat_kesehatan')->restrictOnDelete();

            $table->string('no_seri', 64)->nullable();
            $table->string('kondisi_pinjam', 16)->default('baik');
            $table->text('catatan_pinjam')->nullable();

            $table->unsignedInteger('durasi_hari');
            $table->dateTime('jatuh_tempo')->index();
            $table->unsignedInteger('tarif_harian')->default(0);   // rate copied at lending

            $table->string('status', 10)->default('Pinjam')->index(); // Pinjam | Kembali
            $table->dateTime('tgl_kembali')->nullable()->index();
            $table->foreignId('petugas_kembali_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kondisi_kembali', 16)->nullable();
            $table->text('catatan_kembali')->nullable();

            // Denda (fine) for a late return
            $table->unsignedInteger('hari_terlambat')->default(0);
            $table->unsignedInteger('denda')->default(0);
            $table->string('status_denda', 12)->default('tidak_ada')->index(); // tidak_ada | belum_bayar | lunas
            $table->foreignId('diterima_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tgl_diterima')->nullable();

            // One optional extension per unit (D20)
            $table->unsignedInteger('perpanjangan_hari')->default(0);
            $table->text('perpanjangan_alasan')->nullable();
            $table->string('perpanjangan_status', 10)->nullable()->index(); // diajukan | disetujui | ditolak
            $table->foreignId('perpanjangan_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('perpanjangan_tgl_putusan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjam_detail');
        Schema::dropIfExists('pinjam');
    }
};
