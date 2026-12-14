<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlatKesehatan extends Model
{
    protected $table = 'alat_kesehatan';

    protected $fillable = [
        'kategori_id', 'nama_alat', 'deskripsi', 'foto',
        'stok', 'dibooking', 'dipinjam', 'ditahan', 'tarif_denda_harian',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Units that are not available: booked + borrowed + held back
    public function getTerpakaiAttribute(): int
    {
        return $this->dibooking + $this->dipinjam + $this->ditahan;
    }

    // Total owned = available + booked + borrowed + held back (BR-02)
    public function getJumlahTotalAttribute(): int
    {
        return $this->stok + $this->terpakai;
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/'.$this->foto);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#dee2e6"/></svg>';

        return 'data:image/svg+xml;utf8,'.rawurlencode($svg);
    }
}