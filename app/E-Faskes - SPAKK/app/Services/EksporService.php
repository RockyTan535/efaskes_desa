<?php

namespace App\Services;

use App\Models\AlatKesehatan;
use App\Models\Booking;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\Masukan;
use App\Models\PinjamDetail;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Throwable;

/**
 * Builds the data for the PDF and Excel buttons on the admin list pages.
 * Every set returns the same shape as LaporanService::bangun(), so the existing
 * LaporanExport (Excel) and staff.laporan.pdf (PDF) are reused as they are:
 *   judul, periode, kolom [label, tipe], baris [[...]], ringkasan [label, nilai, tipe]
 */
class EksporService
{
    // Rows in the log can grow without limit, so the file is capped
    public const BATAS_LOG = 5000;

    public const SET = [
        'pengguna'       => 'Daftar Pengguna',
        'alat-kesehatan' => 'Daftar Alat Kesehatan',
        'kategori'       => 'Daftar Kategori',
        'pemesanan'      => 'Pemesanan Aktif',
        'pinjam'         => 'Alat Sedang Dipinjam',
        'riwayat'        => 'Riwayat Pengembalian',
        'jatuh-tempo'    => 'Jatuh Tempo',
        'tahanan'        => 'Unit Ditahan',
        'masukan'        => 'Masukan Warga',
        'log-aktivitas'  => 'Log Aktivitas',
    ];

    public function bangun(string $set, Request $request): array
    {
        [$isi, $catatan] = match ($set) {
            'pengguna'       => [$this->pengguna(), ''],
            'alat-kesehatan' => [$this->alat(), ''],
            'kategori'       => [$this->kategori(), ''],
            'pemesanan'      => [$this->pemesanan(), ''],
            'pinjam'         => [$this->pinjam(), ''],
            'riwayat'        => [$this->riwayat(), ''],
            'jatuh-tempo'    => $this->jatuhTempo($request),
            'tahanan'        => [$this->tahanan(), ''],
            'masukan'        => $this->masukan($request),
            'log-aktivitas'  => $this->log($request),
        };

        return [
            'jenis'   => $set,
            'judul'   => self::SET[$set],
            'periode' => 'Keadaan per '.now()->translatedFormat('d M Y H:i').$catatan,
        ] + $isi + ['ringkasan' => []];
    }

    private function teks(string $label): array
    {
        return ['label' => $label, 'tipe' => 'teks'];
    }

    private function angka(string $label): array
    {
        return ['label' => $label, 'tipe' => 'angka'];
    }

    private function rupiah(string $label): array
    {
        return ['label' => $label, 'tipe' => 'rupiah'];
    }

    private function pengguna(): array
    {
        $daftar = User::orderBy('role_id')->orderBy('name')->get();

        return [
            'kolom' => [
                $this->teks('Nama'), $this->teks('Email'), $this->teks('Telepon'), $this->teks('Alamat'),
                $this->teks('RT/RW'), $this->teks('Peran'), $this->teks('Status'), $this->teks('Verifikasi'),
            ],
            'baris' => $daftar->map(fn (User $u) => [
                $u->name,
                $u->email,
                $u->telepon ?: '-',
                $u->alamat ?: '-',
                ($u->rt || $u->rw) ? ($u->rt ?: '-').'/'.($u->rw ?: '-') : '-',
                $u->peran,
                $u->is_active ? 'Aktif' : 'Nonaktif',
                $u->isWarga() ? ($u->isTerverifikasi() ? 'Terverifikasi' : 'Belum') : '-',
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah pengguna', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];
    }

    private function alat(): array
    {
        $daftar = AlatKesehatan::with('kategori')->orderBy('nama_alat')->get();

        return [
            'kolom' => [
                $this->teks('Nama Alat'), $this->teks('Kategori'), $this->angka('Tersedia'), $this->angka('Dibooking'),
                $this->angka('Dipinjam'), $this->angka('Ditahan'), $this->angka('Total'), $this->rupiah('Denda per hari (Rp)'),
            ],
            'baris' => $daftar->map(fn (AlatKesehatan $a) => [
                $a->nama_alat,
                $a->kategori?->nama_kategori ?? '-',
                (int) $a->stok,
                (int) $a->dibooking,
                (int) $a->dipinjam,
                (int) $a->ditahan,
                $a->jumlah_total,
                (int) $a->tarif_denda_harian,
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jenis alat', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
                ['label' => 'Total unit', 'nilai' => $daftar->sum(fn ($a) => $a->jumlah_total), 'tipe' => 'angka'],
            ],
        ];
    }

    private function kategori(): array
    {
        $daftar = Kategori::withCount('alat')->orderBy('nama_kategori')->get();

        return [
            'kolom' => [$this->teks('Kategori'), $this->angka('Jumlah Jenis Alat')],
            'baris' => $daftar->map(fn ($k) => [$k->nama_kategori, (int) $k->alat_count])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah kategori', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];
    }

    private function pemesanan(): array
    {
        $daftar = Booking::with(['user', 'detail.alat'])->orderBy('batas_ambil')->get();

        return [
            'kolom' => [
                $this->teks('No. Booking'), $this->teks('Warga'), $this->teks('Telepon'), $this->teks('Alat'),
                $this->teks('Tanggal Pesan'), $this->teks('Batas Ambil'), $this->teks('Status'),
            ],
            'baris' => $daftar->map(fn (Booking $b) => [
                $b->no_booking,
                $b->user->name,
                $b->user->telepon ?: '-',
                $b->detail->map(fn ($d) => $d->alat->nama_alat.' x'.$d->jumlah)->implode(', '),
                $b->tgl_booking->format('d/m/Y H:i'),
                $b->batas_ambil->format('d/m/Y H:i'),
                $b->lewatBatas() ? 'Melewati batas' : 'Aktif',
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah pemesanan', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];
    }

    private function pinjam(): array
    {
        $daftar = PinjamDetail::with(['pinjam.user', 'alat'])->where('status', 'Pinjam')->orderBy('jatuh_tempo')->get();

        return $this->barisPinjam($daftar);
    }

    private function jatuhTempo(Request $request): array
    {
        $hari = Setting::angka('jatuh_tempo_segera_hari', 2);
        $tampil = $request->input('tampil');

        $daftar = PinjamDetail::with(['pinjam.user', 'alat'])
            ->where('status', 'Pinjam')
            ->where('jatuh_tempo', '<=', now()->addDays($hari))
            ->when($tampil === 'segera', fn ($q) => $q->where('jatuh_tempo', '>', now()))
            ->when($tampil === 'lewat', fn ($q) => $q->where('jatuh_tempo', '<=', now()))
            ->orderBy('jatuh_tempo')
            ->get();

        $catatan = match ($tampil) {
            'segera' => ' | hanya yang segera jatuh tempo',
            'lewat'  => ' | hanya yang sudah lewat',
            default  => '',
        };

        return [$this->barisPinjam($daftar), $catatan];
    }

    private function barisPinjam($daftar): array
    {
        return [
            'kolom' => [
                $this->teks('No. Pinjam'), $this->teks('Warga'), $this->teks('Telepon'), $this->teks('Alat'),
                $this->teks('No. Seri'), $this->teks('Tanggal Pinjam'), $this->teks('Jatuh Tempo'), $this->teks('Keadaan'),
            ],
            'baris' => $daftar->map(fn (PinjamDetail $u) => [
                $u->pinjam->no_pinjam,
                $u->pinjam->user->name,
                $u->pinjam->user->telepon ?: '-',
                $u->alat->nama_alat,
                $u->no_seri ?: '-',
                $u->pinjam->tgl_pinjam->format('d/m/Y H:i'),
                $u->jatuh_tempo->format('d/m/Y H:i'),
                match ($u->keadaan()) {
                    'tepat'    => 'Tepat waktu',
                    'tenggang' => 'Masa tenggang',
                    default    => 'Terlambat',
                },
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah unit', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];
    }

    private function riwayat(): array
    {
        $daftar = PinjamDetail::with(['pinjam.user', 'alat'])->where('status', 'Kembali')->orderByDesc('tgl_kembali')->get();

        return [
            'kolom' => [
                $this->teks('No. Pinjam'), $this->teks('Warga'), $this->teks('Alat'), $this->teks('No. Seri'),
                $this->teks('Dikembalikan'), $this->teks('Kondisi'), $this->angka('Telat (hari)'),
                $this->rupiah('Denda (Rp)'), $this->teks('Status Denda'),
            ],
            'baris' => $daftar->map(fn (PinjamDetail $u) => [
                $u->pinjam->no_pinjam,
                $u->pinjam->user->name,
                $u->alat->nama_alat,
                $u->no_seri ?: '-',
                $u->tgl_kembali?->format('d/m/Y H:i') ?? '-',
                PinjamDetail::KONDISI_KEMBALI[$u->kondisi_kembali] ?? '-',
                (int) $u->hari_terlambat,
                (int) $u->denda,
                match ($u->status_denda) {
                    'lunas'       => 'Lunas',
                    'belum_bayar' => 'Belum dibayar',
                    default       => '-',
                },
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah unit', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
                ['label' => 'Total denda', 'nilai' => (int) $daftar->sum('denda'), 'tipe' => 'rupiah'],
            ],
        ];
    }

    private function tahanan(): array
    {
        $daftar = AlatKesehatan::with('kategori')->where('ditahan', '>', 0)->orderBy('nama_alat')->get();

        return [
            'kolom' => [$this->teks('Nama Alat'), $this->teks('Kategori'), $this->angka('Unit Ditahan')],
            'baris' => $daftar->map(fn ($a) => [$a->nama_alat, $a->kategori?->nama_kategori ?? '-', (int) $a->ditahan])->all(),
            'ringkasan' => [
                ['label' => 'Total unit ditahan', 'nilai' => (int) $daftar->sum('ditahan'), 'tipe' => 'angka'],
            ],
        ];
    }

    // Same filters as the inbox screen, so the file holds what the admin is looking at
    private function masukan(Request $request): array
    {
        $daftar = Masukan::with(['user', 'alat'])
            ->when(in_array($request->input('status'), Masukan::STATUS, true), fn ($q) => $q->where('status', $request->input('status')))
            ->when(isset(Masukan::JENIS[$request->input('jenis')]), fn ($q) => $q->where('jenis', $request->input('jenis')))
            ->when(isset(Masukan::KATEGORI[$request->input('kategori')]), fn ($q) => $q->where('kategori', $request->input('kategori')))
            ->when(isset(Masukan::SENTIMEN[$request->input('sentimen')]), fn ($q) => $q->where('sentimen', $request->input('sentimen')))
            ->when($request->filled('alat_id'), fn ($q) => $q->where('alat_id', $request->integer('alat_id')))
            ->orderByDesc('created_at')
            ->get();

        $isi = [
            'kolom' => [
                $this->teks('Tanggal'), $this->teks('Warga'), $this->teks('Alat'), $this->teks('Jenis'),
                $this->teks('Sentimen'), $this->teks('Kategori'), $this->teks('Pesan'), $this->teks('Status'),
            ],
            'baris' => $daftar->map(fn (Masukan $m) => [
                $m->created_at->format('d/m/Y H:i'),
                $m->user->name,
                $m->alat->nama_alat,
                Masukan::JENIS[$m->jenis] ?? $m->jenis,
                $m->sentimen ? (Masukan::SENTIMEN[$m->sentimen] ?? $m->sentimen) : '-',
                $m->kategori_label ?? '-',
                (string) ($m->pesan ?: '-'),
                $m->status,
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah masukan', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];

        $adaFilter = collect($request->only(['status', 'jenis', 'kategori', 'sentimen', 'alat_id']))->filter()->isNotEmpty();

        return [$isi, $adaFilter ? ' | sesuai filter layar' : ''];
    }

    private function log(Request $request): array
    {
        $dari = $this->tanggal($request->input('dari'));
        $sampai = $this->tanggal($request->input('sampai'));

        $daftar = LogAktivitas::query()
            ->when(isset(LogAktivitas::GRUP[$request->input('grup')]), fn ($q) => $q->where('aksi', 'like', $request->input('grup').'.%'))
            ->when($dari, fn ($q) => $q->where('created_at', '>=', $dari->copy()->startOfDay()))
            ->when($sampai, fn ($q) => $q->where('created_at', '<=', $sampai->copy()->endOfDay()))
            ->orderByDesc('created_at')
            ->limit(self::BATAS_LOG)
            ->get();

        $catatan = '';
        if ($dari || $sampai) {
            $catatan = ' | '.($dari?->translatedFormat('d M Y') ?? 'awal').' sampai '.($sampai?->translatedFormat('d M Y') ?? 'sekarang');
        }
        if ($daftar->count() >= self::BATAS_LOG) {
            $catatan .= ' | dibatasi '.self::BATAS_LOG.' baris terbaru';
        }

        $isi = [
            'kolom' => [
                $this->teks('Waktu'), $this->teks('Pelaku'), $this->teks('Aksi'), $this->teks('Keterangan'), $this->teks('IP'),
            ],
            'baris' => $daftar->map(fn (LogAktivitas $l) => [
                $l->created_at->format('d/m/Y H:i:s'),
                (string) $l->pelaku,
                $l->aksi_label,
                (string) $l->deskripsi,
                $l->ip_address ?: '-',
            ])->all(),
            'ringkasan' => [
                ['label' => 'Jumlah catatan', 'nilai' => $daftar->count(), 'tipe' => 'angka'],
            ],
        ];

        return [$isi, $catatan];
    }

    private function tanggal(?string $nilai): ?Carbon
    {
        if (blank($nilai)) {
            return null;
        }

        try {
            return Carbon::parse($nilai);
        } catch (Throwable) {
            return null;
        }
    }
}
