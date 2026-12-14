@extends('layouts.'.$panel)

@section('title', 'Performa Alat')

@section('content')
    @include('partials.datatables')

    <p class="text-muted">
        Ringkasan ulasan dan keluhan per jenis alat. Persentase positif adalah ulasan positif dibagi seluruh ulasan.
    </p>

    <div class="card">
        <div class="card-body">
            <table id="tabel" class="table table-bordered table-striped w-100">
                <thead>
                    <tr>
                        <th>Alat</th>
                        <th>Kategori</th>
                        <th title="Jumlah ulasan">Ulasan</th>
                        <th><i class="fas fa-thumbs-up text-success"></i></th>
                        <th><i class="fas fa-thumbs-down text-danger"></i></th>
                        <th>% Positif</th>
                        <th>Keluhan</th>
                        @foreach (\App\Models\Masukan::KATEGORI as $label)
                            <th title="{{ $label }}">{{ \Illuminate\Support\Str::limit($label, 9, '') }}</th>
                        @endforeach
                        <th>Keluhan terakhir</th>
                        <th>Ditahan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($baris as $b)
                        <tr>
                            <td>{{ $b['alat']->nama_alat }}</td>
                            <td>{{ $b['alat']->kategori->nama_kategori }}</td>
                            <td>{{ $b['ulasan'] }}</td>
                            <td>{{ $b['positif'] }}</td>
                            <td>{{ $b['negatif'] }}</td>
                            <td data-order="{{ $b['persen'] ?? -1 }}">{{ $b['persen'] !== null ? $b['persen'].'%' : '-' }}</td>
                            <td>{{ $b['keluhan'] }}</td>
                            @foreach (array_keys(\App\Models\Masukan::KATEGORI) as $k)
                                <td>{{ $b['perKategori']->get($k, 0) }}</td>
                            @endforeach
                            <td data-order="{{ $b['terakhir'] ? $b['terakhir']->created_at->timestamp : 0 }}">
                                @if ($b['terakhir'])
                                    <a href="{{ route($panel.'.masukan.show', $b['terakhir']->id) }}">
                                        {{ $b['terakhir']->created_at->translatedFormat('d M Y') }}
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if ($b['alat']->ditahan > 0)
                                    <span class="badge badge-warning">{{ $b['alat']->ditahan }}</span>
                                @else
                                    0
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(function () {
    $('#tabel').DataTable({
        scrollX: true,
        order: [[6, 'desc']]
    });
});
</script>
@endpush
