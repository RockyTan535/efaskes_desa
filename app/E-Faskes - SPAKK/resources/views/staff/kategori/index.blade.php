@extends('layouts.'.$panel)

@section('title', 'Kategori')

@section('content')
    @php($adalahAdmin = $panel === 'admin')

    @include('partials.datatables')
    @include('partials.ekspor', ['set' => 'kategori'])

    <div class="card">
        {{-- Only an Admin can add, edit or delete categories --}}
        @if ($adalahAdmin)
            <div class="card-header">
                <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Kategori
                </a>
            </div>
        @endif
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Kategori</th>
                        <th>Jumlah Alat</th>
                        @if ($adalahAdmin)
                            <th width="100">Aksi</th>
                        @endif
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    var kolom = [
        { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
        { data: 'nama_kategori', name: 'nama_kategori' },
        { data: 'alat_count', name: 'alat_count', searchable: false }
    ];

    @if ($adalahAdmin)
    kolom.push({ data: 'aksi', name: 'aksi', orderable: false, searchable: false });
    @endif

    $('#tabel').DataTable({
        processing: true,
        serverSide: true,
        ajax: '{{ route($panel.'.kategori.index') }}',
        columns: kolom
    });
});
</script>
@endpush
