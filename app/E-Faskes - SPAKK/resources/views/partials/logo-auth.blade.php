{{--
    Large centered logo for the login and register screens.
    Styles are inline on purpose, so it does not depend on any stylesheet.
    Usage: @include('partials.logo-auth') or @include('partials.logo-auth', ['lebar' => 150])
--}}
@php($lebar = $lebar ?? 220)
<div style="text-align:center; margin-bottom:1rem;">
    <a href="{{ route('katalog') }}">
        <img src="{{ asset('images/SPAKK_Logo.svg') }}" alt="{{ config('app.name') }}"
             style="display:block; margin:0 auto; width:{{ $lebar }}px; max-width:80%; height:auto;">
    </a>
</div>
