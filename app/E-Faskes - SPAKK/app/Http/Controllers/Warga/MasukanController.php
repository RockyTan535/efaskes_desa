<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Masukan;
use App\Models\PinjamDetail;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MasukanController extends Controller
{
    // Form for one returned loan unit ("Beri masukan" in the loan history)
    public function create(Request $request)
    {
        $unit = PinjamDetail::with('alat', 'pinjam')->findOrFail($request->integer('unit'));

        abort_unless($unit->pinjam->user_id === Auth::id(), 404);

        if ($unit->status !== 'Kembali') {
            return redirect()->route('warga.pinjaman')
                ->with('error', 'Masukan hanya dapat dikirim setelah alat dikembalikan.');
        }

        if (Masukan::where('pinjam_detail_id', $unit->id)->exists()) {
            return redirect()->route('warga.pinjaman')
                ->with('error', 'Masukan untuk unit ini sudah terkirim.');
        }

        return view('warga.masukan.create', ['unit' => $unit, 'alat' => $unit->alat]);
    }

    public function store(Request $request)
    {
        $jenis = $request->input('jenis');

        $rules = [
            'jenis'            => ['required', Rule::in(array_keys(Masukan::JENIS))],
            'pesan'            => ['nullable', 'string', 'max:1000'],
            'pinjam_detail_id' => ['nullable', 'integer'],
        ];

        // Rules depend on the type: a review needs a sentiment, a complaint a category and a message
        if ($jenis === 'ulasan') {
            $rules['sentimen'] = ['required', Rule::in(array_keys(Masukan::SENTIMEN))];
        }

        if ($jenis === 'keluhan') {
            $rules['kategori'] = ['required', Rule::in(array_keys(Masukan::KATEGORI))];
            $rules['pesan'] = ['required', 'string', 'max:1000'];
        }

        if (! $request->filled('pinjam_detail_id')) {
            $rules['alat_id'] = ['required', 'integer', 'exists:alat_kesehatan,id'];
        }

        $data = $request->validate($rules, [], [
            'jenis'    => 'Jenis masukan',
            'sentimen' => 'Penilaian',
            'kategori' => 'Kategori keluhan',
            'pesan'    => 'Pesan',
            'alat_id'  => 'Alat',
        ]);

        $unitId = null;

        if ($request->filled('pinjam_detail_id')) {
            $unit = PinjamDetail::with('pinjam')->find($request->integer('pinjam_detail_id'));

            // A warga can only send feedback about their own returned units
            abort_unless($unit && $unit->pinjam->user_id === Auth::id(), 404);

            if ($unit->status !== 'Kembali') {
                return redirect()->route('warga.pinjaman')
                    ->with('error', 'Masukan hanya dapat dikirim setelah alat dikembalikan.');
            }

            $unitId = $unit->id;
            $alatId = $unit->alat_id;   // taken from the unit, never from the form
        } else {
            $alatId = (int) $data['alat_id'];
        }

        try {
            Masukan::create([
                'user_id'          => Auth::id(),
                'alat_id'          => $alatId,
                'pinjam_detail_id' => $unitId,
                'jenis'            => $data['jenis'],
                'sentimen'         => $data['jenis'] === 'ulasan' ? $data['sentimen'] : null,
                'kategori'         => $data['jenis'] === 'keluhan' ? $data['kategori'] : null,
                'pesan'            => $data['pesan'] ?? null,
                'status'           => 'Baru',
            ]);
        } catch (UniqueConstraintViolationException $e) {
            // The database allows one feedback per loan unit
            return redirect()->route('warga.pinjaman')
                ->with('error', 'Masukan untuk unit ini sudah terkirim.');
        }

        $pesan = 'Terima kasih, masukan Anda sudah terkirim ke petugas klinik.';

        return $unitId
            ? redirect()->route('warga.pinjaman')->with('success', $pesan)
            : redirect()->route('katalog.show', $alatId)->with('success', $pesan);
    }
}
