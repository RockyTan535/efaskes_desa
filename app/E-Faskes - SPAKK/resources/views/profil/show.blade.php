@extends('layouts.'.$panel)

@section('title', 'Profil Saya')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body text-center">
                <img src="{{ $user->foto_url }}" alt="Foto profil" class="img-circle mb-2 foto-110">
                <h4>{{ $user->name }}</h4>
                <p class="text-muted mb-0">{{ $user->peran }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <form action="{{ route($panel.'.profil.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="3"
                                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto (JPG atau PNG, maks. 2 MB)</label>
                        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png"
                               class="form-control-file @error('foto') is-invalid @enderror">
                        @error('foto')<span class="invalid-feedback d-block">{{ $message }}</span>@enderror
                    </div>
                    
                    <div class="form-group">
    <label for="telepon">Nomor Telepon</label>
    <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $user->telepon) }}"
           placeholder="08xxxxxxxxxx" class="form-control @error('telepon') is-invalid @enderror">
    @error('telepon')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>

@if ($user->isWarga())
    <div class="form-row">
        <div class="form-group col-6">
            <label for="rt">RT</label>
            <input type="text" id="rt" name="rt" value="{{ old('rt', $user->rt) }}"
                   class="form-control @error('rt') is-invalid @enderror">
            @error('rt')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
        <div class="form-group col-6">
            <label for="rw">RW</label>
            <input type="text" id="rw" name="rw" value="{{ old('rw', $user->rw) }}"
                   class="form-control @error('rw') is-invalid @enderror">
            @error('rw')<span class="invalid-feedback">{{ $message }}</span>@enderror
        </div>
    </div>
@endif
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection