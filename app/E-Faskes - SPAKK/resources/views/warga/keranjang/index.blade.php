@extends('layouts.warga')

@section('title', 'Keranjang')

@section('content')
    <h3 class="mb-2">Keranjang</h3>
    <p class="text-muted">
        Jenis alat yang menunggu diambil (keranjang dan pemesanan aktif):
        <strong>{{ $terpakai }}</strong> dari batas <strong>{{ $batas }}</strong>.
    </p>

    @if ($items->isEmpty())
        <div class="alert alert-secondary">
            Keranjang masih kosong. <a href="{{ route('katalog') }}">Lihat katalog</a>.
        </div>
    @else
        <div class="table-responsive">
            <table class="table bg-white">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Tersedia</th>
                        <th class="lebar-170">Jumlah</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item->alat->foto_url }}" alt="" class="rounded mr-2 foto-48">
                                    <div>
                                        <a href="{{ route('katalog.show', $item->alat->id) }}">{{ $item->alat->nama_alat }}</a><br>
                                        <small class="text-muted">{{ $item->alat->kategori->nama_kategori }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($item->jumlah > $item->alat->stok)
                                    <span class="badge badge-danger">Stok tinggal {{ $item->alat->stok }}</span>
                                @else
                                    {{ $item->alat->stok }}
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('warga.keranjang.update', $item->id) }}" method="POST" class="form-inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="jumlah" min="1" value="{{ $item->jumlah }}"
                                           class="form-control form-control-sm mr-1 lebar-70">
                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan jumlah">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="text-right">
                                <form action="{{ route('warga.keranjang.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus dari keranjang?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="{{ route('warga.keranjang.checkout') }}" method="POST">
            @csrf
            <p class="text-muted">
                Setelah selesai, alat ditahan untuk Anda selama {{ $masaAmbil }} jam.
                Ambil ke klinik sebelum batas waktu tersebut.
            </p>
            <button type="submit" class="btn btn-success">
                <i class="fas fa-check-circle"></i> Selesai Pemesanan
            </button>
            @if ($terpakai >= $batas)
                <button type="button" class="btn btn-link" disabled>Tambah alat lain</button>
                <small class="text-muted">Batas {{ $batas }} jenis alat sudah tercapai.</small>
            @else
                <a href="{{ route('katalog') }}" class="btn btn-link">Tambah alat lain</a>
            @endif
        </form>
    @endif
@endsection