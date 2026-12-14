{{--
    Logo for DomPDF exports. DomPDF is unreliable with SVG, so this embeds the PNG
    as a base64 data URI (no remote or file-path lookups). Renders nothing if the
    file is missing, so a PDF never fails because of the logo.
    Usage: @include('partials.logo-pdf', ['tinggi' => 50])
--}}
@php
    $berkas = public_path('images/SPAKK_Logo.png');
    $tinggi = $tinggi ?? 50;
@endphp
@if (is_file($berkas))
    <img src="data:image/png;base64,{{ base64_encode(file_get_contents($berkas)) }}" alt="" style="height: {{ $tinggi }}px;">
@endif
