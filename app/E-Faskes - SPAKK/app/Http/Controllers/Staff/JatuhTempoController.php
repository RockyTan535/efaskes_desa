<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PinjamDetail;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class JatuhTempoController extends Controller
{
    // Units still borrowed that are due within the reminder window, or already past due (FR-62)
    public function index(Request $request)
    {
        $hari = Setting::angka('jatuh_tempo_segera_hari', 2);

        if ($request->ajax()) {
            $panel = Auth::user()->panel();
            $tampil = $request->input('tampil');

            $query = PinjamDetail::with(['pinjam.user', 'alat'])
                ->where('status', 'Pinjam')
                ->where('jatuh_tempo', '<=', now()->addDays($hari))
                ->when($tampil === 'segera', fn ($q) => $q->where('jatuh_tempo', '>', now()))
                ->when($tampil === 'lewat', fn ($q) => $q->where('jatuh_tempo', '<=', now()));

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('no_pinjam', fn ($r) => e($r->pinjam->no_pinjam))
                ->addColumn('warga', fn ($r) => e($r->pinjam->user->name))
                ->filterColumn('warga', fn ($q, $kw) => $q->whereHas('pinjam.user', fn ($u) => $u->where('name', 'like', "%{$kw}%")))
                ->addColumn('telepon', fn ($r) => e($r->pinjam->user->telepon ?: '-'))
                ->addColumn('nama_alat', fn ($r) => e($r->alat->nama_alat.($r->no_seri ? ' ('.$r->no_seri.')' : '')))
                ->filterColumn('nama_alat', fn ($q, $kw) => $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$kw}%")))
                ->editColumn('jatuh_tempo', fn ($r) => $r->jatuh_tempo->translatedFormat('d M Y H:i'))
                ->addColumn('keterangan', fn ($r) => match ($r->keadaan()) {
                    'tepat'    => '<span class="badge badge-info">'.e($r->sisaWaktu()).'</span>',
                    'tenggang' => '<span class="badge badge-warning">'.e($r->sisaWaktu()).' (masa tenggang)</span>',
                    default    => '<span class="badge badge-danger">'.e($r->sisaWaktu()).'</span>',
                })
                ->addColumn('aksi', fn ($r) => '<a href="'.route($panel.'.pinjam.kembali', $r->id).'" class="btn btn-primary btn-xs"><i class="fas fa-undo"></i> Kembalikan</a>')
                ->rawColumns(['keterangan', 'aksi'])
                ->make(true);
        }

        return view('staff.jatuh-tempo.index', ['hari' => $hari]);
    }
}
