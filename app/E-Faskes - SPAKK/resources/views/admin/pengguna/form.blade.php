@extends('layouts.admin')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <form action="{{ $user->exists ? route('admin.pengguna.update', $user->id) : route('admin.pengguna.store') }}"
                  method="POST">
                @csrf
                @if ($user->exists) @method('PUT') @endif

                <div class="card-body">
                    <div class="form-group">
                        <label for="name">Nama</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required autofocus>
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
                        <textarea id="alamat" name="alamat" rows="2"
                                  class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                        @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        @php
    $daftarPeran = [
        \App\Models\User::ROLE_WARGA   => 'Warga',
        \App\Models\User::ROLE_PETUGAS => 'Petugas',
        \App\Models\User::ROLE_ADMIN   => 'Admin',
    ];
@endphp
<div class="form-group">
    <label for="role_id">Peran</label>
    <select id="role_id" name="role_id" class="form-control @error('role_id') is-invalid @enderror" required>
        @foreach ($daftarPeran as $nilai => $label)
            <option value="{{ $nilai }}"
                @selected(old('role_id', $user->role_id ?? \App\Models\User::ROLE_WARGA) == $nilai)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('role_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
</div>
                    </div>

                    <div class="form-group">
                        <label for="password">
                            Password {{ $user->exists ? '(kosongkan jika tidak diubah)' : '(minimal 8 karakter)' }}
                        </label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               {{ $user->exists ? '' : 'required' }}>
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>

                    <div class="custom-control custom-checkbox">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                               @checked((bool) old('is_active', $user->exists ? $user->is_active : true))>
                        <label class="custom-control-label" for="is_active">Akun aktif</label>
                    </div>
                    <div class="custom-control custom-checkbox mt-2">
    <input type="hidden" name="terverifikasi" value="0">
    <input type="checkbox" class="custom-control-input" id="terverifikasi" name="terverifikasi" value="1"
           @checked((bool) old('terverifikasi', $user->exists ? $user->isTerverifikasi() : false))>
    <label class="custom-control-label" for="terverifikasi">Warga terverifikasi (identitas sudah dicek petugas)</label>
</div>
<small class="text-muted">Hanya berlaku untuk peran Warga.</small>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-default">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection