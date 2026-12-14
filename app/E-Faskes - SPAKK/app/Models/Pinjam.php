<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pinjam extends Model
{
    protected $table = 'pinjam';

    protected $fillable = ['no_pinjam', 'user_id', 'petugas_pinjam_id', 'tgl_pinjam'];

    protected function casts(): array
    {
        return ['tgl_pinjam' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_pinjam_id');
    }

    public function detail(): HasMany
    {
        return $this->hasMany(PinjamDetail::class, 'pinjam_id');
    }
}