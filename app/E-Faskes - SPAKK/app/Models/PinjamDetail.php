<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PinjamDetail extends Model
{
    protected $table = 'pinjam_detail';

    public const KONDISI_PINJAM = [
        'baik'  => 'Baik',
        'cukup' => 'Cukup (ada kekurangan ringan)',
    ];

    public const KONDISI_KEMBALI = [
        'baik'   => 'Baik',
        'bersih' => 'Perlu dibersihkan',
        'rusak'  => 'Rusak',
    ];

    protected $fillable = [
        'pinjam_id', 'alat_id', 'no_seri', 'kondisi_pinjam', 'catatan_pinjam',
        'durasi_hari', 'jatuh_tempo', 'tarif_harian',
        'status', 'tgl_kembali', 'petugas_kembali_id', 'kondisi_kembali', 'catatan_kembali',
        'hari_terlambat', 'denda', 'status_denda', 'diterima_oleh_id', 'tgl_diterima',
        'perpanjangan_hari', 'perpanjangan_alasan', 'perpanjangan_status',
        'perpanjangan_oleh_id', 'perpanjangan_tgl_putusan',
    ];

    protected function casts(): array
    {
        return [
            'jatuh_tempo'              => 'datetime',
            'tgl_kembali'              => 'datetime',
            'tgl_diterima'             => 'datetime',
            'perpanjangan_tgl_putusan' => 'datetime',
        ];
    }

    public function pinjam(): BelongsTo
    {
        return $this->belongsTo(Pinjam::class, 'pinjam_id');
    }

    public function alat(): BelongsTo
    {
        return $this->belongsTo(AlatKesehatan::class, 'alat_id');
    }

    // Staff member who received the denda (fine)
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diterima_oleh_id');
    }

    // For a unit still borrowed: tepat | tenggang | terlambat
    public function keadaan(): string
    {
        $sekarang = now();

        if ($sekarang->lte($this->jatuh_tempo)) {
            return 'tepat';
        }

        $akhirTenggang = $this->jatuh_tempo->copy()->addHours(Setting::angka('masa_tenggang_jam', 24));

        return $sekarang->lte($akhirTenggang) ? 'tenggang' : 'terlambat';
    }

    // One extension per unit; a rejected request may be repeated (decision D21)
    public function bolehDiperpanjang(): bool
    {
        return $this->status === 'Pinjam'
            && ! in_array($this->perpanjangan_status, ['diajukan', 'disetujui'], true)
            && $this->keadaan() !== 'terlambat';
    }

    // Still borrowed and due within the reminder window (setting, in days)
    public function scopeSegeraJatuhTempo($query)
    {
        return $query->where('status', 'Pinjam')
            ->where('jatuh_tempo', '>', now())
            ->where('jatuh_tempo', '<=', now()->addDays(Setting::angka('jatuh_tempo_segera_hari', 2)));
    }

    // Still borrowed and already past the due time (includes the grace period)
    public function scopeLewatJatuhTempo($query)
    {
        return $query->where('status', 'Pinjam')->where('jatuh_tempo', '<=', now());
    }

    // "2 hari 3 jam lagi" before the due time, "Terlambat 1 hari 4 jam" after it
    public function sisaWaktu(): string
    {
        $menit = (int) floor(abs(now()->diffInMinutes($this->jatuh_tempo, false)));
        $hari = intdiv($menit, 1440);
        $jam = intdiv($menit % 1440, 60);

        $teks = match (true) {
            $hari > 0 && $jam > 0 => "{$hari} hari {$jam} jam",
            $hari > 0             => "{$hari} hari",
            $jam > 0              => "{$jam} jam",
            default               => 'kurang dari 1 jam',
        };

        return $this->jatuh_tempo->isFuture() ? "{$teks} lagi" : "Terlambat {$teks}";
    }
}
