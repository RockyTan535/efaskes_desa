<?php

namespace App\Services;

use App\Models\AlatKesehatan;
use App\Models\Booking;
use App\Models\Pinjam;
use App\Models\PinjamDetail;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class PinjamService
{
    /**
     * Pickup: turn a pemesanan into loans, one record per unit.
     * $data holds: durasi[alat_id], unit[alat_id][i][no_seri|kondisi|catatan].
     */
    public function ambil(Booking $booking, User $petugas, array $data): Pinjam
    {
        return DB::transaction(function () use ($booking, $petugas, $data) {
            $booking = Booking::with('detail', 'user')->lockForUpdate()->find($booking->id);

            if (! $booking) {
                throw new DomainException('Pemesanan sudah tidak aktif (dibatalkan atau sudah diambil).');
            }

            $alatList = AlatKesehatan::whereIn('id', $booking->detail->pluck('alat_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $sekarang = now();

            $pinjam = Pinjam::create([
                'no_pinjam'         => $this->nomorBaru($sekarang),
                'user_id'           => $booking->user_id,
                'petugas_pinjam_id' => $petugas->id,
                'tgl_pinjam'        => $sekarang,
            ]);

            foreach ($booking->detail as $baris) {
                $alat = $alatList[$baris->alat_id];
                $durasi = (int) $data['durasi'][$baris->alat_id];
                $jatuhTempo = $sekarang->copy()->addDays($durasi);

                for ($i = 0; $i < $baris->jumlah; $i++) {
                    $unit = $data['unit'][$baris->alat_id][$i] ?? [];

                    $pinjam->detail()->create([
                        'alat_id'        => $alat->id,
                        'no_seri'        => $unit['no_seri'] ?? null,
                        'kondisi_pinjam' => $unit['kondisi'] ?? 'baik',
                        'catatan_pinjam' => $unit['catatan'] ?? null,
                        'durasi_hari'    => $durasi,
                        'jatuh_tempo'    => $jatuhTempo,
                        'tarif_harian'   => $alat->tarif_denda_harian,
                        'status'         => 'Pinjam',
                    ]);
                }

                $alat->dibooking = max(0, $alat->dibooking - $baris->jumlah);
                $alat->dipinjam += $baris->jumlah;
                $alat->save();
            }

            // First pickup: identity checked by staff (Q4 option c)
            if (! $booking->user->isTerverifikasi()) {
                $booking->user->update([
                    'terverifikasi_pada' => $sekarang,
                    'diverifikasi_oleh'  => $petugas->id,
                ]);
            }

            $ringkasan = $booking->detail
                ->map(fn ($b) => $alatList[$b->alat_id]->nama_alat.' x'.$b->jumlah)
                ->implode(', ');

            AktivitasLog::catat(
                'pinjam.ambil',
                "Peminjaman {$pinjam->no_pinjam} dicatat untuk {$booking->user->name} ({$ringkasan}).",
                $pinjam,
                ['no_pinjam' => $pinjam->no_pinjam, 'warga_id' => $booking->user_id]
            );

            $booking->delete(); // detail rows go with it

            return $pinjam;
        }, 3);
    }

    /**
     * Return one unit. $data holds: kondisi (baik|bersih|rusak), catatan.
     */
    public function kembalikan(PinjamDetail $unit, User $petugas, array $data): PinjamDetail
    {
        return DB::transaction(function () use ($unit, $petugas, $data) {
            $unit = PinjamDetail::lockForUpdate()->find($unit->id);

            if (! $unit || $unit->status !== 'Pinjam') {
                throw new DomainException('Unit ini sudah dikembalikan.');
            }

            $alat = AlatKesehatan::lockForUpdate()->find($unit->alat_id);
            $sekarang = now();

            [$hari, $jumlah] = $this->hitungDenda($unit, $sekarang);

            $unit->update([
                'status'             => 'Kembali',
                'tgl_kembali'        => $sekarang,
                'petugas_kembali_id' => $petugas->id,
                'kondisi_kembali'    => $data['kondisi'],
                'catatan_kembali'    => $data['catatan'] ?? null,
                'hari_terlambat'     => $hari,
                'denda'              => $jumlah,
                'status_denda'       => $jumlah > 0 ? 'belum_bayar' : 'tidak_ada',
            ]);

            $alat->dipinjam = max(0, $alat->dipinjam - 1);

            if ($data['kondisi'] === 'rusak') {
                $alat->ditahan += 1;   // held back until staff release it (D15)
            } else {
                $alat->stok += 1;
            }

            $alat->save();

            $unit->loadMissing('pinjam');

            AktivitasLog::catat(
                'pinjam.kembali',
                "Unit {$alat->nama_alat}".($unit->no_seri ? " ({$unit->no_seri})" : '')
                    ." dari peminjaman {$unit->pinjam->no_pinjam} dikembalikan, kondisi {$data['kondisi']}"
                    .($jumlah > 0 ? '; denda Rp '.number_format($jumlah, 0, ',', '.')." ({$hari} hari)" : '')
                    .($data['kondisi'] === 'rusak' ? '. Unit ditahan dari stok.' : '.'),
                $unit
            );

            return $unit;
        });
    }

    /**
     * Decision D14: free during the grace period after the due time; after that
     * each started 24 hours counts as one day, at the rate stored when lending.
     * Returns [days, amount in Rupiah].
     */
    public function hitungDenda(PinjamDetail $unit, Carbon $kembali): array
    {
        $tenggang = Setting::angka('masa_tenggang_jam', 24) * 3600;
        $lewat = $kembali->getTimestamp() - $unit->jatuh_tempo->getTimestamp() - $tenggang;

        $hari = $lewat > 0 ? (int) ceil($lewat / 86400) : 0;

        return [$hari, $hari * $unit->tarif_harian];
    }

    // P + yymmdd + 3-digit sequence, under a lock; the column is also unique
    private function nomorBaru(Carbon $waktu): string
    {
        $awalan = 'P'.$waktu->format('ymd');

        $terakhir = Pinjam::where('no_pinjam', 'like', $awalan.'%')
            ->lockForUpdate()
            ->max('no_pinjam');

        $urutan = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan.str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }
}