<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Masukan extends Model
{
    protected $table = 'masukan';

    public const JENIS = [
        'ulasan'  => 'Ulasan',
        'keluhan' => 'Keluhan',
    ];

    public const SENTIMEN = [
        'positif' => 'Positif',
        'negatif' => 'Negatif',
    ];

    public const KATEGORI = [
        'rusak'      => 'Alat rusak atau tidak berfungsi',
        'kebersihan' => 'Kebersihan',
        'layanan'    => 'Layanan petugas',
        'pemesanan'  => 'Proses pemesanan',
        'lainnya'    => 'Lainnya',
    ];

    // The only category that lets staff hold units back (decision D27)
    public const KATEGORI_RUSAK = 'rusak';

    public const STATUS = ['Baru', 'Ditinjau', 'Selesai'];

    protected $fillable = [
        'user_id', 'alat_id', 'pinjam_detail_id', 'jenis', 'sentimen', 'kategori', 'pesan',
        'status', 'catatan_internal', 'ditangani_oleh_id', 'ditangani_pada', 'jumlah_ditahan',
    ];

    protected function casts(): array
    {
        return ['ditangani_pada' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatKesehatan::class, 'alat_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(PinjamDetail::class, 'pinjam_detail_id');
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh_id');
    }

    // Staff may hold units only for a damaged-equipment complaint, and only once per complaint
    public function bolehDitahan(): bool
    {
        return $this->jenis === 'keluhan'
            && $this->kategori === self::KATEGORI_RUSAK
            && (int) $this->jumlah_ditahan === 0;
    }

    public function getKategoriLabelAttribute(): ?string
    {
        return $this->kategori ? (self::KATEGORI[$this->kategori] ?? $this->kategori) : null;
    }

    public function lencanaStatus(): string
    {
        $kelas = match ($this->status) {
            'Baru'     => 'danger',
            'Ditinjau' => 'warning',
            default    => 'success',
        };

        return '<span class="badge badge-'.$kelas.'">'.e($this->status).'</span>';
    }

    public function lencanaJenis(): string
    {
        return $this->jenis === 'keluhan'
            ? '<span class="badge badge-danger">Keluhan</span>'
            : '<span class="badge badge-info">Ulasan</span>';
    }

    // Sentiment for a review, category for a complaint
    public function rincianHtml(): string
    {
        if ($this->jenis === 'ulasan') {
            return $this->sentimen === 'positif'
                ? '<span class="text-success"><i class="fas fa-thumbs-up"></i> Positif</span>'
                : '<span class="text-danger"><i class="fas fa-thumbs-down"></i> Negatif</span>';
        }

        return e($this->kategori_label ?? '-');
    }
}
