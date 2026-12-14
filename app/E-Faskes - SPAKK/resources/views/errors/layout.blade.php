<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | {{ config('app.name') }}</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/efaskes.css') }}">
</head>
<body class="bg-light">
    <div class="container d-flex align-items-center justify-content-center text-center layar-penuh">
        <div>
            <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="{{ config('app.name') }}" class="mb-4" style="width:140px; max-width:60%; height:auto;">
            <div class="display-2 text-muted font-weight-bold">@yield('kode')</div>
            <h1 class="h3 mb-3">@yield('judul')</h1>
            <p class="text-muted mb-4">@yield('pesan')</p>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="fas fa-home"></i> Ke beranda</a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>
