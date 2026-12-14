<?php

namespace App\Services;

use App\Models\LogAktivitas;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Throwable;

/**
 * Writes one row to the activity log (FR-63). The actor is whoever is logged in;
 * with nobody logged in (the scheduler) the actor is "Sistem".
 * A failure to write the log never blocks the action that is being logged.
 */
class AktivitasLog
{
    public static function catat(string $aksi, string $deskripsi, ?Model $subjek = null, array $data = []): void
    {
        try {
            $user = Auth::user();

            LogAktivitas::create([
                'user_id'     => $user?->id,
                'pelaku'      => $user ? $user->name.' ('.$user->peran.')' : 'Sistem',
                'aksi'        => $aksi,
                'deskripsi'   => $deskripsi,
                'subjek_tipe' => $subjek ? class_basename($subjek) : null,
                'subjek_id'   => $subjek?->getKey(),
                'data'        => $data ?: null,
                'ip_address'  => app()->runningInConsole() ? null : request()->ip(),
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }

    /**
     * "Label: old → new" for every value that differs; empty string when nothing changed.
     * Both arrays use the same keys (the labels).
     */
    public static function selisih(array $sebelum, array $sesudah): string
    {
        $bagian = [];

        foreach ($sesudah as $label => $baru) {
            $lama = $sebelum[$label] ?? null;

            if ((string) $lama !== (string) $baru) {
                $bagian[] = $label.': '.self::tampil($lama).' → '.self::tampil($baru);
            }
        }

        return implode('; ', $bagian);
    }

    private static function tampil(mixed $nilai): string
    {
        $teks = (string) $nilai;

        return $teks === '' ? '(kosong)' : $teks;
    }
}
