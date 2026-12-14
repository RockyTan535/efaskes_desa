<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\Masukan;
use Illuminate\Support\Facades\DB;

class PerformaController extends Controller
{
    public function index()
    {
        // Review and complaint counts per equipment type, in one query
        $hitung = Masukan::query()
            ->select('alat_id')
            ->selectRaw("SUM(CASE WHEN jenis = 'ulasan' THEN 1 ELSE 0 END) AS ulasan")
            ->selectRaw("SUM(CASE WHEN sentimen = 'positif' THEN 1 ELSE 0 END) AS positif")
            ->selectRaw("SUM(CASE WHEN sentimen = 'negatif' THEN 1 ELSE 0 END) AS negatif")
            ->selectRaw("SUM(CASE WHEN jenis = 'keluhan' THEN 1 ELSE 0 END) AS keluhan")
            ->groupBy('alat_id')
            ->get()
            ->keyBy('alat_id');

        // Complaints by category: [alat_id][kategori] => count
        $perKategori = Masukan::query()
            ->where('jenis', 'keluhan')
            ->select('alat_id', 'kategori', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('alat_id', 'kategori')
            ->get()
            ->groupBy('alat_id')
            ->map(fn ($baris) => $baris->pluck('jumlah', 'kategori'));

        // Latest complaint per equipment type (highest id = most recent)
        $terakhir = Masukan::whereIn('id',
                Masukan::where('jenis', 'keluhan')->groupBy('alat_id')->select(DB::raw('MAX(id)'))
            )
            ->get()
            ->keyBy('alat_id');

        $baris = AlatKesehatan::with('kategori')
            ->orderBy('nama_alat')
            ->get()
            ->map(function ($alat) use ($hitung, $perKategori, $terakhir) {
                $h = $hitung->get($alat->id);
                $ulasan = (int) ($h->ulasan ?? 0);
                $positif = (int) ($h->positif ?? 0);

                return [
                    'alat'        => $alat,
                    'ulasan'      => $ulasan,
                    'positif'     => $positif,
                    'negatif'     => (int) ($h->negatif ?? 0),
                    'persen'      => $ulasan > 0 ? round($positif / $ulasan * 100) : null,
                    'keluhan'     => (int) ($h->keluhan ?? 0),
                    'perKategori' => $perKategori->get($alat->id, collect()),
                    'terakhir'    => $terakhir->get($alat->id),
                ];
            });

        return view('staff.performa.index', ['baris' => $baris]);
    }
}
