<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use App\Models\User;
use App\Services\AktivitasLog;
use App\Services\BookingService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LangsungController extends Controller
{
    public function create()
    {
        return view('staff.langsung.form', [
            'wargas' => User::where('role_id', User::ROLE_WARGA)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name', 'telepon']),
            'alats'  => AlatKesehatan::with('kategori')->where('stok', '>', 0)->orderBy('nama_alat')->get(),
        ]);
    }

    public function store(Request $request, BookingService $service)
    {
        $baru = $request->input('mode') === 'baru';

        $rules = [
            'mode'     => ['required', Rule::in(['ada', 'baru'])],
            'jumlah'   => ['required', 'array'],
            'jumlah.*' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];

        if ($baru) {
            $rules += [
                'name'    => ['required', 'string', 'max:255'],
                'telepon' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
                'alamat'  => ['required', 'string', 'max:500'],
                'rt'      => ['nullable', 'regex:/^[0-9]{1,3}$/'],
                'rw'      => ['nullable', 'regex:/^[0-9]{1,3}$/'],
                'email'   => ['nullable', 'email', 'max:255', 'unique:users,email'],
            ];
        } else {
            $rules['warga_id'] = ['required', Rule::exists('users', 'id')->where('role_id', User::ROLE_WARGA)];
        }

        $data = $request->validate($rules, [], [
            'warga_id' => 'Warga',
            'jumlah.*' => 'Jumlah',
            'name'     => 'Nama',
        ]);

        // alat_id => quantity, only the ones above zero
        $pilihan = collect($data['jumlah'])
            ->filter(fn ($j) => (int) $j > 0)
            ->map(fn ($j) => (int) $j)
            ->all();

        if (empty($pilihan)) {
            return back()->withInput()->withErrors(['jumlah' => 'Pilih minimal satu alat dengan jumlah lebih dari 0.']);
        }

        $panel = Auth::user()->panel();
        $passwordSementara = null;

        try {
            [$booking, $warga] = DB::transaction(function () use ($data, $baru, $pilihan, $service, &$passwordSementara) {
                if ($baru) {
                    $passwordSementara = Str::password(10, symbols: false);

                    $warga = User::create([
                        'name'      => $data['name'],
                        'email'     => $data['email'] ?? null,
                        'telepon'   => $data['telepon'],
                        'alamat'    => $data['alamat'],
                        'rt'        => $data['rt'] ?? null,
                        'rw'        => $data['rw'] ?? null,
                        'password'  => $passwordSementara,
                        'role_id'   => User::ROLE_WARGA,
                        'is_active' => true,
                    ]);

                    AktivitasLog::catat('akun.dibuat', "Akun warga {$warga->name} didaftarkan petugas saat peminjaman langsung.", $warga);
                } else {
                    $warga = User::findOrFail($data['warga_id']);
                }

                return [$service->buatLangsung($warga, $pilihan), $warga];
            });
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $pesan = "Pemesanan {$booking->no_booking} dibuat untuk {$warga->name}. Lengkapi data pengambilan di bawah.";

        if ($passwordSementara) {
            $pesan .= " Akun warga baru dibuat; password sementara: {$passwordSementara}.";
        }

        return redirect()->route($panel.'.pemesanan.ambil', $booking->id)->with('success', $pesan);
    }
}