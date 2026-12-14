<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class TahananController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            return DataTables::of(AlatKesehatan::with('kategori')->where('ditahan', '>', 0))
                ->addIndexColumn()
                ->addColumn('kategori', fn ($row) => e($row->kategori->nama_kategori))
                ->addColumn('aksi', fn ($row) => '<form action="'.route($panel.'.tahanan.lepas', $row->id).'" method="POST" class="form-inline">'
                    .csrf_field()
                    .'<input type="number" name="jumlah" min="1" max="'.$row->ditahan.'" value="1" class="form-control form-control-sm mr-1" style="width:70px">'
                    .'<button type="submit" class="btn btn-success btn-xs"><i class="fas fa-undo"></i> Kembalikan ke stok</button></form>')
                ->rawColumns(['aksi'])
                ->make(true);
        }

        return view('staff.tahanan.index');
    }

    public function lepas(Request $request, AlatKesehatan $alat)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ], [], ['jumlah' => 'Jumlah']);

        return DB::transaction(function () use ($alat, $data) {
            $alat = AlatKesehatan::lockForUpdate()->find($alat->id);

            if ($data['jumlah'] > $alat->ditahan) {
                return back()->with('error', "Hanya {$alat->ditahan} unit {$alat->nama_alat} yang ditahan.");
            }

            $alat->ditahan -= $data['jumlah'];
            $alat->stok += $data['jumlah'];
            $alat->save();

            AktivitasLog::catat(
                'stok.lepas',
                "{$data['jumlah']} unit {$alat->nama_alat} dilepas dari tahanan dan dikembalikan ke stok.",
                $alat,
                ['jumlah' => (int) $data['jumlah']]
            );

            return back()->with('success', "{$data['jumlah']} unit {$alat->nama_alat} dikembalikan ke stok.");
        });
    }
}