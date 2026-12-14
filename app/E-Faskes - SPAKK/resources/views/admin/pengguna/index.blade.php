@extends('layouts.admin')

@section('title', 'Pengguna')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'pengguna'])

    <div class="card">
        <div class="card-header">
            <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Pengguna
            </a>
        </div>
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Verifikasi</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tabel').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route('admin.pengguna.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'peran', name: 'peran', orderable: false, searchable: false },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'verifikasi', name: 'verifikasi', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush