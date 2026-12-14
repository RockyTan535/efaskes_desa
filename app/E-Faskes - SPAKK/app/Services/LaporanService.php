<?php

namespace App\Services;

use App\Models\AlatKesehatan;
use App\Models\Pinjam;
use App\Models\PinjamDetail;
use Carbon\Carbon;
use InvalidArgumentException;

/**
 * Builds the three staff reports in one shape, so the screen, the PDF and the Excel file
 * all read the same data:
 *   judul, periode, kolom [label, tipe], baris [[...]], ringkasan [label, nilai, tipe]
 * Column types: teks | angka | rupiah. Rows hold raw values; formatting happens on output.
 */
class LaporanService
{
    public const JENIS = [
        'peminjaman' => 'Laporan Peminjaman',
        'denda'      => 'Laporan Denda',
        'penggunaan' => 'Laporan Penggunaan Alat',
    ];

    public function bangun(string $jenis, Carbon $dari, Carbon $sampai, string $status = 'semua'): array
    {
        $periode = $dari->translatedFormat('d M Y').' sampai '.$sampai->translatedFormat('d M Y');

        $isi = match ($jenis) {
            'peminjaman' => $this->peminjaman($dari, $sampai, $status),
            'denda'      => $this->denda($dari, $sampai),
            'penggunaan' => $this->penggunaan($dari, $sampai),
            default      => throw new InvalidArgumentException('Jenis laporan tidak dikenal.'),
        };

        return ['jenis' => $jenis, 'judul' => self::JENIS[$jenis], 'periode' => $periode] + $isi;
    }

    public static function format(mixed $nilai, string $tipe): string
    {
        return match ($tipe) {
            'rupiah' => 'Rp '.number_format((int) $nilai, 0, ',', '.'),
            'angka'  => number_format((int) $nilai, 0, ',', '.'),
            default  => (string) $nilai,
        };
    }

    // FR-37 and FR-38: every unit lent in the period, by the date of the loan
    private function peminjaman(Carbon $dari, Carbon $sampai, string $status): array
    {
        $unit = PinjamDetail::with(['pinjam.user', 'alat'])
            ->whereIn('pinjam_id', Pinjam::whereBetween('tgl_pinjam', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])->select('id'))
            ->when(in_array($status, ['Pinjam', 'Kembali'], true), fn ($q) => $q->where('status', $status))
            ->orderBy('pinjam_id')
            ->orderBy('id')
            ->get();

        $baris = $unit->map(fn (PinjamDetail $u) => [
            $u->pinjam->no_pinjam,
            $u->pinjam->tgl_pinjam->format('d/m/Y H:i'),
            $u->pinjam->user->name,
            $u->alat->nama_alat,
            $u->no_seri ?: '-',
            $u->jatuh_tempo->format('d/m/Y H:i'),
            $u->status === 'Kembali' ? 'Dikembalikan' : 'Dipinjam',
            $u->tgl_kembali?->format('d/m/Y H:i') ?? '-',
            $u->status === 'Kembali' ? (PinjamDetail::KONDISI_KEMBALI[$u->kondisi_kembali] ?? '-') : '-',
            (int) $u->hari_terlambat,
            (int) $u->denda,
        ])->all();

        return [
            'kolom' => [
                ['label' => 'No. Pinjam', 'tipe' => 'teks'],
                ['label' => 'Tanggal Pinjam', 'tipe' => 'teks'],
                ['label' => 'Warga', 'tipe' => 'teks'],
                ['label' => 'Alat', 'tipe' => 'teks'],
                ['label' => 'No. Seri', 'tipe' => 'teks'],
                ['label' => 'Jatuh Tempo', 'tipe' => 'teks'],
                ['label' => 'Status', 'tipe' => 'teks'],
                ['label' => 'Dikembalikan', 'tipe' => 'teks'],
                ['label' => 'Kondisi Kembali', 'tipe' => 'teks'],
                ['label' => 'Telat (hari)', 'tipe' => 'angka'],
                ['label' => 'Denda (Rp)', 'tipe' => 'rupiah'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                ['label' => 'Jumlah unit dipinjam', 'nilai' => $unit->count(), 'tipe' => 'angka'],
                ['label' => 'Masih dipinjam', 'nilai' => $unit->where('status', 'Pinjam')->count(), 'tipe' => 'angka'],
                ['label' => 'Sudah dikembalikan', 'nilai' => $unit->where('status', 'Kembali')->count(), 'tipe' => 'angka'],
                ['label' => 'Total Denda', 'nilai' => (int) $unit->sum('denda'), 'tipe' => 'rupiah'],
            ],
        ];
    }

    // FR-39: fines (denda) by the date the unit was returned, split by paid and unpaid
    private function denda(Carbon $dari, Carbon $sampai): array
    {
        $unit = PinjamDetail::with(['pinjam.user', 'alat', 'penerima'])
            ->where('denda', '>', 0)
            ->whereBetween('tgl_kembali', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->orderBy('tgl_kembali')
            ->get();

        $baris = $unit->map(fn (PinjamDetail $u) => [
            $u->pinjam->no_pinjam,
            $u->pinjam->user->name,
            $u->alat->nama_alat,
            $u->tgl_kembali->format('d/m/Y H:i'),
            (int) $u->hari_terlambat,
            (int) $u->tarif_harian,
            (int) $u->denda,
            $u->status_denda === 'lunas' ? 'Lunas' : 'Belum dibayar',
            $u->status_denda === 'lunas' ? ($u->penerima?->name ?? '-') : '-',
            $u->tgl_diterima?->format('d/m/Y H:i') ?? '-',
        ])->all();

        $lunas = (int) $unit->where('status_denda', 'lunas')->sum('denda');
        $belum = (int) $unit->where('status_denda', 'belum_bayar')->sum('denda');

        return [
            'kolom' => [
                ['label' => 'No. Pinjam', 'tipe' => 'teks'],
                ['label' => 'Warga', 'tipe' => 'teks'],
                ['label' => 'Alat', 'tipe' => 'teks'],
                ['label' => 'Dikembalikan', 'tipe' => 'teks'],
                ['label' => 'Telat (hari)', 'tipe' => 'angka'],
                ['label' => 'Tarif per hari (Rp)', 'tipe' => 'rupiah'],
                ['label' => 'Denda (Rp)', 'tipe' => 'rupiah'],
                ['label' => 'Status', 'tipe' => 'teks'],
                ['label' => 'Diterima oleh', 'tipe' => 'teks'],
                ['label' => 'Tanggal Diterima', 'tipe' => 'teks'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                ['label' => 'Jumlah unit berdenda', 'nilai' => $unit->count(), 'tipe' => 'angka'],
                ['label' => 'Sudah diterima (lunas)', 'nilai' => $lunas, 'tipe' => 'rupiah'],
                ['label' => 'Belum dibayar', 'nilai' => $belum, 'tipe' => 'rupiah'],
                ['label' => 'Total Denda', 'nilai' => $lunas + $belum, 'tipe' => 'rupiah'],
            ],
        ];
    }

    // FR-40: how often each equipment type was lent in the period (all types, unused ones too)
    private function penggunaan(Carbon $dari, Carbon $sampai): array
    {
        $statistik = PinjamDetail::query()
            ->whereIn('pinjam_id', Pinjam::whereBetween('tgl_pinjam', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])->select('id'))
            ->selectRaw('alat_id, COUNT(*) AS unit, SUM(durasi_hari) AS hari')
            ->selectRaw('SUM(CASE WHEN hari_terlambat > 0 THEN 1 ELSE 0 END) AS terlambat')
            ->selectRaw('SUM(denda) AS denda')
            ->groupBy('alat_id')
            ->get()
            ->keyBy('alat_id');

        $baris = AlatKesehatan::with('kategori')
            ->orderBy('nama_alat')
            ->get()
            ->map(function (AlatKesehatan $a) use ($statistik) {
                $s = $statistik->get($a->id);

                return [
                    $a->nama_alat,
                    $a->kategori->nama_kategori,
                    (int) ($s->unit ?? 0),
                    (int) ($s->hari ?? 0),
                    (int) ($s->terlambat ?? 0),
                    (int) ($s->denda ?? 0),
                ];
            })
            ->sortByDesc(fn ($b) => $b[2])   // most borrowed first; the sort is stable for ties
            ->values()
            ->all();

        return [
            'kolom' => [
                ['label' => 'Alat', 'tipe' => 'teks'],
                ['label' => 'Kategori', 'tipe' => 'teks'],
                ['label' => 'Kali dipinjam (unit)', 'tipe' => 'angka'],
                ['label' => 'Total hari dipinjam', 'tipe' => 'angka'],
                ['label' => 'Unit terlambat', 'tipe' => 'angka'],
                ['label' => 'Denda (Rp)', 'tipe' => 'rupiah'],
            ],
            'baris' => $baris,
            'ringkasan' => [
                ['label' => 'Jenis alat dipinjam', 'nilai' => collect($baris)->where(2, '>', 0)->count(), 'tipe' => 'angka'],
                ['label' => 'Jenis alat tidak dipinjam', 'nilai' => collect($baris)->where(2, 0)->count(), 'tipe' => 'angka'],
                ['label' => 'Total unit dipinjam', 'nilai' => collect($baris)->sum(2), 'tipe' => 'angka'],
            ],
        ];
    }
}
