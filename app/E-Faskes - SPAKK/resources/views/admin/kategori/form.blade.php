@extends('layouts.admin')

@section('title', $kategori->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <form action="{{ $kategori->exists ? route('admin.kategori.update', $kategori->id) : route('admin.kategori.store') }}"
                  method="POST">
                @csrf
                @if ($kategori->exists) @method('PUT') @endif

                <div class="card-body">
                    <div class="form-group">
                        <label for="nama_kategori">Nama Kategori</label>
                        <input type="text" id="nama_kategori" name="nama_kategori"
                               value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                               class="form-control @error('nama_kategori') is-invalid @enderror" required autofocus>
                        @error('nama_kategori')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection