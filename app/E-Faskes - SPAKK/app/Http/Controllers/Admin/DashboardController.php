<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\Masukan;
use App\Models\User;
use App\Models\Booking;
use App\Models\PinjamDetail;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalAlat'  => AlatKesehatan::count(),
            'totalWarga' => User::where('role_id', User::ROLE_WARGA)->count(),
            'totalPemesanan' => Booking::count(),
            'totalDipinjam' => PinjamDetail::where('status', 'Pinjam')->count(),
            'masukanBaru' => Masukan::where('status', 'Baru')->count(),
            'segeraJatuhTempo' => PinjamDetail::segeraJatuhTempo()->count(),
            'lewatJatuhTempo' => PinjamDetail::lewatJatuhTempo()->count(),
        ]);
    }
}
