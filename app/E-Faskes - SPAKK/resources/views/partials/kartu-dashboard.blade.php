{{-- One dashboard counter that links to its list. Pass: kolom, warna, angka, label, ikon, url. --}}
<div class="{{ $kolom }}">
    <div class="small-box bg-{{ $warna }}">
        <div class="inner"><h3>{{ $angka }}</h3><p>{{ $label }}</p></div>
        <div class="icon"><i class="fas fa-{{ $ikon }}"></i></div>
        <a href="{{ $url }}" class="small-box-footer">
            Lihat daftar <i class="fas fa-arrow-circle-right"></i>
        </a>
    </div>
</div>
