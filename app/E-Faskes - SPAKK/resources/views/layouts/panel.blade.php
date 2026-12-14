@php($panel = auth()->user()->panel())
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

    @include('partials.favicon')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="{{ asset('css/efaskes.css') }}">
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto">
            {{-- Account menu: Profil, Ganti Password and Keluar --}}
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="menuAkun" role="button"
                   data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="{{ auth()->user()->foto_url }}" alt="" class="img-circle mr-1 foto-25">
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                    <span class="badge badge-info ml-1">{{ auth()->user()->peran }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="menuAkun">
                    <a href="{{ route($panel.'.profil') }}" class="dropdown-item">
                        <i class="fas fa-user-circle mr-2"></i> Profil
                    </a>
                    <a href="{{ route($panel.'.password') }}" class="dropdown-item">
                        <i class="fas fa-key mr-2"></i> Ganti Password
                    </a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar @yield('sidebar_class', 'sidebar-dark-primary') elevation-4">
        <a href="{{ route($panel.'.dashboard') }}" class="brand-link">
            <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="" class="brand-image" style="max-height:33px; width:auto; opacity:1;">
            <span class="brand-text font-weight-light">E-Faskes Desa</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-2 d-flex">
                <div class="image">
                    <img src="{{ auth()->user()->foto_url }}" class="img-circle elevation-2 foto-sidebar" alt="">
                </div>
                <div class="info">
                    <a href="{{ route($panel.'.profil') }}" class="d-block">{{ auth()->user()->name }}</a>
                </div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">
                    @yield('menu')
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <h1>@yield('title', 'Dashboard')</h1>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @include('partials.pesan')

                @yield('content')
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>E-Faskes Desa</strong> &mdash; Sistem Peminjaman Alat Kesehatan Komunitas
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2.0/dist/js/adminlte.min.js"></script>
@stack('scripts')
</body>
</html>