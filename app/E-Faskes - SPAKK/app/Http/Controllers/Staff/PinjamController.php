<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PinjamDetail;
use App\Services\PinjamService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PinjamController extends Controller
{
    public function index(Request $request)
    {
        return $this->daftar($request, 'Pinjam');
    }

    public function riwayat(Request $request)
    {
        return $this->daftar($request, 'Kembali');
    }

    private function daftar(Request $request, string $status)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            $tabel = DataTables::of(PinjamDetail::with(['pinjam.user', 'alat'])->where('status', $status))
                ->addIndexColumn()
                ->addColumn('no_pinjam', fn ($r) => e($r->pinjam->no_pinjam))
                ->filterColumn('no_pinjam', fn ($q, $kw) => $q->whereHas('pinjam', fn ($p) => $p->where('no_pinjam', 'like', "%{$kw}%")))
                ->addColumn('warga', fn ($r) => e($r->pinjam->user->name))
                ->filterColumn('warga', fn ($q, $kw) => $q->whereHas('pinjam.user', fn ($u) => $u->where('name', 'like', "%{$kw}%")))
                ->addColumn('nama_alat', fn ($r) => e($r->alat->nama_alat))
                ->filterColumn('nama_alat', fn ($q, $kw) => $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$kw}%")))
                ->editColumn('no_seri', fn ($r) => e($r->no_seri ?: '-'));

            if ($status === 'Pinjam') {
                $tabel->editColumn('jatuh_tempo', fn ($r) => $r->jatuh_tempo->translatedFormat('d M Y H:i'))
                    ->addColumn('keadaan', fn ($r) => match ($r->keadaan()) {
                        'tepat'    => '<span class="badge badge-success">Tepat waktu</span>',
                        'tenggang' => '<span class="badge badge-warning">Masa tenggang</span>',
                        default    => '<span class="badge badge-danger">Terlambat</span>',
                    })
                    ->addColumn('aksi', fn ($r) => '<a href="'.route($panel.'.pinjam.kembali', $r->id).'" class="btn btn-primary btn-xs"><i class="fas fa-undo"></i> Kembalikan</a>')
                    ->rawColumns(['keadaan', 'aksi']);
            } else {
                $tabel->editColumn('tgl_kembali', fn ($r) => $r->tgl_kembali?->translatedFormat('d M Y H:i'))
                    ->editColumn('kondisi_kembali', fn ($r) => e(PinjamDetail::KONDISI_KEMBALI[$r->kondisi_kembali] ?? '-'))
                    ->editColumn('denda', fn ($r) => $r->denda > 0 ? 'Rp '.number_format($r->denda, 0, ',', '.') : '-')
                    ->editColumn('status_denda', fn ($r) => match ($r->status_denda) {
                        'belum_bayar' => '<span class="badge badge-warning">Belum dibayar</span>',
                        'lunas'       => '<span class="badge badge-success">Lunas</span>',
                        default       => '-',
                    })
                    ->rawColumns(['status_denda']);
            }

            return $tabel->make(true);
        }

        return view('staff.pinjam.daftar', ['mode' => $status]);
    }

    public function kembaliForm(PinjamDetail $unit, PinjamService $service)
    {
        abort_unless($unit->status === 'Pinjam', 404);

        $unit->load('pinjam.user', 'alat');

        [$hari, $jumlah] = $service->hitungDenda($unit, now());

        return view('staff.pinjam.kembali', compact('unit', 'hari', 'jumlah'));
    }

    public function kembali(Request $request, PinjamDetail $unit, PinjamService $service)
    {
        $data = $request->validate([
            'kondisi' => ['required', Rule::in(array_keys(PinjamDetail::KONDISI_KEMBALI))],
            'catatan' => ['nullable', 'string', 'max:500'],
        ], [], [
            'kondisi' => 'Kondisi saat kembali',
            'catatan' => 'Catatan',
        ]);

        $panel = Auth::user()->panel();

        try {
            $hasil = $service->kembalikan($unit, Auth::user(), $data);
        } catch (DomainException $e) {
            return redirect()->route($panel.'.pinjam.index')->with('error', $e->getMessage());
        }

        $pesan = 'Unit dikembalikan.';

        if ($hasil->denda > 0) {
            $pesan .= ' Denda: Rp '.number_format($hasil->denda, 0, ',', '.')." ({$hasil->hari_terlambat} hari).";
        }

        if ($hasil->kondisi_kembali === 'rusak') {
            $pesan .= ' Unit ditahan dari stok sampai dilepas di halaman Unit Ditahan.';
        }

        return redirect()->route($panel.'.pinjam.index')->with('success', $pesan);
    }
}