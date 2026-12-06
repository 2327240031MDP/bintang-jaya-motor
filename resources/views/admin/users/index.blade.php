@extends('layouts.admin')

@section('title', 'Kelola Akun Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Kelola Akun Pengguna</h4>
        <small class="text-muted">Khusus Pemilik — Tambah, ubah, reset password, dan aktif/nonaktifkan akun internal.</small>
    </div>
    <a href="{{ route('users.create') }}" class="btn btn-primary">+ Tambah Akun</a>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-muted">Total Akun</div>
                <div class="fs-4 fw-bold">{{ $ringkasan['total'] }}</div>
                <small class="text-muted">Pemilik: {{ $ringkasan['pemilik'] }} | Karyawan: {{ $ringkasan['karyawan'] }}</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="small text-muted">Akun Aktif</div>
                <div class="fs-4 fw-bold text-success">{{ $ringkasan['aktif'] }}</div>
                <small class="text-muted">Dapat login ke sistem</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-secondary h-100">
            <div class="card-body">
                <div class="small text-muted">Akun Nonaktif</div>
                <div class="fs-4 fw-bold text-secondary">{{ $ringkasan['nonaktif'] }}</div>
                <small class="text-muted">Akses login ditangguhkan</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-info h-100">
            <div class="card-body">
                <div class="small text-muted">Akun Anda</div>
                <div class="fw-bold text-truncate">{{ auth()->user()->nama }}</div>
                <small class="text-muted"><code>{{ auth()->user()->username }}</code></small>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('users.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari nama atau username..." value="{{ request('q') }}">
            </div>
            <div class="col-md-2">
                <select name="role" class="form-select">
                    <option value="">Semua Peran</option>
                    <option value="pemilik" @selected(request('role') === 'pemilik')>Pemilik</option>
                    <option value="karyawan" @selected(request('role') === 'karyawan')>Karyawan</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Daftar Akun --}}
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Peran</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarUser as $user)
                    <tr class="{{ ! $user->is_active ? 'table-secondary text-muted' : '' }}">
                        <td class="fw-semibold">
                            {{ $user->nama }}
                            @if ($user->id === auth()->id())
                                <span class="badge bg-info text-dark ms-1">Anda</span>
                            @endif
                        </td>
                        <td><code>{{ $user->username }}</code></td>
                        <td>
                            @if ($user->role === 'pemilik')
                                <span class="badge bg-dark text-uppercase">Pemilik</span>
                            @else
                                <span class="badge bg-primary text-uppercase">Karyawan</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="small">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-secondary">Edit</a>

                            @if ($user->id !== auth()->id())
                                <form action="{{ route('users.toggleActive', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin {{ $user->is_active ? 'menonaktifkan' : 'mengaktifkan kembali' }} akun {{ $user->nama }}?')">
                                    @csrf
                                    @method('PATCH')
                                    @if ($user->is_active)
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Nonaktifkan</button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-success">Aktifkan</button>
                                    @endif
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Tidak ada akun pengguna yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftarUser->hasPages())
        <div class="card-footer bg-white">
            {{ $daftarUser->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection