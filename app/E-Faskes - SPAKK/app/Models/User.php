<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLE_ADMIN   = 1;
    public const ROLE_WARGA   = 2;
    public const ROLE_PETUGAS = 3;

    protected $fillable = [
        'name', 'email', 'password', 'alamat', 'telepon', 'rt', 'rw', 'foto', 'role_id', 'is_active',
        'terverifikasi_pada', 'diverifikasi_oleh',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'           => 'hashed',
            'is_active'          => 'boolean',
            'terverifikasi_pada' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role_id === self::ROLE_ADMIN;
    }

    public function isPetugas(): bool
    {
        return $this->role_id === self::ROLE_PETUGAS;
    }

    public function isWarga(): bool
    {
        return $this->role_id === self::ROLE_WARGA;
    }

    // Prefix for routes and layouts: admin | petugas | warga
    public function panel(): string
    {
        return match ($this->role_id) {
            self::ROLE_ADMIN   => 'admin',
            self::ROLE_PETUGAS => 'petugas',
            default            => 'warga',
        };
    }

    public function homeRoute(): string
    {
        return $this->isWarga() ? 'warga.home' : $this->panel().'.dashboard';
    }

    public function getPeranAttribute(): string
    {
        return match ($this->role_id) {
            self::ROLE_ADMIN   => 'Admin',
            self::ROLE_PETUGAS => 'Petugas',
            default            => 'Warga',
        };
    }

    public function isTerverifikasi(): bool
    {
        return $this->terverifikasi_pada !== null;
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/'.$this->foto);
        }

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#ced4da"/><circle cx="50" cy="38" r="18" fill="#fff"/><path d="M15 100c0-22 16-36 35-36s35 14 35 36z" fill="#fff"/></svg>';

        return 'data:image/svg+xml;utf8,'.rawurlencode($svg);
    }
    public function keranjang(): HasMany
        {
            return $this->hasMany(Temp::class);
        }

        public function bookings(): HasMany
        {
            return $this->hasMany(Booking::class);
        }

        // Equipment types waiting for pickup: cart lines plus lines in active pemesanan
        public function jenisTertahan(): int
        {
            return $this->keranjang()->count()
                + BookingDetail::whereHas('booking', fn ($q) => $q->where('user_id', $this->id))->count();
        }

        public function pinjam(): HasMany
        {
            return $this->hasMany(Pinjam::class);
        }

        // Units this warga currently has on loan
        public function jumlahDipinjam(): int
        {
            return PinjamDetail::where('status', 'Pinjam')
                ->whereHas('pinjam', fn ($q) => $q->where('user_id', $this->id))
                ->count();
        }

        // True when the item is already part of one of this warga's active pemesanan
        public function punyaPemesananAktifUntuk(int $alatId): bool
        {
            return BookingDetail::where('alat_id', $alatId)
                ->whereHas('booking', fn ($q) => $q->where('user_id', $this->id))
                ->exists();
        }

        
}