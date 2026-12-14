<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class WargaController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(User::where('role_id', User::ROLE_WARGA))
                ->addIndexColumn()
                ->editColumn('name', fn ($row) => '<img src="'.e($row->foto_url).'" alt="" class="img-circle foto-25 mr-2">'.e($row->name))
                ->addColumn('status', fn ($row) => $row->is_active
                    ? '<span class="badge badge-success">Aktif</span>'
                    : '<span class="badge badge-secondary">Nonaktif</span>')
                ->addColumn('verifikasi', fn ($row) => $row->isTerverifikasi()
                    ? '<span class="badge badge-success">Terverifikasi</span>'
                    : '<span class="badge badge-warning">Belum</span>')
                ->addColumn('aksi', fn ($row) => view('petugas.warga._aksi', ['user' => $row])->render())
                ->rawColumns(['name', 'status', 'verifikasi', 'aksi'])
                ->make(true);
        }

        return view('petugas.warga.index');
    }

    public function verifikasi(User $user)
    {
        $this->pastikanWarga($user);

        if ($user->isTerverifikasi()) {
            $user->update(['terverifikasi_pada' => null, 'diverifikasi_oleh' => null]);

            AktivitasLog::catat('akun.verifikasi', "Verifikasi warga {$user->name} dicabut.", $user);

            return back()->with('success', "Verifikasi {$user->name} dicabut.");
        }

        $user->update(['terverifikasi_pada' => now(), 'diverifikasi_oleh' => Auth::id()]);

        AktivitasLog::catat('akun.verifikasi', "Warga {$user->name} ditandai terverifikasi.", $user);

        return back()->with('success', "{$user->name} ditandai terverifikasi.");
    }

    public function status(User $user)
    {
        $this->pastikanWarga($user);

        $user->update(['is_active' => ! $user->is_active]);

        AktivitasLog::catat('akun.status', 'Akun warga '.$user->name.($user->is_active ? ' diaktifkan.' : ' dinonaktifkan.'), $user);

        return back()->with('success', $user->is_active
            ? "Akun {$user->name} diaktifkan."
            : "Akun {$user->name} dinonaktifkan.");
    }

    public function resetPassword(User $user)
    {
        $this->pastikanWarga($user);

        $baru = Str::password(10, symbols: false);
        $user->update(['password' => $baru]);

        AktivitasLog::catat('akun.reset_password', "Password warga {$user->name} direset oleh petugas.", $user);

        return back()->with(
            'success',
            "Password {$user->name} direset menjadi: {$baru} (catat sekarang, tidak akan ditampilkan lagi)."
        );
    }

    // Petugas may only manage warga accounts
    private function pastikanWarga(User $user): void
    {
        abort_unless($user->isWarga(), 404);
    }
}