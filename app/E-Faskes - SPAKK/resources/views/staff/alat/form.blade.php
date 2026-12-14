@extends('layouts.'.$panel)

@section('title', $alat->exists ? 'Edit Alat Kesehatan' : 'Tambah Alat Kesehatan')

@section('content')
@php($adalahAdmin = $panel === 'admin')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <form action="{{ $alat->exists ? route($panel.'.alat-kesehatan.update', $alat->id) : route($panel.'.alat-kesehatan.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if ($alat->exists) @method('PUT') @endif

                <div class="card-body">
                    <div class="form-group">
                        <label for="nama_alat">Nama Alat</label>
                        <input type="text" id="nama_alat" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}"
                               class="form-control @error('nama_alat') is-invalid @enderror" required autofocus>
                        @error('nama_alat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori_id">Kategori</label>
                        <select id="kategori_id" name="kategori_id"
                                class="form-control @error('kategori_id') is-invalid @enderror" required>
                            <option value="">-- Pilih kategori --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(old('kategori_id', $alat->kategori_id) == $k->id)>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $alat->deskripsi) }}</textarea>
                        @error('deskripsi')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="row">
                        <div class="{{ $adalahAdmin ? 'col-md-6' : 'col-md-12' }}">
                            <div class="form-group">
                                <label for="jumlah_total">Jumlah Total</label>
                                <input type="number" min="0" id="jumlah_total" name="jumlah_total"
                                       value="{{ old('jumlah_total', $alat->exists ? $alat->jumlah_total : 0) }}"
                                       class="form-control @error('jumlah_total') is-invalid @enderror" required>
                                @error('jumlah_total')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                @if ($alat->exists)
                                    <small class="text-muted">
                                        Tersedia {{ $alat->stok }}, dipesan {{ $alat->dibooking }}, dipinjam {{ $alat->dipinjam }}, ditahan {{ $alat->ditahan }}.
                                    </small>
                                @endif
                            </div>
                        </div>

                        {{-- Only an Admin can set the daily tariff --}}
                        @if ($adalahAdmin)
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tarif_denda_harian">Tarif Denda per Hari (Rp)</label>
                                    <input type="number" min="0" id="tarif_denda_harian" name="tarif_denda_harian"
                                           value="{{ old('tarif_denda_harian', $alat->tarif_denda_harian ?? 0) }}"
                                           class="form-control @error('tarif_denda_harian') is-invalid @enderror" required>
                                    @error('tarif_denda_harian')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="foto">Foto (JPG atau PNG, maks. 2 MB)</label>
                        @if ($alat->foto)
                            <div class="mb-2">
                                <img src="{{ $alat->foto_url }}" alt="" class="img-thumbnail foto-90">
                            </div>
                        @endif
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png"
                               class="form-control-file @error('foto') is-invalid @enderror">
                        @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    </div>

                    @unless ($adalahAdmin)
                        <p class="text-muted mb-0"><small>Tarif denda per hari memakai nilai bawaan dari Pengaturan; hanya Admin yang dapat mengubahnya.</small></p>
                    @endunless
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route($panel.'.alat-kesehatan.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
