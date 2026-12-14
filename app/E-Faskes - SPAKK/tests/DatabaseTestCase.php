<?php

namespace Tests;

use App\Models\AlatKesehatan;
use App\Models\Kategori;
use App\Models\Pinjam;
use App\Models\PinjamDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Base class for every test that uses the database.
 *
 * RefreshDatabase wipes and rebuilds the database it runs on, so this class refuses to run
 * unless that database is SQLite in memory (see phpunit.xml). The Laragon MySQL data is safe.
 * It also holds the small helpers that create users, equipment and loan units.
 */
abstract class DatabaseTestCase extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $koneksi = config('database.default');

        if ($koneksi !== 'sqlite' || config("database.connections.{$koneksi}.database") !== ':memory:') {
            throw new RuntimeException(
                'Tes ini hanya boleh berjalan di SQLite :memory: (cek phpunit.xml), supaya database Laragon tidak terhapus.'
            );
        }
    }

    protected function user(int $role, array $o = []): User
    {
        return User::forceCreate(array_merge([
            'name'      => 'Pengguna '.Str::random(4),
            'email'     => Str::random(8).'@contoh.test',
            'password'  => bcrypt('rahasia123'),
            'role_id'   => $role,
            'is_active' => true,
        ], $o));
    }

    protected function alat(int $stok = 5, array $o = []): AlatKesehatan
    {
        $kategori = Kategori::firstOrCreate(['nama_kategori' => 'Umum']);

        return AlatKesehatan::forceCreate(array_merge([
            'kategori_id'            => $kategori->id,
            'nama_alat'              => 'Alat '.Str::random(5),
            'stok'                   => $stok,
            'dibooking'              => 0,
            'dipinjam'               => 0,
            'tarif_denda_harian' => 2000,
        ], $o));
    }

    protected function unit(User $warga, AlatKesehatan $alat, array $o = []): PinjamDetail
    {
        $pinjam = Pinjam::forceCreate([
            'no_pinjam'  => 'P'.Str::upper(Str::random(8)),
            'user_id'    => $warga->id,
            'tgl_pinjam' => now()->subDays(3),
        ]);

        return PinjamDetail::forceCreate(array_merge([
            'pinjam_id'    => $pinjam->id,
            'alat_id'      => $alat->id,
            'durasi_hari'  => 7,
            'jatuh_tempo'  => now()->addDays(4),
            'tarif_harian' => 2000,
            'status'       => 'Pinjam',
        ], $o));
    }
}
