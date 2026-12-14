<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\PinjamDetail;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PerpanjanganController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            return DataTables::of(
                    PinjamDetail::with(['pinjam.user', 'alat'])
                        ->where('status', 'Pinjam')
                        ->where('perpanjangan_status', 'diajukan')
                )
                ->addIndexColumn()
                ->addColumn('no_pinjam', fn ($r) => e($r->pinjam->no_pinjam))
                ->addColumn('warga', fn ($r) => e($r->pinjam->user->name))
                ->addColumn('nama_alat', fn ($r) => e($r->alat->nama_alat.($r->no_seri ? ' ('.$r->no_seri.')' : '')))
                ->editColumn('jatuh_tempo', fn ($r) => $r->jatuh_tempo->translatedFormat('d M Y H:i'))
                ->editColumn('perpanjangan_hari', fn ($r) => '+'.$r->perpanjangan_hari.' hari')
                ->editColumn('perpanjangan_alasan', fn ($r) => e($r->perpanjangan_alasan ?: '-'))
                ->addColumn('aksi', function ($r) use ($panel) {
                    $url = route($panel.'.perpanjangan.putuskan', $r->id);

                    return '<form action="'.$url.'" method="POST" class="d-inline">'.csrf_field()
                        .'<input type="hidden" name="keputusan" value="setuju">'
                        .'<button type="submit" class="btn btn-success btn-xs"><i class="fas fa-check"></i> Setujui</button></form> '
                        .'<form action="'.$url.'" method="POST" class="d-inline" onsubmit="return confirm(\'Tolak permintaan perpanjangan ini?\')">'.csrf_field()
                        .'<input type="hidden" name="keputusan" value="tolak">'
                        .'<button type="submit" class="btn btn-outline-danger btn-xs"><i class="fas fa-times"></i> Tolak</button></form>';
                })
                ->rawColumns(['aksi'])
                ->make(true);
        }

        return view('staff.perpanjangan.index');
    }

    public function putuskan(Request $request, PinjamDetail $unit)
    {
        $data = $request->validate([
            'keputusan' => ['required', Rule::in(['setuju', 'tolak'])],
        ]);

        return DB::transaction(function () use ($unit, $data) {
            $unit = PinjamDetail::lockForUpdate()->find($unit->id);

            if ($unit->status !== 'Pinjam' || $unit->perpanjangan_status !== 'diajukan') {
                return back()->with('error', 'Permintaan ini sudah diputuskan atau unitnya sudah dikembalikan.');
            }

            $unit->loadMissing('alat', 'pinjam.user');
            $nama = $unit->alat->nama_alat.' ('.$unit->pinjam->no_pinjam.', '.$unit->pinjam->user->name.')';

            if ($data['keputusan'] === 'setuju') {
                $unit->update([
                    'jatuh_tempo'              => $unit->jatuh_tempo->copy()->addDays($unit->perpanjangan_hari),
                    'durasi_hari'              => $unit->durasi_hari + $unit->perpanjangan_hari,
                    'perpanjangan_status'      => 'disetujui',
                    'perpanjangan_oleh_id'     => Auth::id(),
                    'perpanjangan_tgl_putusan' => now(),
                ]);

                AktivitasLog::catat(
                    'perpanjangan.setuju',
                    "Perpanjangan {$unit->perpanjangan_hari} hari untuk {$nama} disetujui; jatuh tempo baru ".$unit->jatuh_tempo->format('d/m/Y H:i').'.',
                    $unit
                );

                return back()->with('success', 'Perpanjangan disetujui; jatuh tempo bergeser '.$unit->perpanjangan_hari.' hari.');
            }

            $unit->update([
                'perpanjangan_status'      => 'ditolak',
                'perpanjangan_oleh_id'     => Auth::id(),
                'perpanjangan_tgl_putusan' => now(),
            ]);

            AktivitasLog::catat('perpanjangan.tolak', "Perpanjangan {$unit->perpanjangan_hari} hari untuk {$nama} ditolak.", $unit);

            return back()->with('success', 'Perpanjangan ditolak.');
        });
    }
}