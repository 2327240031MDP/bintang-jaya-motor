@extends('layouts.admin')

@section('title', 'Inventaris Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Inventaris Mobil</h4>
    <a href="{{ route('mobil.create') }}" class="btn btn-primary">+ Tambah Mobil Masuk</a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('mobil.index') }}" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Cari tipe, merek, nopol, warna..."
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-2">
                <select name="merek_id" class="form-select">
                    <option value="">Semua Merek</option>
                    @foreach ($mereks as $merek)
                        <option value="{{ $merek->id }}" @selected(request('merek_id') == $merek->id)>
                            {{ $merek->nama_merek }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status_id" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}" @selected(request('status_id') == $status->id)>
                            {{ $status->nama_status }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="number" name="tahun" class="form-control" placeholder="Tahun"
                       value="{{ request('tahun') }}">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('mobil.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Foto</th>
                    <th>Kendaraan</th>
                    <th>Tahun / Warna</th>
                    <th>Nopol</th>
                    <th>Harga Jual</th>
                    <th>Status</th>
                    <th>Tgl Masuk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarMobil as $mobil)
                    <tr>
                        <td style="width: 80px;">
                            @if ($mobil->fotoUtama)
                                <img src="{{ asset('storage/' . $mobil->fotoUtama->path_foto) }}"
                                     alt="{{ $mobil->tipe }}" class="rounded object-fit-cover"
                                     style="width: 70px; height: 50px;">
                            @else
                                <div class="bg-secondary-subtle text-muted small d-flex align-items-center justify-content-center rounded"
                                     style="width: 70px; height: 50px;">No Foto</div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}</div>
                            <small class="text-muted">{{ $mobil->kategori->nama_kategori ?? '-' }}</small>
                        </td>
                        <td>{{ $mobil->tahun }} / {{ $mobil->warna }}</td>
                        <td>{{ $mobil->nopol ?? '-' }}</td>
                        <td>
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Belum ditentukan' }}
                        </td>
                        <td>
                            @php
                                $badge = match($mobil->status->kode) {
                                    'baru_masuk' => 'bg-secondary',
                                    'dalam_servis' => 'bg-warning text-dark',
                                    'siap_dipasarkan' => 'bg-success',
                                    'terjual' => 'bg-primary',
                                    default => 'bg-dark',
                                };
                            @endphp
                            <span class="badge {{ $badge }}">{{ $mobil->status->nama_status }}</span>
                        </td>
                        <td>{{ $mobil->tanggal_masuk->format('d/m/Y') }}</td>
                        <td class="text-end">
                            <a href="{{ route('mobil.show', $mobil) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <a href="{{ route('mobil.edit', $mobil) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @if (auth()->user()->isPemilik())
                                <form action="{{ route('mobil.destroy', $mobil) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data mobil ini beserta seluruh foto dan riwayatnya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftarMobil->hasPages())
        <div class="card-footer bg-white">
            {{ $daftarMobil->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection