<a href="{{ $editUrl }}" class="btn btn-warning btn-xs" title="Edit"><i class="fas fa-edit"></i></a>

@isset($resetUrl)
    <form action="{{ $resetUrl }}" method="POST" class="d-inline"
          onsubmit="return confirm('Reset password pengguna ini?')">
        @csrf
        <button type="submit" class="btn btn-secondary btn-xs" title="Reset password"><i class="fas fa-key"></i></button>
    </form>
@endisset

@isset($deleteUrl)
    <form action="{{ $deleteUrl }}" method="POST" class="d-inline"
          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-xs" title="Hapus"><i class="fas fa-trash"></i></button>
    </form>
@endisset
