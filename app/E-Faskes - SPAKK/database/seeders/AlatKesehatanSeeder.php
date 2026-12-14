<?php

namespace Database\Seeders;

use App\Models\AlatKesehatan;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class AlatKesehatanSeeder extends Seeder
{
    public function run(): void
    {
        // [kategori, nama, deskripsi, jumlah, tarif per hari (Rp)]
        $data = [
            ['Alat Bantu Jalan', 'Kursi Roda', 'Kursi roda lipat standar untuk dewasa.', 5, 2000],
            ['Alat Bantu Jalan', 'Kruk Tongkat', 'Sepasang kruk ketiak dengan tinggi yang dapat diatur.', 8, 1000],
            ['Alat Pernapasan', 'Tabung Oksigen', 'Tabung oksigen portabel beserta regulator.', 4, 5000],
            ['Perawatan Medis', 'Penyangga Leher', 'Penyangga leher (cervical collar) untuk cedera ringan.', 6, 1000],
        ];

        foreach ($data as [$kategori, $nama, $deskripsi, $jumlah, $tarif]) {
            AlatKesehatan::firstOrCreate(
                ['nama_alat' => $nama],
                [
                    'kategori_id'            => Kategori::where('nama_kategori', $kategori)->value('id'),
                    'deskripsi'              => $deskripsi,
                    'stok'                   => $jumlah,
                    'dibooking'              => 0,
                    'dipinjam'               => 0,
                    'tarif_denda_harian' => $tarif,
                ]
            );
        }
    }
}