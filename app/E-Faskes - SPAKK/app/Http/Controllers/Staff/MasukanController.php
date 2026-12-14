<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\Masukan;
use App\Services\MasukanService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class MasukanController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            $query = Masukan::with(['user', 'alat'])
                ->when(in_array($request->input('status'), Masukan::STATUS, true),
                    fn ($q) => $q->where('status', $request->input('status')))
                ->when(isset(Masukan::JENIS[$request->input('jenis')]),
                    fn ($q) => $q->where('jenis', $request->input('jenis')))
                ->when(isset(Masukan::KATEGORI[$request->input('kategori')]),
                    fn ($q) => $q->where('kategori', $request->input('kategori')))
                ->when(isset(Masukan::SENTIMEN[$request->input('sentimen')]),
                    fn ($q) => $q->where('sentimen', $request->input('sentimen')))
                ->when($request->filled('alat_id'),
                    fn ($q) => $q->where('alat_id', $request->integer('alat_id')));

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('created_at', fn ($r) => $r->created_at->translatedFormat('d M Y H:i'))
                ->addColumn('warga', fn ($r) => e($r->user->name))
                ->filterColumn('warga', fn ($q, $kw) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%")))
                ->addColumn('nama_alat', fn ($r) => e($r->alat->nama_alat))
                ->filterColumn('nama_alat', fn ($q, $kw) => $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$kw}%")))
                ->addColumn('jenis_html', fn ($r) => $r->lencanaJenis())
                ->addColumn('rincian', fn ($r) => $r->rincianHtml())
                ->addColumn('status_html', fn ($r) => $r->lencanaStatus())
                ->addColumn('aksi', fn ($r) => '<a href="'.route($panel.'.masukan.show', $r->id).'" class="btn btn-primary btn-xs"><i class="fas fa-eye"></i> Buka</a>')
                ->rawColumns(['jenis_html', 'rincian', 'status_html', 'aksi'])
                ->make(true);
        }

        return view('staff.masukan.index', [
            'daftarAlat' => AlatKesehatan::orderBy('nama_alat')->get(['id', 'nama_alat']),
        ]);
    }

    public function show(Masukan $masukan)
    {
        $masukan->load(['user', 'alat', 'penangan', 'unit.pinjam']);

        return view('staff.masukan.show', ['masukan' => $masukan]);
    }

    // Status and internal note; records who handled it and when (D26)
    public function update(Request $request, Masukan $masukan)
    {
        $data = $request->validate([
            'status'           => ['required', Rule::in(Masukan::STATUS)],
            'catatan_internal' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'status'           => 'Status',
            'catatan_internal' => 'Catatan internal',
        ]);

        $masukan->update([
            'status'            => $data['status'],
            'catatan_internal'  => $data['catatan_internal'] ?? null,
            'ditangani_oleh_id' => Auth::id(),
            'ditangani_pada'    => now(),
        ]);

        return back()->with('success', 'Masukan diperbarui.');
    }

    // Hold units after a damaged-equipment complaint (D27)
    public function tahan(Request $request, Masukan $masukan, MasukanService $layanan)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [], ['jumlah' => 'Jumlah']);

        try {
            $layanan->tahan($masukan, Auth::user(), (int) $data['jumlah']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "{$data['jumlah']} unit ditahan dan dikeluarkan dari stok tersedia. Lepaskan dari halaman Unit Ditahan setelah diperiksa.");
    }
}
