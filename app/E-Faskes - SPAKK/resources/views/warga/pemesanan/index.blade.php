@extends('layouts.warga')

@section('title', 'Pemesanan Saya')

@section('content')
    <h3 class="mb-3">Pemesanan Saya</h3>

    @unless (auth()->user()->isTerverifikasi())
        <div class="alert alert-info">
            Petugas akan memeriksa identitas Anda saat pengambilan pertama. Bawa kartu identitas asli.
        </div>
    @endunless

    @forelse ($bookings as $b)
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $b->no_booking }}</strong>
                @if ($b->lewatBatas())
                    <span class="badge badge-danger">Melewati batas ambil</span>
                @else
                    <span class="badge badge-success">Aktif</span>
                @endif
            </div>
            <div class="card-body">
                <p class="mb-2">
                    Dipesan {{ $b->tgl_booking->translatedFormat('d F Y H:i') }}.
                    Ambil sebelum <strong>{{ $b->batas_ambil->translatedFormat('d F Y H:i') }}</strong>
                    @unless ($b->lewatBatas())
                        ({{ $b->batas_ambil->diffForHumans() }})
                    @endunless
                </p>

                <ul class="mb-3">
                    @foreach ($b->detail as $d)
                        <li>{{ $d->alat->nama_alat }} &times; {{ $d->jumlah }}</li>
                    @endforeach
                </ul>

                <a href="{{ route('warga.pemesanan.bukti', $b->id) }}" target="_blank"
                   class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-file-pdf"></i> Cetak Bukti
                </a>
                <form action="{{ route('warga.pemesanan.batal', $b->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Batalkan pemesanan ini? Stok akan dikembalikan.')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fas fa-times"></i> Batalkan
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-secondary">
            Belum ada pemesanan aktif. <a href="{{ route('katalog') }}">Lihat katalog</a>.
        </div>
    @endforelse
@endsection