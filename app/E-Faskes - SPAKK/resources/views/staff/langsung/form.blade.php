@extends('layouts.'.$panel)

@section('title', 'Pinjam Langsung')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route($panel.'.langsung.simpan') }}" method="POST">
        @csrf

        <div class="card">
            <div class="card-header"><h3 class="card-title">1. Warga</h3></div>
            <div class="card-body">
                <div class="custom-control custom-radio custom-control-inline">
                    <input type="radio" id="mode-ada" name="mode" value="ada" class="custom-control-input"
                           @checked(old('mode', 'ada') === 'ada')>
                    <label class="custom-control-label" for="mode-ada">Warga yang sudah terdaftar</label>
                </div>
                <div class="custom-control custom-radio custom-control-inline">
                    <input type="radio" id="mode-baru" name="mode" value="baru" class="custom-control-input"
                           @checked(old('mode') === 'baru')>
                    <label class="custom-control-label" for="mode-baru">Daftarkan warga baru</label>
                </div>

                <div id="blok-ada" class="mt-3">
                    <select name="warga_id" class="form-control">
                        <option value="">-- Pilih warga --</option>
                        @foreach ($wargas as $w)
                            <option value="{{ $w->id }}" @selected(old('warga_id') == $w->id)>
                                {{ $w->name }}{{ $w->telepon ? ' ('.$w->telepon.')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="blok-baru" class="mt-3">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="telepon">Nomor telepon</label>
                            <input type="text" id="telepon" name="telepon" value="{{ old('telepon') }}" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat" name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="rt">RT (opsional)</label>
                            <input type="text" id="rt" name="rt" value="{{ old('rt') }}" class="form-control">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="rw">RW (opsional)</label>
                            <input type="text" id="rw" name="rw" value="{{ old('rw') }}" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label for="email">Email (opsional)</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control">
                        </div>
                    </div>
                    <small class="text-muted">
                        Tanpa email, warga belum dapat masuk secara online sampai Admin menambahkan email dan password.
                    </small>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title">2. Alat dan jumlah</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr><th>Alat</th><th>Kategori</th><th>Tersedia</th><th class="lebar-120">Jumlah</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($alats as $a)
                            <tr>
                                <td>{{ $a->nama_alat }}</td>
                                <td>{{ $a->kategori->nama_kategori }}</td>
                                <td>{{ $a->stok }}</td>
                                <td>
                                    <input type="number" name="jumlah[{{ $a->id }}]" min="0" max="{{ $a->stok }}"
                                           value="{{ old('jumlah.'.$a->id, 0) }}" class="form-control form-control-sm">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <button type="submit" class="btn btn-success">
            <i class="fas fa-arrow-right"></i> Lanjut ke Pengambilan
        </button>
    </form>
@endsection

@push('scripts')
<script>
$(function () {
    function ubahMode() {
        var baru = $('input[name=mode]:checked').val() === 'baru';
        $('#blok-ada').toggle(!baru);
        $('#blok-baru').toggle(baru);
    }
    $('input[name=mode]').on('change', ubahMode);
    ubahMode();
});
</script>
@endpush