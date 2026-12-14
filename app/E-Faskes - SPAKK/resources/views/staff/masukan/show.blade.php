@extends('layouts.'.$panel)

@section('title', 'Detail Masukan')

@section('content')
    <a href="{{ route($panel.'.masukan.index') }}" class="btn btn-default btn-sm mb-3">
        <i class="fas fa-arrow-left"></i> Kembali ke Kotak Masuk
    </a>

    <div class="row">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    {!! $masukan->lencanaJenis() !!}
                    {!! $masukan->lencanaStatus() !!}
                    <span class="ml-2">{!! $masukan->rincianHtml() !!}</span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Alat</dt>
                        <dd class="col-sm-8">{{ $masukan->alat->nama_alat }}</dd>

                        <dt class="col-sm-4">Pengirim</dt>
                        <dd class="col-sm-8">
                            {{ $masukan->user->name }}
                            @if ($masukan->user->telepon) <span class="text-muted">({{ $masukan->user->telepon }})</span> @endif
                        </dd>

                        <dt class="col-sm-4">Diterima</dt>
                        <dd class="col-sm-8">{{ $masukan->created_at->translatedFormat('d M Y H:i') }}</dd>

                        <dt class="col-sm-4">Sumber</dt>
                        <dd class="col-sm-8">
                            @if ($masukan->unit)
                                Unit yang dikembalikan, pinjaman {{ $masukan->unit->pinjam->no_pinjam }}
                                @if ($masukan->unit->no_seri) (No. seri {{ $masukan->unit->no_seri }}) @endif
                                <br>
                                <span class="text-muted small">
                                    Dikembalikan {{ $masukan->unit->tgl_kembali?->translatedFormat('d M Y H:i') }},
                                    kondisi: {{ \App\Models\PinjamDetail::KONDISI_KEMBALI[$masukan->unit->kondisi_kembali] ?? '-' }}
                                </span>
                            @else
                                Halaman alat
                            @endif
                        </dd>

                        <dt class="col-sm-4">Pesan</dt>
                        <dd class="col-sm-8">{!! $masukan->pesan ? nl2br(e($masukan->pesan)) : '<span class="text-muted">(tanpa pesan)</span>' !!}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><strong>Penanganan</strong></div>
                <div class="card-body">
                    <form action="{{ route($panel.'.masukan.update', $masukan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
                                @foreach (\App\Models\Masukan::STATUS as $s)
                                    <option value="{{ $s }}" {{ old('status', $masukan->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="form-group">
                            <label for="catatan_internal">Catatan internal</label>
                            <textarea id="catatan_internal" name="catatan_internal" rows="4"
                                      class="form-control @error('catatan_internal') is-invalid @enderror"
                                      placeholder="Hanya terlihat oleh Admin dan Petugas">{{ old('catatan_internal', $masukan->catatan_internal) }}</textarea>
                            @error('catatan_internal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button>

                        @if ($masukan->penangan)
                            <p class="text-muted small mt-2 mb-0">
                                Terakhir ditangani oleh {{ $masukan->penangan->name }}
                                pada {{ $masukan->ditangani_pada?->translatedFormat('d M Y H:i') }}.
                            </p>
                        @endif
                    </form>
                </div>
            </div>

            @if ($masukan->jenis === 'keluhan' && $masukan->kategori === \App\Models\Masukan::KATEGORI_RUSAK)
                <div class="card card-outline card-warning">
                    <div class="card-header"><strong>Tahan unit</strong></div>
                    <div class="card-body">
                        @if ($masukan->jumlah_ditahan > 0)
                            <p class="mb-1">
                                <strong>{{ $masukan->jumlah_ditahan }} unit</strong> sudah ditahan lewat keluhan ini.
                            </p>
                            <a href="{{ route($panel.'.tahanan.index') }}">Buka Unit Ditahan untuk melepaskan</a>
                        @elseif ($masukan->alat->stok < 1)
                            <p class="text-muted mb-0">Tidak ada stok tersedia yang dapat ditahan saat ini.</p>
                        @else
                            <p class="small text-muted">
                                Unit yang ditahan keluar dari stok tersedia sampai dilepas dari halaman Unit Ditahan.
                                Tersedia sekarang: <strong>{{ $masukan->alat->stok }}</strong> unit.
                                Penahanan hanya dapat dilakukan sekali untuk satu keluhan.
                            </p>
                            <form action="{{ route($panel.'.masukan.tahan', $masukan->id) }}" method="POST" class="form-inline"
                                  onsubmit="return confirm('Tahan unit ini dan keluarkan dari stok tersedia?')">
                                @csrf
                                <label for="jumlah" class="mr-2">Jumlah</label>
                                <input type="number" id="jumlah" name="jumlah" min="1" max="{{ $masukan->alat->stok }}"
                                       value="1" class="form-control form-control-sm mr-2 lebar-80" required>
                                <button type="submit" class="btn btn-warning btn-sm"><i class="fas fa-tools"></i> Tahan</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
