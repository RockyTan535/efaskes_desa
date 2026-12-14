@extends('layouts.public')

@section('title', 'Katalog Alat Kesehatan')

@section('content')
    <h3 class="mb-1">Katalog Alat Kesehatan</h3>
    <p class="text-muted">Cek ketersediaan alat sebelum datang ke posyandu atau puskesmas.</p>

    <form method="GET" action="{{ route('katalog') }}" class="form-row mb-4">
        <div class="col-md-5 mb-2">
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control"
                   placeholder="Cari nama alat...">
        </div>
        <div class="col-md-4 mb-2">
            <select name="kategori" class="form-control">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 mb-2">
            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Cari</button>
        </div>
    </form>

    <div class="row">
        @forelse ($daftar as $item)
            <div class="col-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <a href="{{ route('katalog.show', $item->id) }}">
                        <img src="{{ $item->foto_url }}" class="card-img-top foto-kartu" alt="{{ $item->nama_alat }}">
                    </a>
                    <div class="card-body">
                        <h6 class="card-title mb-1">
                            <a href="{{ route('katalog.show', $item->id) }}" class="text-dark">{{ $item->nama_alat }}</a>
                        </h6>
                        <p class="mb-2"><span class="badge badge-secondary">{{ $item->kategori->nama_kategori }}</span></p>
                        @if ($item->stok > 0)
                            <span class="badge badge-success">Tersedia: {{ $item->stok }}</span>
                        @else
                            <span class="badge badge-danger">Tidak tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">Tidak ada alat yang cocok dengan pencarian Anda.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center">
        {{ $daftar->links('pagination::bootstrap-4') }}
    </div>
@endsection