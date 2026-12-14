<?php

namespace App\Providers;

use App\Models\Masukan;
use App\Models\PinjamDetail;
use App\Models\Setting;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.public', function ($view) {
            $view->with('klinik', Setting::klinik());

            $user = auth()->user();

            if ($user && $user->isWarga()) {
                $view->with('jumlahKeranjang', $user->keranjang()->count())
                     ->with('jumlahPemesanan', $user->bookings()->count())
                     ->with('jumlahPinjam', $user->jumlahDipinjam());
            }
        });

        // The warga's own counters on the home page
        View::composer('warga.home', function ($view) {
            $user = auth()->user();
            $hari = Setting::angka('jatuh_tempo_segera_hari', 2);

            $view->with([
                'jumlahKeranjang' => $user->keranjang()->count(),
                'jumlahPemesanan' => $user->bookings()->count(),
                'jumlahPinjam'    => $user->jumlahDipinjam(),
                'jumlahSegera'    => PinjamDetail::where('status', 'Pinjam')
                    ->where('jatuh_tempo', '<=', now()->addDays($hari))
                    ->whereHas('pinjam', fn ($q) => $q->where('user_id', $user->id))
                    ->count(),
            ]);
        });

        // Number of new feedback items, for the staff menu badge
        View::composer(['layouts.admin', 'layouts.petugas'], function ($view) {
            $view->with('jumlahMasukanBaru', Masukan::where('status', 'Baru')->count());
        });

        // Feedback is limited to 10 submissions per minute per user (decision D29)
        RateLimiter::for('masukan', function (Request $request) {
            return Limit::perMinute(10)
                ->by((string) ($request->user()?->id ?: $request->ip()))
                ->response(fn () => back()->withInput()->with(
                    'error',
                    'Terlalu banyak pengiriman masukan. Tunggu sekitar satu menit, lalu coba lagi.'
                ));
        });

        // The shared staff screens work out their panel prefix (admin or petugas) from the user
        View::composer('staff.*', function ($view) {
            $view->with('panel', auth()->user()->panel());
        });
    }
}