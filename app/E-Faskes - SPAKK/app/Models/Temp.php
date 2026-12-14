<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Temp extends Model
{
    protected $table = 'temp';

    protected $fillable = ['user_id', 'alat_id', 'jumlah'];

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatKesehatan::class, 'alat_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}