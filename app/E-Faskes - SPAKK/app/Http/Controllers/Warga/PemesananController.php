<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Setting;
use App\Services\BookingService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function index()
    {
        $bookings = Auth::user()->bookings()
            ->with('detail.alat')
            ->orderByDesc('tgl_booking')
            ->get();

        return view('warga.pemesanan.index', compact('bookings'));
    }

    public function batal(Booking $booking, BookingService $service)
    {
        $this->pastikanMilik($booking);

        $service->batalkan($booking);

        return redirect()->route('warga.pemesanan.index')
            ->with('success', "Pemesanan {$booking->no_booking} dibatalkan dan stok dikembalikan.");
    }

    public function bukti(Booking $booking)
    {
        $this->pastikanMilik($booking);

        $booking->load('detail.alat.kategori', 'user');

        return Pdf::loadView('warga.pemesanan.bukti', [
                'booking' => $booking,
                'klinik'  => Setting::klinik(),
            ])
            ->setPaper('a5')
            ->stream('bukti-'.$booking->no_booking.'.pdf');
    }

    // A warga can only touch their own pemesanan; others look like they do not exist
    private function pastikanMilik(Booking $booking): void
    {
        abort_unless($booking->user_id === Auth::id(), 404);
    }
}