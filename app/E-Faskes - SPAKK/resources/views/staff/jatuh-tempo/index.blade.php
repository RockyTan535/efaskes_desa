@extends('layouts.'.$panel)

@section('title', 'Jatuh Tempo')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'jatuh-tempo', 'filter' => ['#f-tampil' => 'tampil']])

    <p class="text-muted">
        Unit yang masih dipinjam dan jatuh tempo dalam {{ $hari }} hari ke depan, atau sudah lewat jatuh tempo.
        Jumlah hari ini dapat diubah Admin di Pengaturan.
    </p>

    <div class="card">
        <div class="card-header">
            <select id="f-tampil" class="form-control form-control-sm d-inline-block w-auto">
                <option value="" {{ request('tampil') ? '' : 'selected' }}>Semua</option>
                <option value="segera" {{ request('tampil') === 'segera' ? 'selected' : '' }}>Segera jatuh tempo</option>
                <option value="lewat" {{ request('tampil') === 'lewat' ? 'selected' : '' }}>Sudah lewat jatuh tempo</option>
            </select>
        </div>
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th><th>No. Pinjam</th><th>Warga</th><th>Telepon</th><th>Alat</th>
                        <th>Jatuh Tempo</th><th>Keterangan</th><th width="110">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    var tabel = $('#tabel').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        order: [[5, 'asc']],
        ajax: {
            url: '{{ route($panel.'.jatuh-tempo.index') }}',
            data: function (d) { d.tampil = $('#f-tampil').val(); }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_pinjam', name: 'no_pinjam', orderable: false, searchable: false },
            { data: 'warga', name: 'warga', orderable: false },
            { data: 'telepon', name: 'telepon', orderable: false, searchable: false },
            { data: 'nama_alat', name: 'nama_alat', orderable: false },
            { data: 'jatuh_tempo', name: 'jatuh_tempo', searchable: false },
            { data: 'keterangan', name: 'keterangan', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });

    $('#f-tampil').on('change', function () { tabel.ajax.reload(); });
});
</script>
@endpush
