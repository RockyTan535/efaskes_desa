<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\EksporService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

/**
 * PDF and Excel downloads for the admin list pages (route: admin.ekspor).
 * It reuses the report plumbing: LaporanExport for Excel and staff.laporan.pdf for PDF.
 */
class EksporController extends Controller
{
    public function unduh(Request $request, string $set, EksporService $layanan)
    {
        abort_unless(isset(EksporService::SET[$set]), 404);

        $format = $request->input('format');
        abort_unless(in_array($format, ['pdf', 'xlsx'], true), 404);

        $data = $layanan->bangun($set, $request);
        $nama = $set.'-'.now()->format('Ymd-His');

        if ($format === 'xlsx') {
            return Excel::download(new LaporanExport($data), $nama.'.xlsx');
        }

        return Pdf::loadView('staff.laporan.pdf', [
                'laporan'     => $data,
                'klinik'      => Setting::klinik(),
                'dicetakOleh' => Auth::user()->name,
            ])
            ->setPaper('a4', 'landscape')
            ->download($nama.'.pdf');
    }
}
