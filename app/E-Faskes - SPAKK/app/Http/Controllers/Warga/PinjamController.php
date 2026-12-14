<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Masukan;
use App\Models\PinjamDetail;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class PinjamController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $unit = PinjamDetail::with('alat', 'pinjam')
            ->whereHas('pinjam', fn ($q) => $q->where('user_id', $user->id))
            ->orderByDesc('id')
            ->get();

        $riwayat = $unit->where('status', 'Kembali');

        return view('warga.pinjaman.index', [
            'aktif'          => $unit->where('status', 'Pinjam'),
            'riwayat'        => $riwayat,
            'belumBayar'     => $unit->where('status_denda', 'belum_bayar')->sum('denda'),
            'maksPerpanjang' => Setting::angka('perpanjangan_maks_hari', 7),
            // Units that already have feedback, keyed by unit id (for the "Terkirim" marker)
            'terkirim'       => Masukan::whereIn('pinjam_detail_id', $riwayat->pluck('id'))
                ->pluck('pinjam_detail_id')
                ->flip(),
        ]);
    }
}
