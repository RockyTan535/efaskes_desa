@extends('layouts.admin')

@section('title', 'Pengaturan')

@section('content')
<form action="{{ route('admin.pengaturan.update') }}" method="POST">
    @csrf
    @method('PUT')

    @foreach ($grup as $judul => $fields)
        <div class="card">
            <div class="card-header"><h3 class="card-title">{{ $judul }}</h3></div>
            <div class="card-body">
                @foreach ($fields as $key => $f)
                    <div class="form-group">
                        <label for="{{ $key }}">{{ $f['label'] }}</label>

                        @if ($f['type'] === 'textarea')
                            <textarea id="{{ $key }}" name="{{ $key }}" rows="2"
                                      class="form-control @error($key) is-invalid @enderror">{{ old($key, $nilai[$key]) }}</textarea>
                        @else
                            <input type="{{ $f['type'] }}" id="{{ $key }}" name="{{ $key }}"
                                   value="{{ old($key, $nilai[$key]) }}"
                                   @if ($f['type'] === 'number') min="0" @endif
                                   class="form-control @error($key) is-invalid @enderror">
                        @endif

                        @isset($f['help'])
                            <small class="form-text text-muted">{{ $f['help'] }}</small>
                        @endisset
                        @error($key)
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <button type="submit" class="btn btn-primary mb-4">Simpan Pengaturan</button>
</form>
@endsection