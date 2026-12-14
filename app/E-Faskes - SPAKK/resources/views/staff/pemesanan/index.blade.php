@extends('layouts.'.$panel)

@section('title', 'Pemesanan')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'pemesanan'])

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>No. Pemesanan</th>
                        <th>Warga</th>
                        <th>Telepon</th>
                        <th>Verifikasi</th>
                        <th>Alat</th>
                        <th>Batas Ambil</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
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
        scrollX: true,
        order: [[6, 'asc']],
        ajax: '{{ route($panel.'.pemesanan.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_booking', name: 'no_booking' },
            { data: 'warga', name: 'warga', orderable: false },
            { data: 'telepon', name: 'telepon', orderable: false, searchable: false },
            { data: 'verifikasi', name: 'verifikasi', orderable: false, searchable: false },
            { data: 'alat', name: 'alat', orderable: false, searchable: false },
            { data: 'batas_ambil', name: 'batas_ambil', searchable: false },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush