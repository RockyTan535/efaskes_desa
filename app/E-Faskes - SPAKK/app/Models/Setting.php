<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    // Per-request cache so repeated reads cost one query each
    private static array $cache = [];

    public static function ambil(string $key, mixed $default = null): mixed
    {
        if (! array_key_exists($key, self::$cache)) {
            self::$cache[$key] = static::query()->whereKey($key)->value('value');
        }

        return self::$cache[$key] ?? $default;
    }

    public static function angka(string $key, int $default = 0): int
    {
        return (int) self::ambil($key, $default);
    }

    public static function simpan(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        self::$cache[$key] = (string) $value;
    }

    public static function klinik(): array
    {
        return [
            'nama'    => self::ambil('klinik_nama', 'E-Faskes Desa'),
            'alamat'  => self::ambil('klinik_alamat', ''),
            'telepon' => self::ambil('klinik_telepon', ''),
            'email'   => self::ambil('klinik_email', ''),
            'jam'     => self::ambil('klinik_jam_layanan', ''),
            'catatan' => self::ambil('klinik_catatan_pengambilan', ''),
        ];
    }
}