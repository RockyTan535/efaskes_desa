@extends('layouts.'.$panel)

@section('title', 'Pengembalian Alat')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-5">No. pinjam</dt>
                    <dd class="col-sm-7">{{ $unit->pinjam->no_pinjam }}</dd>

                    <dt class="col-sm-5">Warga</dt>
                    <dd class="col-sm-7">{{ $unit->pinjam->user->name }} ({{ $unit->pinjam->user->telepon ?: '-' }})</dd>

                    <dt class="col-sm-5">Alat</dt>
                    <dd class="col-sm-7">{{ $unit->alat->nama_alat }}</dd>

                    <dt class="col-sm-5">No. seri</dt>
                    <dd class="col-sm-7">{{ $unit->no_seri ?: '-' }}</dd>

                    <dt class="col-sm-5">Kondisi saat dipinjam</dt>
                    <dd class="col-sm-7">
                        {{ \App\Models\PinjamDetail::KONDISI_PINJAM[$unit->kondisi_pinjam] ?? $unit->kondisi_pinjam }}
                        @if ($unit->catatan_pinjam) <br><small class="text-muted">{{ $unit->catatan_pinjam }}</small> @endif
                    </dd>

                    <dt class="col-sm-5">Dipinjam</dt>
                    <dd class="col-sm-7">{{ $unit->pinjam->tgl_pinjam->translatedFormat('d M Y H:i') }}</dd>

                    <dt class="col-sm-5">Jatuh tempo</dt>
                    <dd class="col-sm-7">{{ $unit->jatuh_tempo->translatedFormat('d M Y H:i') }}</dd>

                    <dt class="col-sm-5">Keadaan sekarang</dt>
                    <dd class="col-sm-7">
                        @switch($unit->keadaan())
                            @case('tepat') <span class="badge badge-success">Tepat waktu</span> @break
                            @case('tenggang') <span class="badge badge-warning">Masa tenggang</span> @break
                            @default <span class="badge badge-danger">Terlambat</span>
                        @endswitch
                    </dd>

                    <dt class="col-sm-5">Hari dihitung</dt>
                    <dd class="col-sm-7">{{ $hari }}</dd>

                    <dt class="col-sm-5">Denda</dt>
                    <dd class="col-sm-7"><strong>Rp {{ number_format($jumlah, 0, ',', '.') }}</strong>
                        <small class="text-muted">(tarif Rp {{ number_format($unit->tarif_harian, 0, ',', '.') }}/hari)</small>
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <form action="{{ route($panel.'.pinjam.kembali.proses', $unit->id) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="kondisi">Kondisi saat dikembalikan</label>
                        <select id="kondisi" name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" required>
                            @foreach (\App\Models\PinjamDetail::KONDISI_KEMBALI as $kode => $label)
                                <option value="{{ $kode }}" @selected(old('kondisi', 'baik') === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('kondisi')<span class="invalid-feedback">{{ $message }}</span>@enderror
                        <small class="form-text text-muted">
                            Unit yang dikembalikan dalam kondisi Rusak tidak masuk stok, tetapi ditahan sampai dilepas di halaman Unit Ditahan.
                        </small>
                    </div>
                    <div class="form-group">
                        <label for="catatan">Catatan</label>
                        <textarea id="catatan" name="catatan" rows="3"
                                  class="form-control @error('catatan') is-invalid @enderror">{{ old('catatan') }}</textarea>
                        @error('catatan')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Catat Pengembalian</button>
                    <a href="{{ route($panel.'.pinjam.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection