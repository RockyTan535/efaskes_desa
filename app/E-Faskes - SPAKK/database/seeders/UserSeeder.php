<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [
            ['admin@efaskes.test', 'Admin Puskesmas', 'admin12345', 'Kantor Puskesmas Desa', User::ROLE_ADMIN],
            ['petugas@efaskes.test', 'Siti Petugas', 'petugas12345', 'Posyandu Desa Contoh', User::ROLE_PETUGAS],
            ['warga@efaskes.test', 'Budi Santoso', 'warga12345', 'RT 02 RW 01, Desa Contoh', User::ROLE_WARGA],
        ];

        foreach ($akun as [$email, $nama, $password, $alamat, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name'      => $nama,
                    'password'  => $password, // hashed by the model cast
                    'alamat'    => $alamat,
                    'role_id'   => $role,
                    'is_active' => true,
                ]
            );
        }
    }
}