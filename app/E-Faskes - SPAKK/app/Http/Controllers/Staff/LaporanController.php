<?php

namespace App\Http\Controllers\Staff;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class LaporanController extends Controller
{
    public function tampil(Request $request, string $jenis, LaporanService $layanan)
    {
        abort_unless(isset(LaporanService::JENIS[$jenis]), 404);

        $dari = $this->tanggal($request->input('dari')) ?? now()->startOfMonth();
        $sampai = $this->tanggal($request->input('sampai')) ?? now()->endOfMonth();

        if ($sampai->lt($dari)) {
            return back()->withInput()->with('error', 'Tanggal akhir tidak boleh sebelum tanggal awal.');
        }

        $status = in_array($request->input('status'), ['Pinjam', 'Kembali'], true) ? $request->input('status') : 'semua';

        $laporan = $layanan->bangun($jenis, $dari, $sampai, $status);
        $format = $request->input('format');

        if ($format === 'pdf' || $format === 'xlsx') {
            $nama = 'laporan-'.$jenis.'-'.$dari->format('Ymd').'-'.$sampai->format('Ymd');

            if ($format === 'xlsx') {
                return Excel::download(new LaporanExport($laporan), $nama.'.xlsx');
            }

            return Pdf::loadView('staff.laporan.pdf', [
                    'laporan'      => $laporan,
                    'klinik'       => Setting::klinik(),
                    'dicetakOleh'  => Auth::user()->name,
                ])
                ->setPaper('a4', 'landscape')
                ->download($nama.'.pdf');
        }

        return view('staff.laporan.tampil', [
            'laporan' => $laporan,
            'jenis'   => $jenis,
            'dari'    => $dari->toDateString(),
            'sampai'  => $sampai->toDateString(),
            'status'  => $status,
        ]);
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
