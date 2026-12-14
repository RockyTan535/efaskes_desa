@extends('layouts.warga')

@section('title', 'Pinjaman Saya')

@section('content')
    <h3 class="mb-3">Pinjaman Saya</h3>

    @if ($belumBayar > 0)
        <div class="alert alert-warning">
            Denda yang belum dibayar:
            <strong>Rp {{ number_format($belumBayar, 0, ',', '.') }}</strong>.
            Silakan serahkan kepada petugas klinik.
        </div>
    @endif

    <h5>Sedang dipinjam</h5>
    @if ($aktif->isEmpty())
    <p class="text-muted">Tidak ada alat yang sedang Anda pinjam.</p>
    @else
        <div class="table-responsive">
            <table class="table bg-white">
                <thead>
                    <tr>
                        <th>Alat</th><th>No. seri</th><th>Dipinjam</th><th>Jatuh tempo</th>
                        <th>Keadaan</th><th>Perpanjangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aktif as $u)
                        <tr>
                            <td>{{ $u->alat->nama_alat }}</td>
                            <td>{{ $u->no_seri ?: '-' }}</td>
                            <td>{{ $u->pinjam->tgl_pinjam->translatedFormat('d M Y') }}</td>
                            <td>{{ $u->jatuh_tempo->translatedFormat('d M Y H:i') }}</td>
                            <td>
                                @switch($u->keadaan())
                                    @case('tepat') <span class="badge badge-success">Tepat waktu</span> @break
                                    @case('tenggang') <span class="badge badge-warning">Masa tenggang</span> @break
                                    @default <span class="badge badge-danger">Terlambat</span>
                                @endswitch
                            </td>
                            <td>
                                @if ($u->perpanjangan_status === 'diajukan')
                                    <span class="badge badge-info">Menunggu keputusan (+{{ $u->perpanjangan_hari }} hari)</span>
                                @elseif ($u->perpanjangan_status === 'disetujui')
                                    <span class="badge badge-success">Diperpanjang +{{ $u->perpanjangan_hari }} hari</span>
                                @elseif ($u->bolehDiperpanjang())
                                    <form action="{{ route('warga.pinjaman.perpanjang', $u->id) }}" method="POST" class="form-inline">
                                        @csrf
                                        <input type="number" name="hari" min="1" max="{{ $maksPerpanjang }}" value="1"
                                            class="form-control form-control-sm mr-1 lebar-70" required>
                                        <input type="text" name="alasan" placeholder="Alasan (opsional)"
                                            class="form-control form-control-sm mr-1 lebar-150">
                                        <button type="submit" class="btn btn-sm btn-outline-primary">Ajukan</button>
                                    </form>
                                    @if ($u->perpanjangan_status === 'ditolak')
                                        <small class="text-muted">Permintaan sebelumnya ditolak.</small>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <h5 class="mt-4">Riwayat</h5>
    @if ($riwayat->isEmpty())
        <p class="text-muted">Belum ada riwayat peminjaman.</p>
    @else
        <div class="table-responsive">
            <table class="table bg-white">
                <thead>
                    <tr>
                        <th>Alat</th><th>Dipinjam</th><th>Dikembalikan</th><th>Kondisi</th>
                        <th>Telat (hari)</th><th>Denda</th><th>Status</th><th>Masukan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayat as $u)
                        <tr>
                            <td>{{ $u->alat->nama_alat }}</td>
                            <td>{{ $u->pinjam->tgl_pinjam->translatedFormat('d M Y') }}</td>
                            <td>{{ $u->tgl_kembali?->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ \App\Models\PinjamDetail::KONDISI_KEMBALI[$u->kondisi_kembali] ?? '-' }}</td>
                            <td>{{ $u->hari_terlambat }}</td>
                            <td>{{ $u->denda > 0 ? 'Rp '.number_format($u->denda, 0, ',', '.') : '-' }}</td>
                            <td>
                                @if ($u->status_denda === 'belum_bayar')
                                    <span class="badge badge-warning">Belum dibayar</span>
                                @elseif ($u->status_denda === 'lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($terkirim->has($u->id))
                                    <span class="badge badge-success"><i class="fas fa-check"></i> Terkirim</span>
                                @else
                                    <a href="{{ route('warga.masukan.create', ['unit' => $u->id]) }}"
                                       class="btn btn-sm btn-outline-primary">Beri masukan</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection