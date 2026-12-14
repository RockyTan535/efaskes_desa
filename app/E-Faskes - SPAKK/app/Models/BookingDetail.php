<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    protected $table = 'booking_detail';

    protected $fillable = ['booking_id', 'alat_id', 'jumlah'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatKesehatan::class, 'alat_id');
    }
}