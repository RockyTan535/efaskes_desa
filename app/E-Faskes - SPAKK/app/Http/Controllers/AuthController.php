<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Inactive accounts (is_active = false) fail here too
        $success = Auth::attempt(
            $credentials + ['is_active' => true],
            $request->boolean('remember')
        );

        if (! $success) {
            return back()
                ->withErrors(['email' => 'Email atau password salah, atau akun tidak aktif.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Warga return to the page they came from, or the catalog
        if ($user->isWarga()) {
            return redirect()->intended(route('katalog'));
        }

        return redirect()->route($user->homeRoute());
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'telepon'  => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'alamat'   => ['required', 'string', 'max:500'],
            'rt'       => ['nullable', 'regex:/^[0-9]{1,3}$/'],
            'rw'       => ['nullable', 'regex:/^[0-9]{1,3}$/'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create($data + [
            'role_id'   => User::ROLE_WARGA,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('katalog')
            ->with('success', 'Pendaftaran berhasil. Selamat datang, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}