<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    // The log only gets rows; there is no updated_at
    public const UPDATED_AT = null;

    // Filter groups: the part of the action before the dot
    public const GRUP = [
        'pemesanan'   => 'Pemesanan',
        'pinjam'      => 'Peminjaman',
        'perpanjangan' => 'Perpanjangan',
        'denda'        => 'Denda',
        'stok'        => 'Stok alat',
        'akun'        => 'Akun, peran dan password',
        'pengaturan'  => 'Pengaturan',
    ];

    public const AKSI = [
        'pemesanan.dibuat'        => 'Pemesanan dibuat',
        'pemesanan.batal'         => 'Pemesanan dibatalkan',
        'pemesanan.kedaluwarsa'   => 'Pemesanan kedaluwarsa',
        'pinjam.ambil'            => 'Peminjaman dicatat',
        'pinjam.kembali'          => 'Unit dikembalikan',
        'perpanjangan.ajukan'     => 'Perpanjangan diajukan',
        'perpanjangan.setuju'     => 'Perpanjangan disetujui',
        'perpanjangan.tolak'      => 'Perpanjangan ditolak',
        'denda.lunas'              => 'Denda lunas',
        'stok.alat_baru'          => 'Alat ditambahkan',
        'stok.ubah'               => 'Data alat diubah',
        'stok.hapus'              => 'Alat dihapus',
        'stok.tahan_masukan'      => 'Unit ditahan (keluhan)',
        'stok.lepas'              => 'Unit dilepas ke stok',
        'akun.dibuat'             => 'Akun dibuat',
        'akun.ubah'               => 'Akun diubah',
        'akun.hapus'              => 'Akun dihapus',
        'akun.verifikasi'         => 'Verifikasi warga',
        'akun.status'             => 'Status akun',
        'akun.reset_password'     => 'Password direset',
        'akun.ganti_password'     => 'Password diganti',
        'pengaturan.ubah'         => 'Pengaturan diubah',
    ];

    protected $fillable = [
        'user_id', 'pelaku', 'aksi', 'deskripsi', 'subjek_tipe', 'subjek_id', 'data', 'ip_address',
    ];

    protected function casts(): array
    {
        return ['data' => 'array'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAksiLabelAttribute(): string
    {
        return self::AKSI[$this->aksi] ?? $this->aksi;
    }
}
