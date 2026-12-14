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
    Schema::create('booking', function (Blueprint $table) {
        $table->id();
        $table->string('no_booking', 20)->unique();
        $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
        $table->dateTime('tgl_booking');
        $table->dateTime('batas_ambil')->index();
        $table->timestamps();
    });

    Schema::create('booking_detail', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained('booking')->cascadeOnDelete();
        $table->foreignId('alat_id')->constrained('alat_kesehatan')->restrictOnDelete();
        $table->unsignedInteger('jumlah');
        $table->timestamps();

        $table->unique(['booking_id', 'alat_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('booking_detail');
    Schema::dropIfExists('booking');
}
};
