<?php

namespace App\Http\Controllers;

use App\Services\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        return view('profil.show', ['user' => $user, 'panel' => $user->panel()]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

    $data = $request->validate([
        'name'    => ['required', 'string', 'max:255'],
        'email'   => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        'alamat'  => ['nullable', 'string', 'max:500'],
        'telepon' => ['nullable', 'regex:/^[0-9+\-\s]{8,20}$/'],
        'rt'      => ['nullable', 'regex:/^[0-9]{1,3}$/'],
        'rw'      => ['nullable', 'regex:/^[0-9]{1,3}$/'],
        'foto'    => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
    ]);

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('foto_profil', 'public');
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function editPassword()
    {
        return view('profil.password', ['panel' => Auth::user()->panel()]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'confirmed', Password::min(8)],
        ]);

        Auth::user()->update(['password' => $request->password]);

        AktivitasLog::catat('akun.ganti_password', 'Password diganti oleh pemilik akun.', Auth::user());

        return back()->with('success', 'Password berhasil diganti.');
    }
}