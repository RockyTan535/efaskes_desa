@extends('layouts.petugas')

@section('title', 'Dashboard')

@section('content')
    <div class="callout callout-success">
        <h5>Selamat datang, {{ auth()->user()->name }}</h5>
        <p class="mb-0">Ringkasan pekerjaan harian petugas.</p>
    </div>

    <h5 class="text-muted mb-2">Data</h5>
    <div class="row" data-baris="2">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'info', 'ikon' => 'wheelchair',
            'angka' => $totalAlat, 'label' => 'Jenis Alat Kesehatan',
            'url' => route('petugas.alat-kesehatan.index'),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'warning', 'ikon' => 'user-clock',
            'angka' => $wargaBelumVerifikasi, 'label' => 'Warga Belum Terverifikasi',
            'url' => route('petugas.warga.index'),
        ])
    </div>

    <h5 class="text-muted mb-2 mt-2">Layanan berjalan</h5>
    <div class="row" data-baris="2">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'success', 'ikon' => 'calendar-check',
            'angka' => $totalPemesanan, 'label' => 'Pemesanan Aktif',
            'url' => route('petugas.pemesanan.index'),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'danger', 'ikon' => 'hand-holding-medical',
            'angka' => $totalDipinjam, 'label' => 'Sedang Dipinjam',
            'url' => route('petugas.pinjam.index'),
        ])
    </div>

    <h5 class="text-muted mb-2 mt-2">Perlu perhatian</h5>
    <div class="row" data-baris="3">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'primary', 'ikon' => 'hourglass-half',
            'angka' => $segeraJatuhTempo, 'label' => 'Segera Jatuh Tempo',
            'url' => route('petugas.jatuh-tempo.index', ['tampil' => 'segera']),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'danger', 'ikon' => 'exclamation-triangle',
            'angka' => $lewatJatuhTempo, 'label' => 'Lewat Jatuh Tempo',
            'url' => route('petugas.jatuh-tempo.index', ['tampil' => 'lewat']),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'secondary', 'ikon' => 'inbox',
            'angka' => $masukanBaru, 'label' => 'Masukan Baru',
            'url' => route('petugas.masukan.index', ['status' => 'Baru']),
        ])
    </div>
@endsection
