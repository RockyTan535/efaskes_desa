@extends('layouts.'.$panel)

@section('title', $mode === 'Pinjam' ? 'Sedang Dipinjam' : 'Riwayat Pengembalian')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => $mode === 'Pinjam' ? 'pinjam' : 'riwayat'])

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    @if ($mode === 'Pinjam')
                        <tr>
                            <th width="40">No</th><th>No. Pinjam</th><th>Warga</th><th>Alat</th>
                            <th>No. Seri</th><th>Jatuh Tempo</th><th>Keadaan</th><th width="110">Aksi</th>
                        </tr>
                    @else
                        <tr>
                            <th width="40">No</th><th>No. Pinjam</th><th>Warga</th><th>Alat</th>
                            <th>No. Seri</th><th>Dikembalikan</th><th>Kondisi</th>
                            <th>Telat (hari)</th><th>Denda</th><th>Status</th>
                        </tr>
                    @endif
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
        ajax: '{{ route($panel.($mode === 'Pinjam' ? '.pinjam.index' : '.pinjam.riwayat')) }}',
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'no_pinjam', name: 'no_pinjam', orderable: false },
            { data: 'warga', name: 'warga', orderable: false },
            { data: 'nama_alat', name: 'nama_alat', orderable: false },
            { data: 'no_seri', name: 'no_seri' },
            @if ($mode === 'Pinjam')
            { data: 'jatuh_tempo', name: 'jatuh_tempo', searchable: false },
            { data: 'keadaan', name: 'keadaan', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
            @else
            { data: 'tgl_kembali', name: 'tgl_kembali', searchable: false },
            { data: 'kondisi_kembali', name: 'kondisi_kembali', searchable: false },
            { data: 'hari_terlambat', name: 'hari_terlambat', searchable: false },
            { data: 'denda', name: 'denda', searchable: false },
            { data: 'status_denda', name: 'status_denda', searchable: false }
            @endif
        ]
    });
});
</script>
@endpush