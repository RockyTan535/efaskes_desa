@extends('layouts.'.$panel)

@section('title', 'Proses Pengambilan')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-primary card-outline">
            <div class="card-body">
                <h5>{{ $booking->user->name }}</h5>
                <p class="mb-1"><i class="fas fa-phone"></i> {{ $booking->user->telepon ?: '-' }}</p>
                <p class="mb-1">
                    <i class="fas fa-map-marker-alt"></i> {{ $booking->user->alamat }}
                    @if ($booking->user->rt || $booking->user->rw)
                        (RT {{ $booking->user->rt ?: '-' }} / RW {{ $booking->user->rw ?: '-' }})
                    @endif
                </p>
                <p class="mb-1">Pemesanan: <strong>{{ $booking->no_booking }}</strong></p>
                <p class="mb-1">
                    Batas ambil: {{ $booking->batas_ambil->translatedFormat('d M Y H:i') }}
                    @if ($booking->lewatBatas())
                        <span class="badge badge-danger">Lewat batas</span>
                    @endif
                </p>
                <p class="mb-0">
                    @if ($booking->user->isTerverifikasi())
                        <span class="badge badge-success">Terverifikasi</span>
                    @else
                        <span class="badge badge-warning">Belum terverifikasi</span>
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route($panel.'.pemesanan.ambil.proses', $booking->id) }}" method="POST">
            @csrf

            @foreach ($booking->detail as $d)
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">{{ $d->alat->nama_alat }} &times; {{ $d->jumlah }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-inline mb-3">
                            <label class="mr-2">Lama peminjaman (hari)</label>
                            <input type="number" min="1" name="durasi[{{ $d->alat_id }}]"
                                   value="{{ old('durasi.'.$d->alat_id, $durasiDefault) }}"
                                   class="form-control form-control-sm lebar-90" required>
                        </div>

                        <table class="table table-sm mb-0">
                            <thead>
                                <tr><th width="30">#</th><th>No. seri</th><th>Kondisi</th><th>Catatan</th></tr>
                            </thead>
                            <tbody>
                                @for ($i = 0; $i < $d->jumlah; $i++)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            <input type="text" name="unit[{{ $d->alat_id }}][{{ $i }}][no_seri]"
                                                   value="{{ old('unit.'.$d->alat_id.'.'.$i.'.no_seri') }}"
                                                   class="form-control form-control-sm">
                                        </td>
                                        <td>
                                            <select name="unit[{{ $d->alat_id }}][{{ $i }}][kondisi]" class="form-control form-control-sm">
                                                @foreach (\App\Models\PinjamDetail::KONDISI_PINJAM as $kode => $label)
                                                    <option value="{{ $kode }}"
                                                        @selected(old('unit.'.$d->alat_id.'.'.$i.'.kondisi', 'baik') === $kode)>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="unit[{{ $d->alat_id }}][{{ $i }}][catatan]"
                                                   value="{{ old('unit.'.$d->alat_id.'.'.$i.'.catatan') }}"
                                                   class="form-control form-control-sm">
                                        </td>
                                    </tr>
                                @endfor
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            @unless ($booking->user->isTerverifikasi())
                <div class="custom-control custom-checkbox mb-3">
                    <input type="checkbox" class="custom-control-input" id="verifikasi" name="verifikasi" value="1">
                    <label class="custom-control-label" for="verifikasi">
                        Saya sudah memeriksa identitas asli warga (verifikasi pengambilan pertama)
                    </label>
                </div>
            @endunless

            <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Proses Pengambilan</button>
            <a href="{{ route($panel.'.pemesanan.index') }}" class="btn btn-default">Kembali</a>
        </form>
    </div>
</div>
@endsection