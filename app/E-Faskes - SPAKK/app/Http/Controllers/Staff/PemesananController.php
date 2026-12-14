<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PinjamDetail;
use App\Models\Setting;
use App\Services\BookingService;
use App\Services\PinjamService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $panel = Auth::user()->panel();

            return DataTables::of(Booking::with(['user', 'detail.alat']))
                ->addIndexColumn()
                ->addColumn('warga', fn ($row) => e($row->user->name))
                ->filterColumn('warga', fn ($q, $kw) => $q->whereHas('user', fn ($u) => $u->where('name', 'like', "%{$kw}%")))
                ->addColumn('telepon', fn ($row) => e($row->user->telepon ?: '-'))
                ->addColumn('verifikasi', fn ($row) => $row->user->isTerverifikasi()
                    ? '<span class="badge badge-success">Terverifikasi</span>'
                    : '<span class="badge badge-warning">Belum</span>')
                ->addColumn('alat', fn ($row) => e($row->detail->map(fn ($d) => $d->alat->nama_alat.' x'.$d->jumlah)->implode(', ')))
                ->editColumn('batas_ambil', fn ($row) => $row->batas_ambil->translatedFormat('d M Y H:i'))
                ->addColumn('status', fn ($row) => $row->lewatBatas()
                    ? '<span class="badge badge-danger">Melewati batas</span>'
                    : '<span class="badge badge-success">Aktif</span>')
                ->addColumn('aksi', fn ($row) => '<a href="'.route($panel.'.pemesanan.ambil', $row->id).'" class="btn btn-success btn-xs" title="Proses pengambilan"><i class="fas fa-hand-holding-medical"></i> Ambil</a> '
                    .'<form action="'.route($panel.'.pemesanan.batal', $row->id).'" method="POST" class="d-inline" onsubmit="return confirm(\'Batalkan pemesanan ini? Stok akan dikembalikan.\')">'
                    .csrf_field()
                    .'<button type="submit" class="btn btn-outline-danger btn-xs" title="Batalkan"><i class="fas fa-times"></i></button></form>')
                ->rawColumns(['verifikasi', 'status', 'aksi'])
                ->make(true);
        }

        return view('staff.pemesanan.index');
    }

    public function ambilForm(Booking $booking)
    {
        $booking->load('user', 'detail.alat');

        return view('staff.pemesanan.ambil', [
            'booking'       => $booking,
            'durasiDefault' => Setting::angka('durasi_default_hari', 7),
        ]);
    }

    public function ambil(Request $request, Booking $booking, PinjamService $service)
    {
        $booking->load('user', 'detail.alat');

        $rules = [];
        $labels = [];

        foreach ($booking->detail as $d) {
            $id = $d->alat_id;
            $nama = $d->alat->nama_alat;

            $rules["durasi.$id"] = ['required', 'integer', 'min:1', 'max:3650'];
            $labels["durasi.$id"] = "Lama peminjaman {$nama}";

            for ($i = 0; $i < $d->jumlah; $i++) {
                $no = $i + 1;

                $rules["unit.$id.$i.no_seri"] = ['nullable', 'string', 'max:64'];
                $rules["unit.$id.$i.kondisi"] = ['required', Rule::in(array_keys(PinjamDetail::KONDISI_PINJAM))];
                $rules["unit.$id.$i.catatan"] = ['nullable', 'string', 'max:500'];

                $labels["unit.$id.$i.no_seri"] = "Nomor seri {$nama} #{$no}";
                $labels["unit.$id.$i.kondisi"] = "Kondisi {$nama} #{$no}";
                $labels["unit.$id.$i.catatan"] = "Catatan {$nama} #{$no}";
            }
        }

        // An unverified warga must be verified at the first pickup
        if (! $booking->user->isTerverifikasi()) {
            $rules['verifikasi'] = ['accepted'];
        }

        $data = $request->validate(
            $rules,
            ['verifikasi.accepted' => 'Konfirmasi pemeriksaan identitas terlebih dahulu.'],
            $labels
        );

        $panel = Auth::user()->panel();

        try {
            $pinjam = $service->ambil($booking, Auth::user(), $data);
        } catch (DomainException $e) {
            return redirect()->route($panel.'.pemesanan.index')->with('error', $e->getMessage());
        }

        return redirect()->route($panel.'.pinjam.index')
            ->with('success', "Peminjaman {$pinjam->no_pinjam} dicatat untuk {$booking->user->name}.");
    }

    public function batal(Booking $booking, BookingService $service)
    {
        $service->batalkan($booking);

        return back()->with('success', "Pemesanan {$booking->no_booking} dibatalkan dan stok dikembalikan.");
    }
}