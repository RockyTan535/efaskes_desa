@extends('layouts.'.$panel)

@section('title', 'Unit Ditahan')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'tahanan'])

    <p class="text-muted">
        Unit yang dikembalikan dalam kondisi rusak tidak masuk stok. Setelah diperbaiki atau diperiksa,
        kembalikan ke stok dari halaman ini.
    </p>

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Alat</th>
                        <th>Kategori</th>
                        <th>Ditahan</th>
                        <th>Tersedia</th>
                        <th width="260">Aksi</th>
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
        ajax: '{{ route($panel.'.tahanan.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'nama_alat', name: 'nama_alat' },
            { data: 'kategori', name: 'kategori', orderable: false, searchable: false },
            { data: 'ditahan', name: 'ditahan', searchable: false },
            { data: 'stok', name: 'stok', searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush