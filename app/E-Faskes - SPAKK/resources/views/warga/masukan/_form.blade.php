{{-- Shared feedback form. Pass $alat; pass $unit as well for a returned loan unit. --}}
@php($unit = $unit ?? null)

<form action="{{ route('warga.masukan.store') }}" method="POST">
    @csrf

    @if ($unit)
        <input type="hidden" name="pinjam_detail_id" value="{{ $unit->id }}">
    @else
        <input type="hidden" name="alat_id" value="{{ $alat->id }}">
    @endif

    <div class="form-group">
        <label class="d-block">Jenis masukan</label>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="jenis-ulasan" name="jenis" value="ulasan" class="custom-control-input"
                   {{ old('jenis') === 'ulasan' ? 'checked' : '' }}>
            <label class="custom-control-label" for="jenis-ulasan">Ulasan</label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="jenis-keluhan" name="jenis" value="keluhan" class="custom-control-input"
                   {{ old('jenis') === 'keluhan' ? 'checked' : '' }}>
            <label class="custom-control-label" for="jenis-keluhan">Keluhan</label>
        </div>
        @error('jenis') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    {{-- Review: positive or negative --}}
    <div class="form-group blok-ulasan">
        <label class="d-block">Penilaian</label>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="sentimen-positif" name="sentimen" value="positif" class="custom-control-input"
                   {{ old('sentimen') === 'positif' ? 'checked' : '' }}>
            <label class="custom-control-label text-success" for="sentimen-positif">
                <i class="fas fa-thumbs-up"></i> Positif
            </label>
        </div>
        <div class="custom-control custom-radio custom-control-inline">
            <input type="radio" id="sentimen-negatif" name="sentimen" value="negatif" class="custom-control-input"
                   {{ old('sentimen') === 'negatif' ? 'checked' : '' }}>
            <label class="custom-control-label text-danger" for="sentimen-negatif">
                <i class="fas fa-thumbs-down"></i> Negatif
            </label>
        </div>
        @error('sentimen') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    {{-- Complaint: category --}}
    <div class="form-group blok-keluhan">
        <label for="kategori">Kategori keluhan</label>
        <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach (\App\Models\Masukan::KATEGORI as $kunci => $label)
                <option value="{{ $kunci }}" {{ old('kategori') === $kunci ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="form-group blok-pesan">
        <label for="pesan">
            Pesan
            <span class="text-muted small blok-ulasan">(boleh dikosongkan)</span>
        </label>
        <textarea id="pesan" name="pesan" rows="4" maxlength="1000"
                  class="form-control @error('pesan') is-invalid @enderror"
                  placeholder="Ceritakan pengalaman Anda">{{ old('pesan') }}</textarea>
        @error('pesan') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-muted">Maksimal 1.000 karakter.</small>
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-paper-plane"></i> Kirim masukan
    </button>
</form>

@push('scripts')
<script>
$(function () {
    function sinkron() {
        var jenis = $('input[name=jenis]:checked').val();
        $('.blok-ulasan').toggle(jenis === 'ulasan');
        $('.blok-keluhan').toggle(jenis === 'keluhan');
        $('.blok-pesan').toggle(!!jenis);
    }
    $('input[name=jenis]').on('change', sinkron);
    sinkron();
});
</script>
@endpush
