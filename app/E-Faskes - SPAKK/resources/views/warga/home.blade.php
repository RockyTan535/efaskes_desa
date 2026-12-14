@extends('layouts.warga')

@section('title', 'Beranda Warga')

@section('content')
    <div class="d-flex align-items-center mb-3">
        <img src="{{ auth()->user()->foto_url }}" alt="" class="img-circle foto-48 mr-3">
        <div>
            <h3 class="mb-0">Halo, {{ auth()->user()->name }}</h3>
            <small class="text-muted">E-Faskes Desa</small>
        </div>
        <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="" height="44" class="ml-auto d-none d-sm-block" style="width:auto;">
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Status akun</h5>
            @if (auth()->user()->isTerverifikasi())
                <span class="badge badge-success">Terverifikasi</span>
                <small class="text-muted">sejak {{ auth()->user()->terverifikasi_pada->translatedFormat('d F Y') }}</small>
            @else
                <span class="badge badge-warning">Belum terverifikasi</span>
                <p class="mb-0 mt-2 text-muted">
                    Petugas akan memeriksa identitas Anda saat pengambilan alat pertama.
                    Anda tetap dapat melakukan pemesanan.
                </p>
            @endif
        </div>
    </div>

    <div class="row mb-3">
        @foreach ([
            ['Keranjang', $jumlahKeranjang, 'shopping-cart', route('warga.keranjang')],
            ['Pemesanan aktif', $jumlahPemesanan, 'clipboard-list', route('warga.pemesanan.index')],
            ['Sedang dipinjam', $jumlahPinjam, 'hand-holding-medical', route('warga.pinjaman')],
            ['Segera jatuh tempo atau terlambat', $jumlahSegera, 'hourglass-half', route('warga.pinjaman')],
        ] as [$label, $angka, $ikon, $url])
            <div class="col-6 col-md-3 mb-2">
                <a href="{{ $url }}" class="card h-100 text-center text-body text-decoration-none">
                    <div class="card-body">
                        <i class="fas fa-{{ $ikon }} text-muted"></i>
                        <div class="h3 mb-0">{{ $angka }}</div>
                        <small class="text-muted">{{ $label }}</small>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="list-group">
        <a href="{{ route('katalog') }}" class="list-group-item list-group-item-action">
            <i class="fas fa-search mr-2"></i> Lihat katalog alat kesehatan
        </a>
        <a href="{{ route('warga.profil') }}" class="list-group-item list-group-item-action">
            <img src="{{ auth()->user()->foto_url }}" alt="" class="img-circle foto-25 mr-2"> Profil saya
        </a>
        <a href="{{ route('warga.password') }}" class="list-group-item list-group-item-action">
            <i class="fas fa-key mr-2"></i> Ganti password
        </a>
    </div>
@endsection