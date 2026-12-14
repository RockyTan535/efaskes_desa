<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Alat Bantu Jalan', 'Alat Pernapasan', 'Perawatan Medis'] as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }
    }
}