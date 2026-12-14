<form action="{{ route('petugas.warga.verifikasi', $user->id) }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-xs {{ $user->isTerverifikasi() ? 'btn-outline-success' : 'btn-success' }}"
            title="{{ $user->isTerverifikasi() ? 'Cabut verifikasi' : 'Tandai terverifikasi' }}">
        <i class="fas fa-user-check"></i>
    </button>
</form>

<form action="{{ route('petugas.warga.status', $user->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun ini?')">
    @csrf
    <button type="submit" class="btn btn-xs {{ $user->is_active ? 'btn-warning' : 'btn-secondary' }}"
            title="{{ $user->is_active ? 'Nonaktifkan akun' : 'Aktifkan akun' }}">
        <i class="fas fa-power-off"></i>
    </button>
</form>

<form action="{{ route('petugas.warga.reset-password', $user->id) }}" method="POST" class="d-inline"
      onsubmit="return confirm('Reset password warga ini?')">
    @csrf
    <button type="submit" class="btn btn-xs btn-secondary" title="Reset password">
        <i class="fas fa-key"></i>
    </button>
</form>