<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Database\QueryException;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    private function roles(): array
    {
        return [User::ROLE_ADMIN, User::ROLE_PETUGAS, User::ROLE_WARGA];
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            return DataTables::of(User::query())
                ->addIndexColumn()
                ->editColumn('name', fn ($row) => '<img src="'.e($row->foto_url).'" alt="" class="img-circle foto-25 mr-2">'.e($row->name))
                ->addColumn('peran', fn ($row) => $row->peran)
                ->addColumn('status', fn ($row) => $row->is_active
                    ? '<span class="badge badge-success">Aktif</span>'
                    : '<span class="badge badge-secondary">Nonaktif</span>')
                ->addColumn('verifikasi', function ($row) {
                    if (! $row->isWarga()) {
                        return '–';
                    }

                    return $row->isTerverifikasi()
                        ? '<span class="badge badge-success">Terverifikasi</span>'
                        : '<span class="badge badge-warning">Belum</span>';
                })
                ->addColumn('aksi', fn ($row) => view('partials.aksi', [
                    'editUrl'   => route('admin.pengguna.edit', $row->id),
                    'resetUrl'  => route('admin.pengguna.reset-password', $row->id),
                    'deleteUrl' => $row->is(Auth::user()) ? null : route('admin.pengguna.destroy', $row->id),
                ])->render())
                ->rawColumns(['name', 'status', 'verifikasi', 'aksi'])
                ->make(true);
        }

        return view('admin.pengguna.index');
    }

    public function create()
    {
        return view('admin.pengguna.form', ['user' => new User()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:users,email'],
            'alamat'        => ['nullable', 'string', 'max:500'],
            'role_id'       => ['required', Rule::in($this->roles())],
            'is_active'     => ['required', 'boolean'],
            'terverifikasi' => ['nullable', 'boolean'],
            'password'      => ['required', Password::min(8)],
        ]);

        $verifikasi = $this->dataVerifikasi($request, (int) $data['role_id']);

        $baru = User::create(Arr::except($data, ['terverifikasi']) + $verifikasi);

        AktivitasLog::catat('akun.dibuat', "Pengguna {$baru->name} dibuat dengan peran {$baru->peran}.", $baru);

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'alamat'        => ['nullable', 'string', 'max:500'],
            'role_id'       => ['required', Rule::in($this->roles())],
            'is_active'     => ['required', 'boolean'],
            'terverifikasi' => ['nullable', 'boolean'],
            'password'      => ['nullable', Password::min(8)],
        ]);

        // An admin may not demote or deactivate their own account
        if ($user->is(Auth::user()) && ((int) $data['role_id'] !== $user->role_id || ! $data['is_active'])) {
            return back()->withInput()->with('error', 'Anda tidak dapat mengubah peran atau menonaktifkan akun Anda sendiri.');
        }

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $verifikasi = $this->dataVerifikasi($request, (int) $data['role_id'], $user);

        $ringkas = fn (User $u) => [
            'Nama'   => $u->name,
            'Email'  => $u->email,
            'Peran'  => $u->peran,
            'Status' => $u->is_active ? 'aktif' : 'nonaktif',
        ];

        $sebelum = $ringkas($user);
        $passwordDiganti = isset($data['password']);

        $user->update(Arr::except($data, ['terverifikasi']) + $verifikasi);
        $user->refresh();

        $perubahan = AktivitasLog::selisih($sebelum, $ringkas($user));

        if ($perubahan !== '') {
            AktivitasLog::catat('akun.ubah', "Akun {$user->name} diubah. {$perubahan}.", $user);
        }

        if ($passwordDiganti) {
            AktivitasLog::catat('akun.ganti_password', "Password {$user->name} diganti oleh Admin.", $user);
        }

        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
    if ($user->is(Auth::user())) {
        return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
    }

    try {
        $user->delete();
    } catch (QueryException $e) {
        return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki pemesanan atau riwayat peminjaman.');
    }

    if ($user->foto) {
        Storage::disk('public')->delete($user->foto);
    }

    AktivitasLog::catat('akun.hapus', "Pengguna {$user->name} ({$user->peran}) dihapus.", $user);

    return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function resetPassword(User $user)
    {
        $baru = Str::password(10, symbols: false);
        $user->update(['password' => $baru]);

        AktivitasLog::catat('akun.reset_password', "Password {$user->name} direset oleh Admin.", $user);

        return back()->with(
            'success',
            "Password {$user->name} direset menjadi: {$baru} (catat sekarang, tidak akan ditampilkan lagi)."
        );
    }

    // Only warga can be verified. An already verified warga keeps who and when.
    private function dataVerifikasi(Request $request, int $roleId, ?User $user = null): array
    {
        if ($roleId !== User::ROLE_WARGA || ! $request->boolean('terverifikasi')) {
            return ['terverifikasi_pada' => null, 'diverifikasi_oleh' => null];
        }

        if ($user?->isTerverifikasi()) {
            return [];
        }

        return ['terverifikasi_pada' => now(), 'diverifikasi_oleh' => Auth::id()];
    }
}