<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog') | {{ config('app.name') }}</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/efaskes.css') }}">
    @stack('styles')
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-md navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('katalog') }}">
            <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="" height="32" class="d-inline-block align-top mr-1" style="width:auto;"> E-Faskes Desa
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#menuUtama"
                aria-controls="menuUtama" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('katalog') }}">Katalog</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                @else
                    @if (auth()->user()->isWarga())
                        <li class="nav-item"><a class="nav-link" href="{{ route('warga.home') }}">Beranda</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('warga.keranjang') }}">
                                <i class="fas fa-shopping-cart"></i> Keranjang
                                @if (($jumlahKeranjang ?? 0) > 0)
                                    <span class="badge badge-light">{{ $jumlahKeranjang }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('warga.pemesanan.index') }}">
                                <i class="fas fa-clipboard-list"></i> Pemesanan
                                @if (($jumlahPemesanan ?? 0) > 0)
                                    <span class="badge badge-light">{{ $jumlahPemesanan }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('warga.pinjaman') }}">
                                <i class="fas fa-hand-holding-medical"></i> Pinjaman
                                @if (($jumlahPinjam ?? 0) > 0)
                                    <span class="badge badge-light">{{ $jumlahPinjam }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('warga.profil') }}">
                                <img src="{{ auth()->user()->foto_url }}" alt="" class="img-circle foto-25 mr-1"> {{ auth()->user()->name }}
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route(auth()->user()->homeRoute()) }}">
                                Ke Panel {{ auth()->user()->peran }}
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Keluar</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @include('partials.pesan')

    @yield('content')
</main>

<footer class="text-center text-muted py-4 small">
    <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="" height="40" class="mb-2" style="width:auto;"><br>
    <strong>{{ $klinik['nama'] ?? 'E-Faskes Desa' }}</strong><br>
    {{ $klinik['alamat'] ?? '' }}<br>
    @if (! empty($klinik['telepon'])) Telp {{ $klinik['telepon'] }} @endif
    @if (! empty($klinik['jam'])) &middot; Jam layanan: {{ $klinik['jam'] }} @endif
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>