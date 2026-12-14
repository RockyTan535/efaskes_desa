@extends('layouts.admin')

@section('title', 'Log Aktivitas')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'log-aktivitas', 'filter' => ['#f-grup' => 'grup', '#f-dari' => 'dari', '#f-sampai' => 'sampai']])

    <p class="text-muted">
        Catatan perubahan stok, peran, password, peminjaman dan pengaturan. Hanya Admin yang dapat melihat halaman ini.
        Pemesanan yang dibatalkan juga tercatat di sini karena datanya dihapus dari daftar pemesanan.
    </p>

    <div class="card">
        <div class="card-body pb-2">
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="f-grup" class="small mb-1">Jenis</label>
                    <select id="f-grup" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\LogAktivitas::GRUP as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="f-dari" class="small mb-1">Dari tanggal</label>
                    <input type="date" id="f-dari" class="form-control form-control-sm">
                </div>
                <div class="form-group col-md-3">
                    <label for="f-sampai" class="small mb-1">Sampai tanggal</label>
                    <input type="date" id="f-sampai" class="form-control form-control-sm">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="40">No</th>
                        <th>Waktu</th>
                        <th>Pelaku</th>
                        <th>Aksi</th>
                        <th>Keterangan</th>
                        <th>IP</th>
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
        order: [[1, 'desc']],
        ajax: {
            url: '{{ route('admin.log-aktivitas.index') }}',
            data: function (d) {
                d.grup   = $('#f-grup').val();
                d.dari   = $('#f-dari').val();
                d.sampai = $('#f-sampai').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at', searchable: false },
            { data: 'pelaku', name: 'pelaku' },
            { data: 'aksi_label', name: 'aksi', searchable: false },
            { data: 'deskripsi', name: 'deskripsi' },
            { data: 'ip_address', name: 'ip_address', orderable: false, searchable: false }
        ]
    });

    $('#f-grup, #f-dari, #f-sampai').on('change', function () { tabel.ajax.reload(); });
});
</script>
@endpush
