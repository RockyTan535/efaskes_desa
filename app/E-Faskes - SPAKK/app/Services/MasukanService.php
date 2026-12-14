<?php

namespace App\Services;

use App\Models\AlatKesehatan;
use App\Models\Masukan;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class MasukanService
{
    /**
     * Staff hold units out of available stock after a damaged-equipment complaint (D27).
     * The units move from stok to ditahan; they are released from the Unit Ditahan page.
     */
    public function tahan(Masukan $masukan, User $staf, int $jumlah): void
    {
        DB::transaction(function () use ($masukan, $staf, $jumlah) {
            $m = Masukan::lockForUpdate()->find($masukan->id);

            if (! $m || ! $m->bolehDitahan()) {
                throw new DomainException('Unit hanya dapat ditahan sekali, untuk keluhan "Alat rusak atau tidak berfungsi".');
            }

            $alat = AlatKesehatan::lockForUpdate()->find($m->alat_id);

            if ($alat->stok < 1) {
                throw new DomainException('Tidak ada stok tersedia yang dapat ditahan.');
            }

            if ($jumlah < 1 || $jumlah > $alat->stok) {
                throw new DomainException("Jumlah harus antara 1 dan {$alat->stok} (stok tersedia).");
            }

            $alat->stok -= $jumlah;
            $alat->ditahan += $jumlah;
            $alat->save();

            $m->update([
                'jumlah_ditahan'    => $jumlah,
                'status'            => $m->status === 'Baru' ? 'Ditinjau' : $m->status,
                'ditangani_oleh_id' => $staf->id,
                'ditangani_pada'    => now(),
            ]);

            AktivitasLog::catat(
                'stok.tahan_masukan',
                "{$jumlah} unit {$alat->nama_alat} ditahan dari stok karena keluhan alat rusak (masukan #{$m->id}).",
                $alat,
                ['masukan_id' => $m->id, 'jumlah' => $jumlah]
            );
        });
    }
}
