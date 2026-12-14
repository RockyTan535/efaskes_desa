<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $table = 'booking';

    protected $fillable = ['no_booking', 'user_id', 'tgl_booking', 'batas_ambil'];

    protected function casts(): array
    {
        return [
            'tgl_booking' => 'datetime',
            'batas_ambil' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'booking_id');
    }

    public function lewatBatas(): bool
    {
        return $this->batas_ambil->isPast();
    }
}