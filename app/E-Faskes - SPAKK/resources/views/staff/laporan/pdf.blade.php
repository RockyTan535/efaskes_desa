<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $laporan['judul'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 9px; color: #222; }
        h1 { font-size: 15px; margin: 0; }
        .klinik { text-align: center; margin-bottom: 10px; }
        .klinik small { color: #555; }
        h2 { font-size: 12px; margin: 8px 0 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #999; padding: 3px 4px; }
        th { background: #e9ecef; text-align: left; }
        .kanan { text-align: right; }
        .ringkasan { width: auto; margin-top: 10px; }
        .ringkasan td { border: none; padding: 1px 10px 1px 0; }
        .kaki { margin-top: 12px; color: #555; font-size: 8px; }
    </style>
</head>
<body>
    <div class="klinik">
        @include('partials.logo-pdf', ['tinggi' => 45])
        <h1>{{ $klinik['nama'] }}</h1>
        <small>{{ $klinik['alamat'] }}@if ($klinik['telepon']) | Telp. {{ $klinik['telepon'] }}@endif</small>
    </div>

    <h2>{{ $laporan['judul'] }}</h2>
    <div>{{ isset(\App\Services\LaporanService::JENIS[$laporan['jenis'] ?? '']) ? 'Periode' : 'Data' }}: {{ $laporan['periode'] }}</div>

    <table>
        <thead>
            <tr>
                <th width="22">No</th>
                @foreach ($laporan['kolom'] as $k)
                    <th class="{{ $k['tipe'] === 'teks' ? '' : 'kanan' }}">{{ $k['label'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan['baris'] as $i => $baris)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    @foreach ($baris as $j => $nilai)
                        <td class="{{ $laporan['kolom'][$j]['tipe'] === 'teks' ? '' : 'kanan' }}">
                            {{ \App\Services\LaporanService::format($nilai, $laporan['kolom'][$j]['tipe']) }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($laporan['kolom']) + 1 }}" style="text-align:center">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ringkasan">
        @foreach ($laporan['ringkasan'] as $r)
            <tr>
                <td><strong>{{ $r['label'] }}</strong></td>
                <td>{{ \App\Services\LaporanService::format($r['nilai'], $r['tipe']) }}</td>
            </tr>
        @endforeach
    </table>

    <div class="kaki">Dicetak oleh {{ $dicetakOleh }} pada {{ now()->translatedFormat('d M Y H:i') }}.</div>
</body>
</html>
