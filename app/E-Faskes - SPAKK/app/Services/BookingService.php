<?php

namespace App\Services;

use App\Models\AlatKesehatan;
use App\Models\Booking;
use App\Models\Setting;
use App\Models\Temp;
use App\Models\User;
use Carbon\Carbon;
use DomainException;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Turn the user's cart into a pemesanan and reserve the stock.
     * Throws DomainException with a user-facing message when it cannot.
     */
    public function buatDariKeranjang(User $user): Booking
    {
        return DB::transaction(function () use ($user) {
            $items = Temp::where('user_id', $user->id)->get();

            if ($items->isEmpty()) {
                throw new DomainException('Keranjang masih kosong.');
            }

            foreach ($items as $item) {
                if ($user->punyaPemesananAktifUntuk($item->alat_id)) {
                    $nama = AlatKesehatan::whereKey($item->alat_id)->value('nama_alat');

                    throw new DomainException("{$nama} sudah ada di pemesanan aktif Anda. Hapus dari keranjang atau batalkan pemesanan sebelumnya.");
                }
            }

            $batas = Setting::angka('batas_pemesanan', 3);
            if ($user->jenisTertahan() > $batas) {
                throw new DomainException("Jenis alat yang menunggu diambil melebihi batas {$batas}. Kurangi isi keranjang.");
            }

            $booking = $this->simpan($user, $items->map(fn ($i) => [
                'alat_id' => $i->alat_id,
                'jumlah'  => $i->jumlah,
            ])->all());

            Temp::where('user_id', $user->id)->delete();

            return $booking;
        }, 3);
    }

    /**
     * Walk-in: staff create a pemesanan on behalf of a warga.
     * $jumlahPerAlat is [alat_id => quantity]. The warga's own limit and
     * duplicate rule do not apply to a pemesanan made by staff.
     */
    public function buatLangsung(User $warga, array $jumlahPerAlat): Booking
    {
        $baris = [];

        foreach ($jumlahPerAlat as $alatId => $jumlah) {
            $baris[] = ['alat_id' => (int) $alatId, 'jumlah' => (int) $jumlah];
        }

        return DB::transaction(fn () => $this->simpan($warga, $baris), 3);
    }

    /**
     * Cancel a pemesanan and return its stock. Safe to call twice.
     */
    public function batalkan(Booking $booking, bool $otomatis = false): bool
    {
        return DB::transaction(function () use ($booking, $otomatis): bool {
            $booking = Booking::with('detail')->lockForUpdate()->find($booking->id);

            if (! $booking) {
                return false; // already cancelled or picked up
            }

            $alatList = AlatKesehatan::whereIn('id', $booking->detail->pluck('alat_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($booking->detail as $baris) {
                $alat = $alatList[$baris->alat_id];

                $alat->stok += $baris->jumlah;
                $alat->dibooking = max(0, $alat->dibooking - $baris->jumlah);
                $alat->save();
            }

            // The pemesanan row is deleted below, so the log is the only record that it existed
            $ringkasan = $booking->detail
                ->map(fn ($b) => $alatList[$b->alat_id]->nama_alat.' x'.$b->jumlah)
                ->implode(', ');
            $namaWarga = User::whereKey($booking->user_id)->value('name') ?? '-';

            AktivitasLog::catat(
                $otomatis ? 'pemesanan.kedaluwarsa' : 'pemesanan.batal',
                "Pemesanan {$booking->no_booking} milik {$namaWarga} ".($otomatis ? 'dibatalkan otomatis karena melewati batas pengambilan' : 'dibatalkan')
                    ." ({$ringkasan}). Stok dikembalikan.",
                $booking,
                ['no_booking' => $booking->no_booking, 'warga_id' => $booking->user_id]
            );

            $booking->delete(); // detail rows go with it

            return true;
        });
    }

    // Must run inside a transaction: locks the equipment rows, checks stock, reserves it
    private function simpan(User $user, array $baris): Booking
    {
        $alatList = AlatKesehatan::whereIn('id', array_column($baris, 'alat_id'))
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($baris as $b) {
            $alat = $alatList[$b['alat_id']] ?? throw new DomainException('Alat tidak ditemukan.');

            if ($b['jumlah'] > $alat->stok) {
                throw new DomainException(
                    "Stok {$alat->nama_alat} tidak mencukupi (tersedia {$alat->stok}). Ubah jumlahnya."
                );
            }
        }

        $sekarang = now();

        $booking = Booking::create([
            'no_booking'  => $this->nomorBaru($sekarang),
            'user_id'     => $user->id,
            'tgl_booking' => $sekarang,
            'batas_ambil' => $sekarang->copy()->addHours(Setting::angka('masa_ambil_jam', 24)),
        ]);

        foreach ($baris as $b) {
            $alat = $alatList[$b['alat_id']];

            $booking->detail()->create([
                'alat_id' => $alat->id,
                'jumlah'  => $b['jumlah'],
            ]);

            $alat->stok -= $b['jumlah'];
            $alat->dibooking += $b['jumlah'];
            $alat->save();
        }

        $ringkasan = collect($baris)
            ->map(fn ($b) => $alatList[$b['alat_id']]->nama_alat.' x'.$b['jumlah'])
            ->implode(', ');

        AktivitasLog::catat(
            'pemesanan.dibuat',
            "Pemesanan {$booking->no_booking} dibuat untuk {$user->name} ({$ringkasan}).",
            $booking,
            ['no_booking' => $booking->no_booking, 'warga_id' => $user->id]
        );

        return $booking;
    }

    // B + yymmdd + 3-digit sequence, generated under a lock; the column is also unique
    private function nomorBaru(Carbon $waktu): string
    {
        $awalan = 'B'.$waktu->format('ymd');

        $terakhir = Booking::where('no_booking', 'like', $awalan.'%')
            ->lockForUpdate()
            ->max('no_booking');

        $urutan = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan.str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }
}