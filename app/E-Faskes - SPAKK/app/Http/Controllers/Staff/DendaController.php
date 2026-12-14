<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PinjamDetail;
use App\Models\Setting;
use App\Services\AktivitasLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            $query = PinjamDetail::with(['pinjam.user', 'alat', 'penerima'])
                ->where('denda', '>', 0)
                ->when($request->filled('status'), fn ($q) => $q->where('status_denda', $request->input('status')));

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('no_pinjam', fn ($r) => e($r->pinjam->no_pinjam))
                ->filterColumn('no_pinjam', fn ($q, $kw) => $q->whereHas('pinjam', fn ($p) => $p->where('no_pinjam', 'like', "%{$kw}%")))
                ->addColumn('warga', fn ($r) => e($r->pinjam->user->name))
                ->filterColumn('warga', fn ($q, $kw) => $q->whereHas('pinjam.user', fn ($u) => $u->where('name', 'like', "%{$kw}%")))
                ->addColumn('nama_alat', fn ($r) => e($r->alat->nama_alat))
                ->filterColumn('nama_alat', fn ($q, $kw) => $q->whereHas('alat', fn ($a) => $a->where('nama_alat', 'like', "%{$kw}%")))
                ->editColumn('denda', fn ($r) => 'Rp '.number_format($r->denda, 0, ',', '.'))
                ->editColumn('status_denda', fn ($r) => $r->status_denda === 'lunas'
                    ? '<span class="badge badge-success">Lunas</span>'
                    : '<span class="badge badge-warning">Belum dibayar</span>')
                ->addColumn('diterima', fn ($r) => $r->status_denda === 'lunas'
                    ? e($r->penerima?->name).', '.$r->tgl_diterima->translatedFormat('d M Y H:i')
                    : '-')
                ->addColumn('aksi', function ($r) use ($panel) {
                    if ($r->status_denda === 'belum_bayar') {
                        return '<form action="'.route($panel.'.denda.lunas', $r->id).'" method="POST" class="d-inline" '
                            .'onsubmit="return confirm(\'Catat denda ini sebagai lunas? Tindakan ini tidak dapat dibatalkan dari layar ini.\')">'
                            .csrf_field()
                            .'<button type="submit" class="btn btn-success btn-xs"><i class="fas fa-check"></i> Tandai lunas</button></form>';
                    }

                    return '<a href="'.route($panel.'.denda.kwitansi', $r->id).'" target="_blank" class="btn btn-outline-primary btn-xs">'
                        .'<i class="fas fa-file-pdf"></i> Kwitansi</a>';
                })
                ->rawColumns(['status_denda', 'aksi'])
                ->make(true);
        }

        return view('staff.denda.index', [
            'totalBelum' => PinjamDetail::where('status_denda', 'belum_bayar')->sum('denda'),
            'totalLunas' => PinjamDetail::where('status_denda', 'lunas')->sum('denda'),
        ]);
    }

    public function lunas(PinjamDetail $unit)
    {
        if ($unit->status_denda !== 'belum_bayar') {
            return back()->with('error', 'Denda ini tidak berstatus belum dibayar.');
        }

        $unit->update([
            'status_denda' => 'lunas',
            'diterima_oleh_id' => Auth::id(),
            'tgl_diterima'     => now(),
        ]);

        $unit->loadMissing('alat', 'pinjam.user');

        AktivitasLog::catat(
            'denda.lunas',
            'Denda Rp '.number_format($unit->denda, 0, ',', '.')." dari {$unit->pinjam->user->name} ({$unit->alat->nama_alat}, {$unit->pinjam->no_pinjam}) dicatat lunas.",
            $unit
        );

        return back()->with('success', 'Denda Rp '.number_format($unit->denda, 0, ',', '.').' dicatat lunas.');
    }

    public function kwitansi(PinjamDetail $unit)
    {
        abort_unless($unit->status_denda === 'lunas', 404);

        $unit->load('pinjam.user', 'alat', 'penerima');

        $nomor = 'KW'.$unit->tgl_diterima->format('ymd').'-'.str_pad((string) $unit->id, 5, '0', STR_PAD_LEFT);

        return Pdf::loadView('staff.denda.kwitansi', [
                'unit'   => $unit,
                'klinik' => Setting::klinik(),
                'nomor'  => $nomor,
            ])
            ->setPaper('a5', 'landscape')
            ->stream('kwitansi-'.$nomor.'.pdf');
    }
}