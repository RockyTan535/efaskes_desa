@extends('layouts.'.$panel)

@section('title', 'Permintaan Perpanjangan')

@section('content')
    @include('partials.datatables')

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th><th>No. Pinjam</th><th>Warga</th><th>Alat</th>
                        <th>Jatuh Tempo Saat Ini</th><th>Diminta</th><th>Alasan</th><th width="190">Aksi</th>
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
        ajax: '{{ route($panel.'.perpanjangan.index') }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_pinjam', name: 'no_pinjam', orderable: false, searchable: false },
            { data: 'warga', name: 'warga', orderable: false, searchable: false },
            { data: 'nama_alat', name: 'nama_alat', orderable: false, searchable: false },
            { data: 'jatuh_tempo', name: 'jatuh_tempo', searchable: false },
            { data: 'perpanjangan_hari', name: 'perpanjangan_hari', searchable: false },
            { data: 'perpanjangan_alasan', name: 'perpanjangan_alasan', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });
});
</script>
@endpush