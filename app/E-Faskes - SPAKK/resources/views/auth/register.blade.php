<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | {{ config('app.name') }}</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/efaskes.css') }}">
</head>
<body class="hold-transition register-page">
<div class="register-box register-lebar">
    @include('partials.logo-auth', ['lebar' => 140])

    <div class="card">
        <div class="card-body register-card-body">
            <p class="login-box-msg py-0 mb-2">Daftar sebagai warga</p>

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="name">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}"
                               class="form-control form-control-sm @error('name') is-invalid @enderror" required autofocus>
                        @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control form-control-sm @error('email') is-invalid @enderror" required>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="telepon">Nomor telepon</label>
                        <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xxxxxxxxxx"
                               class="form-control form-control-sm @error('telepon') is-invalid @enderror" required>
                        @error('telepon')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-6 col-md-3">
                        <label for="rt">RT <span class="text-muted font-weight-normal">(opsional)</span></label>
                        <input type="text" id="rt" name="rt" value="{{ old('rt') }}"
                               class="form-control form-control-sm @error('rt') is-invalid @enderror">
                        @error('rt')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-6 col-md-3">
                        <label for="rw">RW <span class="text-muted font-weight-normal">(opsional)</span></label>
                        <input type="text" id="rw" name="rw" value="{{ old('rw') }}"
                               class="form-control form-control-sm @error('rw') is-invalid @enderror">
                        @error('rw')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="2"
                              class="form-control form-control-sm @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                    @error('alamat')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="password">Password <span class="text-muted font-weight-normal">(min. 8 karakter)</span></label>
                        <input type="password" id="password" name="password"
                               class="form-control form-control-sm @error('password') is-invalid @enderror" required>
                        @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-6">
                        <label for="password_confirmation">Ulangi password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control form-control-sm" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </form>

            <p class="mt-3 mb-1 small">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                &nbsp;&middot;&nbsp; <a href="{{ route('katalog') }}">&larr; Kembali ke katalog</a></p>
        </div>
    </div>
</div>
</body>
</html>