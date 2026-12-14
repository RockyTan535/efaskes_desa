@extends('layouts.'.$panel)

@section('title', 'Denda')

@section('content')
    @include('partials.datatables')

    <div class="row">
        <div class="col-md-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner"><h3>Rp {{ number_format($totalBelum, 0, ',', '.') }}</h3><p>Belum dibayar</p></div>
                <div class="icon"><i class="fas fa-hourglass-half"></i></div>
            </div>
        </div>
        <div class="col-md-4 col-6">
            <div class="small-box bg-success">
                <div class="inner"><h3>Rp {{ number_format($totalLunas, 0, ',', '.') }}</h3><p>Sudah diterima</p></div>
                <div class="icon"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <select id="filter-status" class="form-control form-control-sm d-inline-block w-auto">
                <option value="">Semua status</option>
                <option value="belum_bayar">Belum dibayar</option>
                <option value="lunas">Lunas</option>
            </select>
        </div>
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th><th>No. Pinjam</th><th>Warga</th><th>Alat</th>
                        <th>Telat (hari)</th><th>Denda</th><th>Status</th><th>Diterima</th><th width="140">Aksi</th>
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
        ajax: {
            url: '{{ route($panel.'.denda.index') }}',
            data: function (d) { d.status = $('#filter-status').val(); }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_pinjam', name: 'no_pinjam', orderable: false },
            { data: 'warga', name: 'warga', orderable: false },
            { data: 'nama_alat', name: 'nama_alat', orderable: false },
            { data: 'hari_terlambat', name: 'hari_terlambat', searchable: false },
            { data: 'denda', name: 'denda', searchable: false },
            { data: 'status_denda', name: 'status_denda', searchable: false },
            { data: 'diterima', name: 'diterima', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });

    $('#filter-status').on('change', function () { tabel.ajax.reload(); });
});
</script>
@endpush