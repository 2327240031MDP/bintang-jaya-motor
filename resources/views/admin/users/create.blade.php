@extends('layouts.admin')

@section('title', 'Tambah Akun Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Tambah Akun Pengguna Baru</h4>
    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ route('users.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               placeholder="Contoh: Budi Santoso" value="{{ old('nama') }}" required autofocus>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
                            <input type="text" name="username" id="username" class="form-control"
                                   placeholder="Contoh: karyawan2" value="{{ old('username') }}" required>
                            <div class="form-text">Tanpa spasi (huruf, angka, <code>_</code>, atau <code>-</code>).</div>
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Peran (Role) <span class="text-danger">*</span></label>
                            <select name="role" id="role" class="form-select" required>
                                <option value="karyawan" @selected(old('role', 'karyawan') === 'karyawan')>Karyawan</option>
                                <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="password">Lihat</button>
                            </div>
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                                <button type="button" class="btn btn-outline-secondary toggle-pw" data-target="password_confirmation">Lihat</button>
                            </div>
                        </div>
                    </div>

                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                               value="1" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Akun langsung aktif (dapat login)</label>
                    </div>

                    <button type="submit" class="btn btn-primary fw-semibold">Simpan Akun</button>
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