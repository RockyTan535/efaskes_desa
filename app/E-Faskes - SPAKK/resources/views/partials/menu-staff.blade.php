{{--
    Sidebar menu for Admin and Petugas, drawn from one list. Pass 'panel' (admin or petugas).
    The group that holds the current page opens by itself; the sidebar is an accordion,
    so only one group is open at a time.
--}}
@php
    $adalahAdmin = $panel === 'admin';
    $baru = (int) ($jumlahMasukanBaru ?? 0);

    // Is the current route one of these (names without the panel prefix)?
    $aktif = fn (string ...$nama) => request()->routeIs(...array_map(fn ($n) => $panel.'.'.$n, $nama));
    $laporanAktif = fn (string $jenis) => request()->is($panel.'/laporan/'.$jenis);

    // label, url, active, optional badge
    $grup = [
        'peminjaman' => [
            'kunci' => 'peminjaman', 'label' => 'Peminjaman', 'ikon' => 'hand-holding-medical',
            'item'  => [
                ['Pemesanan', route($panel.'.pemesanan.index'), $aktif('pemesanan.*')],
                ['Pinjam Langsung', route($panel.'.langsung'), $aktif('langsung*')],
                ['Sedang Dipinjam', route($panel.'.pinjam.index'), $aktif('pinjam.index', 'pinjam.kembali*')],
                ['Jatuh Tempo', route($panel.'.jatuh-tempo.index'), $aktif('jatuh-tempo.*')],
                ['Perpanjangan', route($panel.'.perpanjangan.index'), $aktif('perpanjangan.*')],
                ['Riwayat Pengembalian', route($panel.'.pinjam.riwayat'), $aktif('pinjam.riwayat')],
            ],
        ],
        'alat-stok' => [
            'kunci' => 'alat-stok', 'label' => 'Alat & Stok', 'ikon' => 'wheelchair',
            'item'  => [
                ['Alat Kesehatan', route($panel.'.alat-kesehatan.index'), $aktif('alat-kesehatan.*')],
                ['Kategori', route($panel.'.kategori.index'), $aktif('kategori.*')],
                ['Unit Ditahan', route($panel.'.tahanan.index'), $aktif('tahanan.*')],
            ],
        ],
        'masukan' => [
            'kunci' => 'masukan', 'label' => 'Masukan', 'ikon' => 'inbox', 'lencana' => $baru,
            'item'  => [
                ['Kotak Masuk', route($panel.'.masukan.index'), $aktif('masukan.*'), $baru],
                ['Performa Alat', route($panel.'.performa.index'), $aktif('performa.*')],
            ],
        ],
        'laporan' => [
            'kunci' => 'laporan', 'label' => 'Laporan', 'ikon' => 'file-alt',
            'item'  => [
                ['Peminjaman', route($panel.'.laporan', 'peminjaman'), $laporanAktif('peminjaman')],
                ['Denda', route($panel.'.laporan', 'denda'), $laporanAktif('denda')],
                ['Penggunaan Alat', route($panel.'.laporan', 'penggunaan'), $laporanAktif('penggunaan')],
            ],
        ],
    ];

    if ($adalahAdmin) {
        $grup['sistem'] = [
            'kunci' => 'sistem', 'label' => 'Sistem', 'ikon' => 'cogs',
            'item'  => [
                ['Pengaturan', route('admin.pengaturan'), $aktif('pengaturan*')],
                ['Log Aktivitas', route('admin.log-aktivitas.index'), $aktif('log-aktivitas.*')],
            ],
        ];
    }
@endphp

<li class="nav-item">
    <a href="{{ route($panel.'.dashboard') }}" @class(['nav-link', 'active' => $aktif('dashboard')])>
        <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
    </a>
</li>

@include('partials.menu-staff-grup', ['g' => $grup['peminjaman']])

{{-- Denda stays a single entry --}}
<li class="nav-item">
    <a href="{{ route($panel.'.denda.index') }}" @class(['nav-link', 'active' => $aktif('denda.*')])>
        <i class="nav-icon fas fa-coins"></i><p>Denda</p>
    </a>
</li>

@include('partials.menu-staff-grup', ['g' => $grup['alat-stok']])

{{-- The account list is a single entry: Pengguna for Admin, Warga for Petugas --}}
<li class="nav-item">
    <a href="{{ $adalahAdmin ? route('admin.pengguna.index') : route('petugas.warga.index') }}"
       @class(['nav-link', 'active' => $aktif($adalahAdmin ? 'pengguna.*' : 'warga.*')])>
        <i class="nav-icon fas fa-users"></i><p>{{ $adalahAdmin ? 'Pengguna' : 'Warga' }}</p>
    </a>
</li>

@include('partials.menu-staff-grup', ['g' => $grup['masukan']])
@include('partials.menu-staff-grup', ['g' => $grup['laporan']])

@if ($adalahAdmin)
    @include('partials.menu-staff-grup', ['g' => $grup['sistem']])
@endif
