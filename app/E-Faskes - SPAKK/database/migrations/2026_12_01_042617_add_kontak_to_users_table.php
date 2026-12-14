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
        $table->string('telepon', 20)->nullable()->after('alamat');
        $table->string('rt', 3)->nullable()->after('telepon');
        $table->string('rw', 3)->nullable()->after('rt');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['telepon', 'rt', 'rw']);
    });
}
};
