@extends('layouts.admin')

@section('title', 'Edit Akun Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Edit Akun: {{ $user->nama }}</h4>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               value="{{ old('nama', $user->nama) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="username" class="form-control"
                                   value="{{ old('username', $user->username) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="karyawan" @selected(old('role', $user->role) === 'karyawan')>Karyawan</option>
                                <option value="pemilik" @selected(old('role', $user->role) === 'pemilik')>Pemilik</option>
                            </select>
                            @if ($user->id === auth()->id())
                                <div class="form-text text-muted">Peran akun Anda sendiri harus tetap Pemilik.</div>
                            @endif
                        </div>
                    </div>

                    <hr>
                    <div class="small text-muted mb-2">
                        <strong>Reset Password (Opsional):</strong> Kosongkan jika tidak ingin mengganti password akun ini.
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control">
                                <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="password">Lihat</button>
                            </div>
                            <div class="form-text">Minimal 8 karakter jika diisi.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                                <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="password_confirmation">Lihat</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                               value="1" @checked(old('is_active', $user->is_active))>
                        <label class="form-check-label" for="is_active">Status Akun Aktif</label>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.toggle-pw').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.target);
            const isPw = input.type === 'password';
            input.type = isPw ? 'text' : 'password';
            this.textContent = isPw ? 'Sembunyi' : 'Lihat';
        });
    });
</script>
@endpush