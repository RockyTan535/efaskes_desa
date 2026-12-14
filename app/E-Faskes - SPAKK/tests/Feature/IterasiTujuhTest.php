<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\LogAktivitas;
use App\Models\Masukan;
use App\Models\PinjamDetail;
use App\Models\User;
use App\Services\BookingService;
use App\Services\LaporanService;
use App\Services\MasukanService;
use App\Services\PinjamService;
use DomainException;
use Tests\DatabaseTestCase;

/**
 * Iteration 7 and the rules the earlier iterations depend on.
 * The database guard and the helpers (user, alat, unit) live in Tests\DatabaseTestCase.
 */
class IterasiTujuhTest extends DatabaseTestCase
{
    // ------------------------------------------------------------------ auto-cancel (FR-41, FR-42)

    public function test_expired_booking_is_cancelled_and_stock_is_restored(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat(5);

        $booking = app(BookingService::class)->buatLangsung($warga, [$alat->id => 2]);
        $this->assertSame(3, $alat->fresh()->stok);
        $this->assertSame(2, $alat->fresh()->dibooking);

        $booking->update(['batas_ambil' => now()->subHour()]);

        $this->artisan('pemesanan:batalkan-kedaluwarsa')->assertExitCode(0);

        $this->assertSame(0, Booking::count());
        $this->assertSame(5, $alat->fresh()->stok);
        $this->assertSame(0, $alat->fresh()->dibooking);
    }

    public function test_booking_inside_its_pickup_window_is_left_alone(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat(5);

        app(BookingService::class)->buatLangsung($warga, [$alat->id => 1]);

        $this->artisan('pemesanan:batalkan-kedaluwarsa')->assertExitCode(0);

        $this->assertSame(1, Booking::count());
        $this->assertSame(4, $alat->fresh()->stok);
    }

    public function test_cancellations_are_written_to_the_activity_log(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat(5);
        $layanan = app(BookingService::class);

        $a = $layanan->buatLangsung($warga, [$alat->id => 1]);
        $b = $layanan->buatLangsung($warga, [$alat->id => 1]);

        $layanan->batalkan($a);                    // by hand
        $b->update(['batas_ambil' => now()->subMinute()]);
        $this->artisan('pemesanan:batalkan-kedaluwarsa');   // by the scheduler

        $this->assertSame(2, LogAktivitas::where('aksi', 'pemesanan.dibuat')->count());
        $this->assertSame(1, LogAktivitas::where('aksi', 'pemesanan.batal')->count());

        $otomatis = LogAktivitas::where('aksi', 'pemesanan.kedaluwarsa')->first();
        $this->assertNotNull($otomatis);
        $this->assertSame('Sistem', $otomatis->pelaku);
    }

    // ------------------------------------------------------------------ denda rule (D14)

    public function test_denda_starts_after_the_grace_period(): void
    {
        $service = app(PinjamService::class);

        // 50 hours late with the default 24-hour grace period: 26 hours charged, 2 started days
        $telat = new PinjamDetail(['jatuh_tempo' => now()->subHours(50), 'tarif_harian' => 2000]);
        $this->assertSame([2, 4000], $service->hitungDenda($telat, now()));

        $tenggang = new PinjamDetail(['jatuh_tempo' => now()->subHours(10), 'tarif_harian' => 2000]);
        $this->assertSame([0, 0], $service->hitungDenda($tenggang, now()));
    }

    // ------------------------------------------------------------------ due and overdue list (FR-62)

    public function test_due_and_overdue_scopes(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $this->unit($warga, $alat, ['jatuh_tempo' => now()->subDay()]);       // overdue
        $this->unit($warga, $alat, ['jatuh_tempo' => now()->addDay()]);       // due soon (default 2 days)
        $this->unit($warga, $alat, ['jatuh_tempo' => now()->addDays(10)]);    // far away
        $this->unit($warga, $alat, ['jatuh_tempo' => now()->subDay(), 'status' => 'Kembali']); // returned

        $this->assertSame(1, PinjamDetail::lewatJatuhTempo()->count());
        $this->assertSame(1, PinjamDetail::segeraJatuhTempo()->count());
    }

    public function test_due_list_page_opens_for_staff(): void
    {
        $this->actingAs($this->user(User::ROLE_PETUGAS))->get('/petugas/jatuh-tempo')->assertOk();
        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/admin/jatuh-tempo')->assertOk();
    }

    // ------------------------------------------------------------------ activity log access (FR-63)

    public function test_only_admin_can_open_the_activity_log(): void
    {
        $this->actingAs($this->user(User::ROLE_ADMIN))->get('/admin/log-aktivitas')->assertOk();
        $this->actingAs($this->user(User::ROLE_PETUGAS))->get('/admin/log-aktivitas')->assertForbidden();
        $this->actingAs($this->user(User::ROLE_WARGA))->get('/admin/log-aktivitas')->assertForbidden();
    }

    // ------------------------------------------------------------------ reports (FR-37 to FR-40)

    public function test_staff_can_download_pdf_and_excel_reports(): void
    {
        $petugas = $this->user(User::ROLE_PETUGAS);

        foreach (['peminjaman', 'denda', 'penggunaan'] as $jenis) {
            $this->actingAs($petugas)->get("/petugas/laporan/{$jenis}")->assertOk();

            foreach (['pdf', 'xlsx'] as $format) {
                $respons = $this->actingAs($petugas)->get("/petugas/laporan/{$jenis}?format={$format}");

                $respons->assertOk();
                $this->assertStringContainsString('attachment', (string) $respons->headers->get('content-disposition'));
            }
        }
    }

    public function test_warga_cannot_open_reports(): void
    {
        $this->actingAs($this->user(User::ROLE_WARGA))->get('/petugas/laporan/peminjaman')->assertForbidden();
    }

    public function test_loan_report_only_contains_the_chosen_period(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $dalam = $this->unit($warga, $alat);   // lent three days ago
        $luar = $this->unit($warga, $alat);
        $luar->pinjam->update(['tgl_pinjam' => now()->subMonths(3)]);

        $laporan = app(LaporanService::class)->bangun('peminjaman', now()->subDays(7), now());

        $this->assertCount(1, $laporan['baris']);
        $this->assertSame($dalam->pinjam->no_pinjam, $laporan['baris'][0][0]);
    }

    public function test_denda_report_splits_paid_and_unpaid(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $this->unit($warga, $alat, [
            'status' => 'Kembali', 'tgl_kembali' => now(), 'hari_terlambat' => 2, 'denda' => 4000,
            'status_denda' => 'lunas', 'tgl_diterima' => now(),
        ]);
        $this->unit($warga, $alat, [
            'status' => 'Kembali', 'tgl_kembali' => now(), 'hari_terlambat' => 1, 'denda' => 2000,
            'status_denda' => 'belum_bayar',
        ]);

        $laporan = app(LaporanService::class)->bangun('denda', now()->subDay(), now());
        $nilai = collect($laporan['ringkasan'])->pluck('nilai', 'label');

        $this->assertSame(4000, $nilai['Sudah diterima (lunas)']);
        $this->assertSame(2000, $nilai['Belum dibayar']);
        $this->assertSame(6000, $nilai['Total Denda']);
    }

    // ------------------------------------------------------------------ feedback (iteration 6)

    public function test_a_returned_unit_gets_one_feedback_only(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();
        $unit = $this->unit($warga, $alat, ['status' => 'Kembali', 'tgl_kembali' => now()]);

        $kirim = fn () => $this->actingAs($warga)->post('/warga/masukan', [
            'jenis' => 'ulasan', 'sentimen' => 'positif', 'pinjam_detail_id' => $unit->id,
        ]);

        $kirim()->assertSessionHas('success');
        $kirim()->assertSessionHas('error');

        $this->assertSame(1, Masukan::count());
    }

    public function test_feedback_is_limited_to_ten_per_minute(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $alat = $this->alat();

        $kirim = fn () => $this->actingAs($warga)->post('/warga/masukan', [
            'jenis' => 'ulasan', 'sentimen' => 'positif', 'alat_id' => $alat->id,
        ]);

        for ($i = 0; $i < 10; $i++) {
            $kirim()->assertSessionHas('success');
        }

        $kirim()->assertSessionHas('error');
        $this->assertSame(10, Masukan::count());
    }

    public function test_holding_units_takes_them_out_of_stock_once(): void
    {
        $warga = $this->user(User::ROLE_WARGA);
        $petugas = $this->user(User::ROLE_PETUGAS);
        $alat = $this->alat(5);

        $keluhan = Masukan::create([
            'user_id' => $warga->id, 'alat_id' => $alat->id,
            'jenis' => 'keluhan', 'kategori' => 'rusak', 'pesan' => 'Roda macet', 'status' => 'Baru',
        ]);

        app(MasukanService::class)->tahan($keluhan, $petugas, 2);

        $this->assertSame(3, $alat->fresh()->stok);
        $this->assertSame(2, $alat->fresh()->ditahan);
        $this->assertSame('Ditinjau', $keluhan->fresh()->status);

        $this->expectException(DomainException::class);
        app(MasukanService::class)->tahan($keluhan->fresh(), $petugas, 1);   // only once per complaint
    }
}
