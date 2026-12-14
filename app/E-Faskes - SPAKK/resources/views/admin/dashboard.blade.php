@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="callout callout-info">
        <h5>Selamat datang, {{ auth()->user()->name }}</h5>
        <p class="mb-0">Ringkasan layanan peminjaman alat kesehatan.</p>
    </div>

    <h5 class="text-muted mb-2">Data</h5>
    <div class="row" data-baris="2">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'info', 'ikon' => 'wheelchair',
            'angka' => $totalAlat, 'label' => 'Jenis Alat Kesehatan',
            'url' => route('admin.alat-kesehatan.index'),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'success', 'ikon' => 'users',
            'angka' => $totalWarga, 'label' => 'Warga Terdaftar',
            'url' => route('admin.pengguna.index'),
        ])
    </div>

    <h5 class="text-muted mb-2 mt-2">Layanan berjalan</h5>
    <div class="row" data-baris="2">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'warning', 'ikon' => 'calendar-check',
            'angka' => $totalPemesanan, 'label' => 'Pemesanan Aktif',
            'url' => route('admin.pemesanan.index'),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-sm-6', 'warna' => 'danger', 'ikon' => 'hand-holding-medical',
            'angka' => $totalDipinjam, 'label' => 'Sedang Dipinjam',
            'url' => route('admin.pinjam.index'),
        ])
    </div>

    <h5 class="text-muted mb-2 mt-2">Perlu perhatian</h5>
    <div class="row" data-baris="3">
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'primary', 'ikon' => 'hourglass-half',
            'angka' => $segeraJatuhTempo, 'label' => 'Segera Jatuh Tempo',
            'url' => route('admin.jatuh-tempo.index', ['tampil' => 'segera']),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'danger', 'ikon' => 'exclamation-triangle',
            'angka' => $lewatJatuhTempo, 'label' => 'Lewat Jatuh Tempo',
            'url' => route('admin.jatuh-tempo.index', ['tampil' => 'lewat']),
        ])
        @include('partials.kartu-dashboard', [
            'kolom' => 'col-12 col-md-4', 'warna' => 'secondary', 'ikon' => 'inbox',
            'angka' => $masukanBaru, 'label' => 'Masukan Baru',
            'url' => route('admin.masukan.index', ['status' => 'Baru']),
        ])
    </div>
@endsection
