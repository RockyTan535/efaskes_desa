@extends('layouts.'.$panel)

@section('title', 'Kotak Masuk')

@section('content')
    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'masukan', 'filter' => ['#f-status' => 'status', '#f-jenis' => 'jenis', '#f-kategori' => 'kategori', '#f-sentimen' => 'sentimen', '#f-alat' => 'alat_id']])

    <div class="card">
        <div class="card-body pb-2">
            <div class="form-row">
                <div class="form-group col-md-2">
                    <label for="f-status" class="small mb-1">Status</label>
                    <select id="f-status" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Masukan::STATUS as $s)
                            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="f-jenis" class="small mb-1">Jenis</label>
                    <select id="f-jenis" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Masukan::JENIS as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="f-kategori" class="small mb-1">Kategori keluhan</label>
                    <select id="f-kategori" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Masukan::KATEGORI as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="f-sentimen" class="small mb-1">Penilaian ulasan</label>
                    <select id="f-sentimen" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach (\App\Models\Masukan::SENTIMEN as $k => $label)
                            <option value="{{ $k }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="f-alat" class="small mb-1">Alat</label>
                    <select id="f-alat" class="form-control form-control-sm">
                        <option value="">Semua</option>
                        @foreach ($daftarAlat as $a)
                            <option value="{{ $a->id }}">{{ $a->nama_alat }}</option>
                        @endforeach
                    </select>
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
                        <th>Diterima</th>
                        <th>Warga</th>
                        <th>Alat</th>
                        <th>Jenis</th>
                        <th>Rincian</th>
                        <th>Status</th>
                        <th width="90">Aksi</th>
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
            url: '{{ route($panel.'.masukan.index') }}',
            data: function (d) {
                d.status   = $('#f-status').val();
                d.jenis    = $('#f-jenis').val();
                d.kategori = $('#f-kategori').val();
                d.sentimen = $('#f-sentimen').val();
                d.alat_id  = $('#f-alat').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'created_at', name: 'created_at', searchable: false },
            { data: 'warga', name: 'warga', orderable: false },
            { data: 'nama_alat', name: 'nama_alat', orderable: false },
            { data: 'jenis_html', name: 'jenis_html', orderable: false, searchable: false },
            { data: 'rincian', name: 'rincian', orderable: false, searchable: false },
            { data: 'status_html', name: 'status_html', orderable: false, searchable: false },
            { data: 'aksi', name: 'aksi', orderable: false, searchable: false }
        ]
    });

    $('#f-status, #f-jenis, #f-kategori, #f-sentimen, #f-alat').on('change', function () {
        tabel.ajax.reload();
    });
});
</script>
@endpush
