@extends('layouts.'.$panel)

@section('title', 'Alat Kesehatan')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'alat-kesehatan'])

    <div class="card">
        <div class="card-header">
            <a href="{{ route($panel.'.alat-kesehatan.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Tambah Alat
            </a>
        </div>
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Foto</th>
                        <th>Nama Alat</th>
                        <th>Kategori</th>
                        <th>Tersedia</th>
                        <th>Dipesan</th>
                        <th>Dipinjam</th>
                        <th>Ditahan</th>
                        <th>Total</th>
                        <th>Tarif/Hari</th>
                        <th width="80">Aksi</th>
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
        ajax: '{{ route($panel.'.alat-kesehatan.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'foto_img', name: 'foto_img', orderable: false, searchable: false },
            { data: 'nama_alat', name: 'nama_alat' },
            { data: 'kategori', name: 'kategori', orderable: false },
            { data: 'stok', name: 'stok', searchable: false },
            { data: 'dibooking', name: 'dibooking', searchable: false },
            { data: 'dipinjam', name: 'dipinjam', searchable: false },
            { data: 'ditahan', name: 'ditahan', searchable: false },
            { data: 'jumlah_total', name: 'jumlah_total', orderable: false, searchable: false },
            { data: 'tarif_denda_harian', name: 'tarif_denda_harian', searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush
