<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Staff;
use App\Http\Controllers\Warga;
use Illuminate\Support\Facades\Route;

// ------------------------------------------------------------- Public catalog
Route::get('/', [CatalogController::class, 'index'])->name('katalog');
Route::get('/alat/{alat}', [CatalogController::class, 'show'])->name('katalog.show');

// ------------------------------------------------------------ Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/daftar', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.process');

    // A guest who clicks "order" is sent to login and returned afterwards
    Route::get('/masuk-untuk-memesan', function () {
        session(['url.intended' => url()->previous()]);

        return redirect()->route('login')
            ->with('info', 'Silakan masuk atau daftar terlebih dahulu untuk melakukan pemesanan.');
    })->name('pesan.login');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ---------------------------------------------------------------- Admin panel
Route::middleware(['auth', 'isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
        Route::get('/ganti-password', [ProfileController::class, 'editPassword'])->name('password');
        Route::put('/ganti-password', [ProfileController::class, 'updatePassword'])->name('password.update');

        Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('pengaturan');
        Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('pengaturan.update');

        // PDF and Excel downloads for the admin list pages
        Route::get('ekspor/{set}', [Admin\EksporController::class, 'unduh'])
            ->whereIn('set', array_keys(\App\Services\EksporService::SET))
            ->name('ekspor');

        // Activity log: Admin only (iteration 7)
        Route::get('log-aktivitas', [Admin\LogAktivitasController::class, 'index'])->name('log-aktivitas.index');

        Route::resource('kategori', Staff\KategoriController::class)->except('show');
        Route::resource('alat-kesehatan', Staff\AlatKesehatanController::class)
            ->parameters(['alat-kesehatan' => 'alat'])
            ->except('show');

        Route::post('pengguna/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])
            ->name('pengguna.reset-password');
        Route::resource('pengguna', Admin\UserController::class)
            ->parameters(['pengguna' => 'user'])
            ->except('show');
    });

// -------------------------------------------------------------- Petugas panel
Route::middleware(['auth', 'isPetugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [Petugas\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
        Route::get('/ganti-password', [ProfileController::class, 'editPassword'])->name('password');
        Route::put('/ganti-password', [ProfileController::class, 'updatePassword'])->name('password.update');

        Route::get('kategori', [Staff\KategoriController::class, 'index'])->name('kategori.index');

        Route::resource('alat-kesehatan', Staff\AlatKesehatanController::class)
            ->parameters(['alat-kesehatan' => 'alat'])
            ->only(['index', 'create', 'store', 'edit', 'update']);

        Route::get('warga', [Petugas\WargaController::class, 'index'])->name('warga.index');
        Route::post('warga/{user}/verifikasi', [Petugas\WargaController::class, 'verifikasi'])->name('warga.verifikasi');
        Route::post('warga/{user}/status', [Petugas\WargaController::class, 'status'])->name('warga.status');
        Route::post('warga/{user}/reset-password', [Petugas\WargaController::class, 'resetPassword'])->name('warga.reset-password');
    });

// --------------------------------------------------------------- Warga panel
Route::middleware(['auth', 'isWarga'])
    ->prefix('warga')
    ->name('warga.')
    ->group(function () {
        Route::get('/', fn () => view('warga.home'))->name('home');

        Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
        Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
        Route::get('/ganti-password', [ProfileController::class, 'editPassword'])->name('password');
        Route::put('/ganti-password', [ProfileController::class, 'updatePassword'])->name('password.update');

        Route::get('keranjang', [Warga\KeranjangController::class, 'index'])->name('keranjang');
        Route::post('keranjang', [Warga\KeranjangController::class, 'store'])->name('keranjang.store');
        Route::post('keranjang/selesai', [Warga\KeranjangController::class, 'checkout'])->name('keranjang.checkout');
        Route::put('keranjang/{temp}', [Warga\KeranjangController::class, 'update'])->name('keranjang.update');
        Route::delete('keranjang/{temp}', [Warga\KeranjangController::class, 'destroy'])->name('keranjang.destroy');

        Route::get('pemesanan', [Warga\PemesananController::class, 'index'])->name('pemesanan.index');
        Route::post('pemesanan/{booking}/batal', [Warga\PemesananController::class, 'batal'])->name('pemesanan.batal');
        Route::get('pemesanan/{booking}/bukti', [Warga\PemesananController::class, 'bukti'])->name('pemesanan.bukti');

        Route::get('pinjaman', [Warga\PinjamController::class, 'index'])->name('pinjaman');
        Route::post('pinjaman/{unit}/perpanjang', [Warga\PerpanjanganController::class, 'store'])->name('pinjaman.perpanjang');

        // Feedback (iteration 6): form for a returned unit, and the shared submit action (10 per minute)
        Route::get('masukan/baru', [Warga\MasukanController::class, 'create'])->name('masukan.create');
        Route::post('masukan', [Warga\MasukanController::class, 'store'])
            ->middleware('throttle:masukan')
            ->name('masukan.store');
    });

    // Staff screens shared by Admin and Petugas (identical permissions)
$layananStaff = function () {
    Route::get('pemesanan', [Staff\PemesananController::class, 'index'])->name('pemesanan.index');
    Route::get('pemesanan/{booking}/ambil', [Staff\PemesananController::class, 'ambilForm'])->name('pemesanan.ambil');
    Route::post('pemesanan/{booking}/ambil', [Staff\PemesananController::class, 'ambil'])->name('pemesanan.ambil.proses');
    Route::post('pemesanan/{booking}/batal', [Staff\PemesananController::class, 'batal'])->name('pemesanan.batal');

    Route::get('pinjam', [Staff\PinjamController::class, 'index'])->name('pinjam.index');
    Route::get('pinjam/riwayat', [Staff\PinjamController::class, 'riwayat'])->name('pinjam.riwayat');
    Route::get('pinjam/{unit}/kembali', [Staff\PinjamController::class, 'kembaliForm'])->name('pinjam.kembali');
    Route::post('pinjam/{unit}/kembali', [Staff\PinjamController::class, 'kembali'])->name('pinjam.kembali.proses');

    Route::get('tahanan', [Staff\TahananController::class, 'index'])->name('tahanan.index');
    Route::post('tahanan/{alat}/lepas', [Staff\TahananController::class, 'lepas'])->name('tahanan.lepas');

    Route::get('langsung', [Staff\LangsungController::class, 'create'])->name('langsung');
    Route::post('langsung', [Staff\LangsungController::class, 'store'])->name('langsung.simpan');

    Route::get('perpanjangan', [Staff\PerpanjanganController::class, 'index'])->name('perpanjangan.index');
    Route::post('perpanjangan/{unit}', [Staff\PerpanjanganController::class, 'putuskan'])->name('perpanjangan.putuskan');

    Route::get('denda', [Staff\DendaController::class, 'index'])->name('denda.index');
    Route::post('denda/{unit}/lunas', [Staff\DendaController::class, 'lunas'])->name('denda.lunas');
    Route::get('denda/{unit}/kwitansi', [Staff\DendaController::class, 'kwitansi'])->name('denda.kwitansi');

    // Feedback inbox and equipment performance (iteration 6)
    Route::get('masukan', [Staff\MasukanController::class, 'index'])->name('masukan.index');
    Route::get('masukan/{masukan}', [Staff\MasukanController::class, 'show'])->name('masukan.show');
    Route::put('masukan/{masukan}', [Staff\MasukanController::class, 'update'])->name('masukan.update');
    Route::post('masukan/{masukan}/tahan', [Staff\MasukanController::class, 'tahan'])->name('masukan.tahan');
    Route::get('performa-alat', [Staff\PerformaController::class, 'index'])->name('performa.index');

    // Due and overdue list, and reports as screen, PDF and Excel (iteration 7)
    Route::get('jatuh-tempo', [Staff\JatuhTempoController::class, 'index'])->name('jatuh-tempo.index');
    Route::get('laporan/{jenis}', [Staff\LaporanController::class, 'tampil'])
        ->whereIn('jenis', ['peminjaman', 'denda', 'penggunaan'])
        ->name('laporan');
};

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group($layananStaff);
Route::middleware(['auth', 'isPetugas'])->prefix('petugas')->name('petugas.')->group($layananStaff);