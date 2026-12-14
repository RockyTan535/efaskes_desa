<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kwitansi {{ $nomor }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 15px; margin: 0 0 3px; }
        h2 { font-size: 14px; margin: 10px 0 8px; text-align: center; letter-spacing: 1px; }
        .muted { color: #666; }
        .head { border-bottom: 2px solid #333; padding-bottom: 6px; margin-bottom: 6px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 3px 4px; vertical-align: top; }
        .jumlah { border: 2px solid #333; padding: 6px 10px; font-size: 15px; font-weight: bold; display: inline-block; margin: 8px 0; }
        .ttd { margin-top: 18px; }
    </style>
</head>
<body>
    <div class="head">
        <table>
            <tr>
                <td width="70" style="vertical-align: middle;">@include('partials.logo-pdf', ['tinggi' => 55])</td>
                <td style="vertical-align: middle;">
                    <h1>{{ $klinik['nama'] }}</h1>
                    <div class="muted">{{ $klinik['alamat'] }} &middot; Telp {{ $klinik['telepon'] }}</div>
                </td>
            </tr>
        </table>
    </div>

    <h2>KWITANSI DENDA</h2>

    <table>
        <tr><td width="130">No. kwitansi</td><td>: <strong>{{ $nomor }}</strong></td></tr>
        <tr><td>Telah diterima dari</td><td>: {{ $unit->pinjam->user->name }}</td></tr>
        <tr>
            <td>Untuk</td>
            <td>: Keterlambatan pengembalian {{ $unit->alat->nama_alat }}
                @if ($unit->no_seri) (No. seri {{ $unit->no_seri }}) @endif
                , {{ $unit->hari_terlambat }} hari &times; Rp {{ number_format($unit->tarif_harian, 0, ',', '.') }}
                (No. pinjam {{ $unit->pinjam->no_pinjam }})
            </td>
        </tr>
        <tr><td>Tanggal diterima</td><td>: {{ $unit->tgl_diterima->translatedFormat('d F Y H:i') }}</td></tr>
    </table>

    <div class="jumlah">Rp {{ number_format($unit->denda, 0, ',', '.') }}</div>

    <table class="ttd">
        <tr>
            <td width="50%"></td>
            <td style="text-align:center">
                Diterima oleh,<br><br><br><br>
                <strong>{{ $unit->penerima?->name }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>