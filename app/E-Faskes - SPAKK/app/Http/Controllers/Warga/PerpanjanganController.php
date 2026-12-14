<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\PinjamDetail;
use App\Models\Setting;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PerpanjanganController extends Controller
{
    public function store(Request $request, PinjamDetail $unit)
    {
        $unit->load('pinjam');

        // A warga can only touch their own loans
        abort_unless($unit->pinjam->user_id === Auth::id(), 404);

        if (! $unit->bolehDiperpanjang()) {
            return back()->with('error', 'Perpanjangan tidak dapat diajukan untuk unit ini. Hubungi petugas.');
        }

        $maks = Setting::angka('perpanjangan_maks_hari', 7);

        $data = $request->validate([
            'hari'   => ['required', 'integer', 'min:1', 'max:'.$maks],
            'alasan' => ['nullable', 'string', 'max:300'],
        ], [], [
            'hari'   => 'Jumlah hari',
            'alasan' => 'Alasan',
        ]);

        $unit->update([
            'perpanjangan_hari'        => $data['hari'],
            'perpanjangan_alasan'      => $data['alasan'] ?? null,
            'perpanjangan_status'      => 'diajukan',
            'perpanjangan_oleh_id'     => null,
            'perpanjangan_tgl_putusan' => null,
        ]);

        $unit->loadMissing('alat');

        AktivitasLog::catat(
            'perpanjangan.ajukan',
            "Perpanjangan {$data['hari']} hari diajukan untuk {$unit->alat->nama_alat} ({$unit->pinjam->no_pinjam}).",
            $unit
        );

        return back()->with('success', 'Permintaan perpanjangan dikirim. Petugas akan memutuskannya.');
    }
}