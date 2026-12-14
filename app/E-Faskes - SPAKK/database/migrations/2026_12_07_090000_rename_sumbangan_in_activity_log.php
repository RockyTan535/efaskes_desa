<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // Old log rows keep their text; only the action key changes, so the filter and the label still work
    public function up(): void
    {
        DB::table('log_aktivitas')->where('aksi', 'sumbangan.lunas')->update(['aksi' => 'denda.lunas']);
    }

    public function down(): void
    {
        DB::table('log_aktivitas')->where('aksi', 'denda.lunas')->update(['aksi' => 'sumbangan.lunas']);
    }
};
