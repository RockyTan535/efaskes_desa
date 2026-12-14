<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti Pemesanan {{ $booking->no_booking }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 15px; margin: 0 0 3px; }
        h2 { font-size: 13px; margin: 12px 0 6px; }
        .muted { color: #666; }
        .head { border-bottom: 2px solid #333; padding-bottom: 6px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        .items th, .items td { border: 1px solid #999; padding: 4px 6px; text-align: left; }
        .items th { background: #eee; }
        .box { border: 1px solid #333; padding: 6px 8px; margin: 10px 0; }
        .kecil { font-size: 10px; }
    </style>
</head>
<body>
    <div class="head">
        <table>
            <tr>
                <td width="70" style="vertical-align: middle;">@include('partials.logo-pdf', ['tinggi' => 55])</td>
                <td style="vertical-align: middle;">
                    <h1>{{ $klinik['nama'] }}</h1>
                    <div class="muted">
                        {{ $klinik['alamat'] }}<br>
                        Telp {{ $klinik['telepon'] }}@if ($klinik['email']) &middot; {{ $klinik['email'] }}@endif<br>
                        Jam layanan: {{ $klinik['jam'] }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <h2>Bukti Pemesanan Alat Kesehatan</h2>

    <table>
        <tr><td width="110">No. pemesanan</td><td>: <strong>{{ $booking->no_booking }}</strong></td></tr>
        <tr><td>Nama</td><td>: {{ $booking->user->name }}</td></tr>
        <tr><td>Telepon</td><td>: {{ $booking->user->telepon ?: '-' }}</td></tr>
        <tr>
            <td>Alamat</td>
            <td>: {{ $booking->user->alamat }}
                @if ($booking->user->rt || $booking->user->rw)
                    (RT {{ $booking->user->rt ?: '-' }} / RW {{ $booking->user->rw ?: '-' }})
                @endif
            </td>
        </tr>
        <tr><td>Dipesan</td><td>: {{ $booking->tgl_booking->translatedFormat('d F Y H:i') }}</td></tr>
    </table>

    <div class="box">
        <strong>Ambil sebelum: {{ $booking->batas_ambil->translatedFormat('d F Y H:i') }}</strong><br>
        Pemesanan yang tidak diambil sampai batas waktu dapat dibatalkan.
    </div>

    <table class="items">
        <thead>
            <tr><th width="25">No</th><th>Alat</th><th>Kategori</th><th width="50">Jumlah</th></tr>
        </thead>
        <tbody>
            @foreach ($booking->detail as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->alat->nama_alat }}</td>
                    <td>{{ $d->alat->kategori->nama_kategori }}</td>
                    <td>{{ $d->jumlah }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if ($klinik['catatan'])
        <p class="kecil">{{ $klinik['catatan'] }}</p>
    @endif
    @unless ($booking->user->isTerverifikasi())
        <p class="kecil">Identitas Anda akan diverifikasi petugas saat pengambilan pertama.</p>
    @endunless
</body>
</html>