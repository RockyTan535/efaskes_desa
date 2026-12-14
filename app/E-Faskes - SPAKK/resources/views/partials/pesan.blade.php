{{-- Flash messages for every layout. Pass 'dismiss' => false where Bootstrap's script is not loaded. --}}
@php($dapatDitutup = $dismiss ?? true)

@foreach (['success' => 'success', 'error' => 'danger', 'info' => 'info'] as $kunci => $kelas)
    @if (session($kunci))
        <div @class(['alert', 'alert-'.$kelas, 'alert-dismissible fade show' => $dapatDitutup])>
            {{ session($kunci) }}
            @if ($dapatDitutup)
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            @endif
        </div>
    @endif
@endforeach
