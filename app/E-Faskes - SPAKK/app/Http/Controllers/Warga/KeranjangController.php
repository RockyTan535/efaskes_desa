<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\Setting;
use App\Models\Temp;
use App\Services\BookingService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('warga.keranjang.index', [
            'items'     => $user->keranjang()->with('alat.kategori')->get(),
            'batas'     => Setting::angka('batas_pemesanan', 3),
            'terpakai'  => $user->jenisTertahan(),
            'masaAmbil' => Setting::angka('masa_ambil_jam', 24),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'alat_id' => ['required', 'exists:alat_kesehatan,id'],
            'jumlah'  => ['required', 'integer', 'min:1'],
        ]);

        $user = Auth::user();
        $alat = AlatKesehatan::findOrFail($data['alat_id']);

        if ($user->keranjang()->where('alat_id', $alat->id)->exists()) {
            return back()->with('error', "{$alat->nama_alat} sudah ada di keranjang. Ubah jumlahnya dari halaman keranjang.");
        }

        if ($user->punyaPemesananAktifUntuk($alat->id)) {
            return back()->with('error', "{$alat->nama_alat} sudah ada di pemesanan aktif Anda. Batalkan pemesanan tersebut jika ingin mengubah jumlahnya.");
        }

        if ($data['jumlah'] > $alat->stok) {
            return back()->with('error', "Stok {$alat->nama_alat} hanya tersedia {$alat->stok} unit.");
        }

        $batas = Setting::angka('batas_pemesanan', 3);
        if ($user->jenisTertahan() >= $batas) {
            return back()->with('error', "Batas {$batas} jenis alat yang menunggu diambil sudah tercapai. Selesaikan atau ambil pemesanan sebelumnya terlebih dahulu.");
        }

        $user->keranjang()->create([
            'alat_id' => $alat->id,
            'jumlah'  => $data['jumlah'],
        ]);

        return redirect()->route('warga.keranjang')->with('success', "{$alat->nama_alat} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Temp $temp)
    {
        abort_unless($temp->user_id === Auth::id(), 404);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $alat = $temp->alat;

        if ($data['jumlah'] > $alat->stok) {
            return back()->with('error', "Stok {$alat->nama_alat} hanya tersedia {$alat->stok} unit.");
        }

        $temp->update(['jumlah' => $data['jumlah']]);

        return back()->with('success', 'Jumlah diperbarui.');
    }

    public function destroy(Temp $temp)
    {
        abort_unless($temp->user_id === Auth::id(), 404);

        $temp->delete();

        return back()->with('success', 'Alat dihapus dari keranjang.');
    }

    public function checkout(BookingService $service)
    {
        try {
            $booking = $service->buatDariKeranjang(Auth::user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('warga.pemesanan.index')
            ->with('success', "Pemesanan {$booking->no_booking} berhasil. Ambil sebelum {$booking->batas_ambil->translatedFormat('d F Y H:i')}.");
    }
}