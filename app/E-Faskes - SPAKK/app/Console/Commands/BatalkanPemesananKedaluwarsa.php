<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Console\Command;

class BatalkanPemesananKedaluwarsa extends Command
{
    protected $signature = 'pemesanan:batalkan-kedaluwarsa';

    protected $description = 'Batalkan pemesanan yang sudah melewati batas pengambilan dan kembalikan stoknya';

    public function handle(BookingService $layanan): int
    {
        $jumlah = 0;

        Booking::where('batas_ambil', '<', now())
            ->orderBy('id')
            ->get()
            ->each(function (Booking $booking) use ($layanan, &$jumlah) {
                // false means someone picked it up or cancelled it a moment ago
                if ($layanan->batalkan($booking, otomatis: true)) {
                    $jumlah++;
                }
            });

        $this->info("{$jumlah} pemesanan kedaluwarsa dibatalkan.");

        return self::SUCCESS;
    }
}
