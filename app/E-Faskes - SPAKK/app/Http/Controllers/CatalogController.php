<?php

namespace App\Http\Controllers;

use App\Models\AlatKesehatan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Models\Setting;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $daftar = AlatKesehatan::with('kategori')
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori_id', $request->integer('kategori')))
            ->when($request->filled('cari'), fn ($q) => $q->where('nama_alat', 'like', '%'.trim($request->input('cari')).'%'))
            ->orderBy('nama_alat')
            ->paginate(12)
            ->withQueryString();

        return view('katalog.index', compact('daftar', 'kategoris'));
    }

public function show(AlatKesehatan $alat)
{
    $alat->load('kategori');

    // For a logged-in warga: why this item cannot be added right now, if so
    $hambatan = null;
    $user = auth()->user();

    if ($user && $user->isWarga()) {
        if ($user->keranjang()->where('alat_id', $alat->id)->exists()) {
            $hambatan = 'Alat ini sudah ada di keranjang Anda.';
        } elseif ($user->punyaPemesananAktifUntuk($alat->id)) {
            $hambatan = 'Alat ini sudah ada di pemesanan aktif Anda.';
        } elseif ($user->jenisTertahan() >= Setting::angka('batas_pemesanan', 3)) {
            $hambatan = 'Batas jenis alat yang menunggu diambil sudah tercapai.';
        }
    }

    return view('katalog.show', compact('alat', 'hambatan'));
}
}