@extends('layouts.public')

@section('title', $alat->nama_alat)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('katalog') }}">Katalog</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $alat->nama_alat }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-5 mb-3">
            <img src="{{ $alat->foto_url }}" alt="{{ $alat->nama_alat }}" class="img-fluid rounded shadow-sm w-100 foto-detail">
        </div>

        <div class="col-md-7">
            <h2>{{ $alat->nama_alat }}</h2>
            <p><span class="badge badge-secondary">{{ $alat->kategori->nama_kategori }}</span></p>

            <p>{{ $alat->deskripsi ?: 'Belum ada deskripsi.' }}</p>

            @if ($alat->stok > 0)
                @guest
                    <a href="{{ route('pesan.login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Masuk untuk memesan
                    </a>
                @else
                    @if (auth()->user()->isWarga())
                        @if ($hambatan)
                            <button type="button" class="btn btn-secondary" disabled>
                                <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                            </button>
                            <p class="text-muted small mt-2">{{ $hambatan }}</p>
                        @else
                            <form action="{{ route('warga.keranjang.store') }}" method="POST" class="form-inline">
                                @csrf
                                <input type="hidden" name="alat_id" value="{{ $alat->id }}">
                                <label for="jumlah" class="mr-2">Jumlah</label>
                                <input type="number" id="jumlah" name="jumlah" min="1" max="{{ $alat->stok }}" value="1"
                                    class="form-control mr-2 lebar-90" required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        @endif
                    @endif
                @endguest
            @endif
        </div>
    </div>

    @auth
        @if (auth()->user()->isWarga())
            <div class="mt-4">
                <button class="btn btn-outline-secondary" type="button" data-toggle="collapse" data-target="#formMasukan"
                        aria-expanded="{{ $errors->any() ? 'true' : 'false' }}" aria-controls="formMasukan">
                    <i class="fas fa-comment-dots"></i> Beri masukan tentang alat ini
                </button>

                <div class="collapse {{ $errors->any() ? 'show' : '' }} mt-3" id="formMasukan">
                    <div class="card">
                        <div class="card-body">
                            <p class="text-muted small mb-3">
                                Ulasan atau keluhan Anda hanya dibaca oleh petugas klinik.
                            </p>
                            @include('warga.masukan._form', ['alat' => $alat])
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth
@endsection 