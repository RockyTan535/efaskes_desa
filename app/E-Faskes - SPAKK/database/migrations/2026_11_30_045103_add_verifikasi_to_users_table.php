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
    Schema::table('users', function (Blueprint $table) {
        $table->timestamp('terverifikasi_pada')->nullable()->after('is_active');
        $table->foreignId('diverifikasi_oleh')->nullable()->after('terverifikasi_pada')
            ->constrained('users')->nullOnDelete();
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropConstrainedForeignId('diverifikasi_oleh');
        $table->dropColumn('terverifikasi_pada');
    });
}
};
