@extends('layouts.admin')

@section('title', 'Servis & Persiapan Mobil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Servis & Persiapan Mobil</h4>
    <a href="{{ route('persiapan.create') }}" class="btn btn-primary">+ Catat Servis / Persiapan</a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('persiapan.index') }}" class="row g-2">
            <div class="col-md-6">
                <input type="text" name="q" class="form-control" placeholder="Cari merek, tipe, atau nopol..."
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-3">
                <select name="status_persiapan" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="berjalan" @selected(request('status_persiapan') === 'berjalan')>Sedang Berjalan</option>
                    <option value="selesai" @selected(request('status_persiapan') === 'selesai')>Selesai</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('persiapan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kendaraan</th>
                    <th>Tgl Mulai</th>
                    <th>Tgl Selesai</th>
                    <th>Durasi</th>
                    <th>Jml Tindakan</th>
                    <th>Status</th>
                    <th>Dicatat Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPersiapan as $item)
                    <tr>
                        <td>
                            <a href="{{ route('mobil.show', $item->mobil) }}" class="fw-semibold text-decoration-none">
                                {{ $item->mobil->merek->nama_merek }} {{ $item->mobil->tipe }} ({{ $item->mobil->tahun }})
                            </a>
                            <div class="small text-muted">{{ $item->mobil->nopol ?? 'Tanpa Nopol' }}</div>
                        </td>
                        <td>{{ $item->tanggal_mulai->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_selesai ? $item->tanggal_selesai->format('d/m/Y') : '-' }}</td>
                        <td>
                            @if ($item->tanggal_selesai)
                                {{ $item->tanggal_mulai->diffInDays($item->tanggal_selesai) }} hari
                            @else
                                {{ $item->tanggal_mulai->diffInDays(now()) }} hari (berjalan)
                            @endif
                        </td>
                        <td>{{ $item->detail->count() }} item</td>
                        <td>
                            @if ($item->status_persiapan === 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @else
                                <span class="badge bg-warning text-dark">Berjalan</span>
                            @endif
                        </td>
                        <td>{{ $item->user->nama ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('persiapan.show', $item) }}" class="btn btn-sm btn-outline-primary">Kelola</a>
                            @if (auth()->user()->isPemilik())
                                <form action="{{ route('persiapan.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus catatan sesi servis ini beserta seluruh rincian tindakannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data servis/persiapan mobil.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftarPersiapan->hasPages())
        <div class="card-footer bg-white">
            {{ $daftarPersiapan->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection