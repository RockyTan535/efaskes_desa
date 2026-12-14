{{-- One dropdown group of the staff sidebar. Pass 'g': kunci, label, ikon, item[], optional lencana. --}}
@php($terbuka = collect($g['item'])->contains(fn ($i) => $i[2]))

<li @class(['nav-item', 'menu-open' => $terbuka]) data-grup="{{ $g['kunci'] }}">
    <a href="#" @class(['nav-link', 'active' => $terbuka])>
        <i class="nav-icon fas fa-{{ $g['ikon'] }}"></i>
        <p>
            {{ $g['label'] }}
            @if (($g['lencana'] ?? 0) > 0)
                <span class="badge badge-danger right lencana-masukan">{{ $g['lencana'] }}</span>
            @endif
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>

    <ul class="nav nav-treeview">
        @foreach ($g['item'] as $i)
            <li class="nav-item">
                <a href="{{ $i[1] }}" @class(['nav-link', 'active' => $i[2]])>
                    <i class="far fa-circle nav-icon"></i>
                    <p>
                        {{ $i[0] }}
                        @if (($i[3] ?? 0) > 0)
                            <span class="badge badge-danger right lencana-masukan">{{ $i[3] }}</span>
                        @endif
                    </p>
                </a>
            </li>
        @endforeach
    </ul>
</li>
