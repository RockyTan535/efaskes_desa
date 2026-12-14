@extends('layouts.'.$panel)

@section('title', $laporan['judul'])

@section('content')
    @php
        $batas = 500;
        $semua = count($laporan['baris']);
        $query = ['dari' => $dari, 'sampai' => $sampai] + ($jenis === 'peminjaman' ? ['status' => $status] : []);
    @endphp

    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route($panel.'.laporan', $jenis) }}" class="form-row align-items-end">
                <div class="form-group col-md-3">
                    <label for="dari" class="small mb-1">Dari tanggal</label>
                    <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-3">
                    <label for="sampai" class="small mb-1">Sampai tanggal</label>
                    <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm" required>
                </div>
                @if ($jenis === 'peminjaman')
                    <div class="form-group col-md-3">
                        <label for="status" class="small mb-1">Status unit</label>
                        <select id="status" name="status" class="form-control form-control-sm">
                            <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua</option>
                            <option value="Pinjam" {{ $status === 'Pinjam' ? 'selected' : '' }}>Masih dipinjam</option>
                            <option value="Kembali" {{ $status === 'Kembali' ? 'selected' : '' }}>Sudah dikembalikan</option>
                        </select>
                    </div>
                @endif
                <div class="form-group col-md-3">
                    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Tampilkan</button>
                </div>
            </form>

            <div class="mt-2">
                <a href="{{ route($panel.'.laporan', ['jenis' => $jenis] + $query + ['format' => 'pdf']) }}" class="btn btn-outline-danger btn-sm">
                    <i class="fas fa-file-pdf"></i> Unduh PDF
                </a>
                <a href="{{ route($panel.'.laporan', ['jenis' => $jenis] + $query + ['format' => 'xlsx']) }}" class="btn btn-outline-success btn-sm">
                    <i class="fas fa-file-excel"></i> Unduh Excel
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        @foreach ($laporan['ringkasan'] as $r)
            <div class="col-md-3 col-6">
                <div class="info-box">
                    <div class="info-box-content">
                        <span class="info-box-text">{{ $r['label'] }}</span>
                        <span class="info-box-number">{{ \App\Services\LaporanService::format($r['nilai'], $r['tipe']) }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Periode {{ $laporan['periode'] }}</strong>
            @if ($semua > $batas)
                <span class="text-muted small ml-2">Menampilkan {{ $batas }} dari {{ $semua }} baris. Unduhan memuat semua baris.</span>
            @endif
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-sm table-striped mb-0">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        @foreach ($laporan['kolom'] as $k)
                            <th class="{{ $k['tipe'] === 'teks' ? '' : 'text-right' }}">{{ $k['label'] }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse (array_slice($laporan['baris'], 0, $batas) as $i => $baris)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            @foreach ($baris as $j => $nilai)
                                <td class="{{ $laporan['kolom'][$j]['tipe'] === 'teks' ? '' : 'text-right' }}">
                                    {{ \App\Services\LaporanService::format($nilai, $laporan['kolom'][$j]['tipe']) }}
                                </td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($laporan['kolom']) + 1 }}" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
