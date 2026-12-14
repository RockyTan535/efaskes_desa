@extends('layouts.warga')

@section('title', 'Beri Masukan')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-transparent px-0">
            <li class="breadcrumb-item"><a href="{{ route('warga.pinjaman') }}">Pinjaman Saya</a></li>
            <li class="breadcrumb-item active" aria-current="page">Beri Masukan</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body">
            <h4>{{ $unit->alat->nama_alat }}</h4>
            <p class="text-muted">
                Dipinjam {{ $unit->pinjam->tgl_pinjam->translatedFormat('d M Y') }},
                dikembalikan {{ $unit->tgl_kembali?->translatedFormat('d M Y') }}.
                Masukan hanya dibaca oleh petugas klinik dan hanya dapat dikirim satu kali untuk unit ini.
            </p>

            @include('warga.masukan._form', ['unit' => $unit, 'alat' => $alat])
        </div>
    </div>
@endsection
