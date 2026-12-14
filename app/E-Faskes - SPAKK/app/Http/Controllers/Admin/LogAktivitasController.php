<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = LogAktivitas::query()
                ->when(isset(LogAktivitas::GRUP[$request->input('grup')]),
                    fn ($q) => $q->where('aksi', 'like', $request->input('grup').'.%'))
                ->when($dari = $this->tanggal($request->input('dari')),
                    fn ($q) => $q->where('created_at', '>=', $dari->startOfDay()))
                ->when($sampai = $this->tanggal($request->input('sampai')),
                    fn ($q) => $q->where('created_at', '<=', $sampai->endOfDay()));

            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('created_at', fn ($r) => $r->created_at->translatedFormat('d M Y H:i:s'))
                ->editColumn('pelaku', fn ($r) => e($r->pelaku))
                ->addColumn('aksi_label', fn ($r) => '<span class="badge badge-secondary">'.e($r->aksi_label).'</span>')
                ->editColumn('deskripsi', fn ($r) => e($r->deskripsi))
                ->editColumn('ip_address', fn ($r) => e($r->ip_address ?: '-'))
                ->rawColumns(['aksi_label'])
                ->make(true);
        }

        return view('admin.log.index');
    }

    private function tanggal(?string $nilai): ?Carbon
    {
        if (blank($nilai)) {
            return null;
        }

        try {
            return Carbon::parse($nilai);
        } catch (Throwable) {
            return null;
        }
    }
}
