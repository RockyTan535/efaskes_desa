@extends('layouts.panel')

@section('sidebar_class', 'sidebar-dark-success')

@section('menu')
    @include('partials.menu-staff', ['panel' => 'petugas'])
@endsection
