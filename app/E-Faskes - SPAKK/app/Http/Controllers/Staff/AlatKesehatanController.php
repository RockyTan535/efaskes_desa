<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\Kategori;
use App\Models\Setting;
use App\Services\AktivitasLog;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

/**
 * Equipment management for Admin and Petugas.
 * Both roles add and edit equipment. Only an Admin sets the daily tariff and deletes equipment;
 * a Petugas adds equipment at the default tariff from Pengaturan and cannot delete.
 * The routes already keep a Petugas away from delete; destroy() checks the role as well.
 */
class AlatKesehatanController extends Controller
{
    private function panel(): string
    {
        return Auth::user()->panel();
    }

    private function adalahAdmin(): bool
    {
        return Auth::user()->isAdmin();
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = $this->panel();
            $adalahAdmin = $this->adalahAdmin();

            return DataTables::of(AlatKesehatan::with('kategori'))
                ->addIndexColumn()
                ->addColumn('foto_img', fn ($row) => '<img src="'.e($row->foto_url).'" alt="" class="img-thumbnail foto-50">')
                ->addColumn('kategori', fn ($row) => e($row->kategori->nama_kategori))
                ->filterColumn('kategori', function ($query, $keyword) {
                    $query->whereHas('kategori', fn ($q) => $q->where('nama_kategori', 'like', "%{$keyword}%"));
                })
                ->addColumn('jumlah_total', fn ($row) => $row->jumlah_total)
                ->editColumn('tarif_denda_harian', fn ($row) => 'Rp '.number_format($row->tarif_denda_harian, 0, ',', '.'))
                ->addColumn('aksi', fn ($row) => view('partials.aksi', array_filter([
                    'editUrl'   => route($panel.'.alat-kesehatan.edit', $row->id),
                    'deleteUrl' => $adalahAdmin ? route('admin.alat-kesehatan.destroy', $row->id) : null,
                ]))->render())
                ->rawColumns(['foto_img', 'aksi'])
                ->make(true);
        }

        return view('staff.alat.index');
    }

    public function create()
    {
        return view('staff.alat.form', [
            'alat'      => new AlatKesehatan(),
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $adalahAdmin = $this->adalahAdmin();

        $data = $request->validate($this->aturan($adalahAdmin, [
            'nama_alat' => ['required', 'string', 'max:128', 'unique:alat_kesehatan,nama_alat'],
        ]));

        $payload = Arr::except($data, ['jumlah_total', 'foto']);
        $payload['stok'] = $data['jumlah_total'];
        $payload['dibooking'] = 0;
        $payload['dipinjam'] = 0;

        // A Petugas cannot set the tariff; the default applies until an Admin changes it
        if (! $adalahAdmin) {
            $payload['tarif_denda_harian'] = Setting::angka('tarif_default', 2000);
        }

        if ($request->hasFile('foto')) {
            $payload['foto'] = $request->file('foto')->store('alat', 'public');
        }

        $baru = AlatKesehatan::create($payload);

        AktivitasLog::catat(
            'stok.alat_baru',
            "Alat {$baru->nama_alat} ditambahkan dengan stok awal {$data['jumlah_total']}.",
            $baru
        );

        return redirect()->route($this->panel().'.alat-kesehatan.index')->with('success', $adalahAdmin
            ? 'Alat kesehatan berhasil ditambahkan.'
            : 'Alat kesehatan berhasil ditambahkan dengan tarif bawaan. Admin dapat mengubah tarifnya.');
    }

    public function edit(AlatKesehatan $alat)
    {
        return view('staff.alat.form', [
            'alat'      => $alat,
            'kategoris' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, AlatKesehatan $alat)
    {
        $adalahAdmin = $this->adalahAdmin();
        $terpakai = $alat->terpakai;

        $data = $request->validate($this->aturan($adalahAdmin, [
            'nama_alat'    => ['required', 'string', 'max:128', Rule::unique('alat_kesehatan', 'nama_alat')->ignore($alat->id)],
            'jumlah_total' => ['required', 'integer', 'min:'.$terpakai, 'max:100000'],
        ]), [
            'jumlah_total.min' => 'Jumlah total tidak boleh kurang dari :min karena sebagian unit sedang dipesan atau dipinjam.',
        ]);

        $payload = Arr::except($data, ['jumlah_total', 'foto']);
        $payload['stok'] = $data['jumlah_total'] - $terpakai;

        if ($request->hasFile('foto')) {
            if ($alat->foto) {
                Storage::disk('public')->delete($alat->foto);
            }
            $payload['foto'] = $request->file('foto')->store('alat', 'public');
        }

        // The log shows the tariff only where this role can change it
        $ringkas = fn (AlatKesehatan $a) => ['Nama' => $a->nama_alat, 'Jumlah total' => $a->jumlah_total]
            + ($adalahAdmin ? ['Tarif harian' => $a->tarif_denda_harian] : []);

        $sebelum = $ringkas($alat);

        $alat->update($payload);
        $alat->refresh();

        $perubahan = AktivitasLog::selisih($sebelum, $ringkas($alat));

        if ($perubahan !== '') {
            AktivitasLog::catat('stok.ubah', "Data alat {$alat->nama_alat} diubah. {$perubahan}.", $alat);
        }

        return redirect()->route($this->panel().'.alat-kesehatan.index')->with('success', 'Alat kesehatan berhasil diperbarui.');
    }

    public function destroy(AlatKesehatan $alat)
    {
        abort_unless($this->adalahAdmin(), 403);

        if ($alat->terpakai > 0) {
            return back()->with('error', 'Alat tidak dapat dihapus karena sedang dipesan, dipinjam atau ditahan.');
        }

        try {
            $alat->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Alat tidak dapat dihapus karena memiliki riwayat pemesanan atau peminjaman.');
        }

        if ($alat->foto) {
            Storage::disk('public')->delete($alat->foto);
        }

        AktivitasLog::catat('stok.hapus', "Alat {$alat->nama_alat} dihapus.", $alat);

        return back()->with('success', 'Alat kesehatan berhasil dihapus.');
    }

    // Validation rules shared by add and edit; $khusus replaces the rules of the same field
    private function aturan(bool $adalahAdmin, array $khusus): array
    {
        $aturan = array_merge([
            'kategori_id'  => ['required', 'exists:kategori,id'],
            'nama_alat'    => ['required', 'string', 'max:128'],
            'deskripsi'    => ['nullable', 'string', 'max:2000'],
            'jumlah_total' => ['required', 'integer', 'min:0', 'max:100000'],
            'foto'         => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], $khusus);

        if ($adalahAdmin) {
            $aturan['tarif_denda_harian'] = ['required', 'integer', 'min:0', 'max:10000000'];
        }

        return $aturan;
    }
}
