<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $bawaan = [
            // Fictitious clinic data
            'klinik_nama'                => 'Pos Kesehatan Desa Sukamaju',
            'klinik_alamat'              => 'Jl. Mawar No. 12, Desa Sukamaju, Kecamatan Contoh, Kabupaten Fiktif',
            'klinik_telepon'             => '0812-3456-7890',
            'klinik_email'               => 'kesehatan@sukamaju.example',
            'klinik_jam_layanan'         => 'Senin sampai Jumat 08.00-15.00, Sabtu 08.00-12.00',
            'klinik_catatan_pengambilan' => 'Bawa bukti pemesanan ini dan kartu identitas asli saat mengambil alat.',

            // Loan rules
            'batas_pemesanan'   => 3,
            'masa_ambil_jam'    => 24,
            'masa_tenggang_jam' => 24,
            'tarif_default'     => 2000,
            'durasi_default_hari' => 7,
            'perpanjangan_maks_hari' => 7,
            'jatuh_tempo_segera_hari' => 2,
        ];

        // firstOrCreate: re-seeding never overwrites what an Admin has edited
        foreach ($bawaan as $key => $value) {
            Setting::firstOrCreate(['key' => $key], ['value' => (string) $value]);
        }
    }
}