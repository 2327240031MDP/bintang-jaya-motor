@extends('layouts.admin')

@section('title', 'Mobil Keluar (Terjual)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Mobil Keluar (Terjual)</h4>
    <a href="{{ route('mobil-keluar.create') }}" class="btn btn-primary">+ Catat Mobil Keluar</a>
</div>

<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('mobil-keluar.index') }}" class="row g-2">
            <div class="col-md-9">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari nama pelanggan, no HP, merek, tipe, atau nopol..."
                       value="{{ request('q') }}">
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Cari</button>
                <a href="{{ route('mobil-keluar.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal Keluar</th>
                    <th>Kendaraan</th>
                    <th>Pelanggan / Pembeli</th>
                    <th>Kontak</th>
                    <th>Catatan</th>
                    <th>Dicatat Oleh</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarKeluar as $item)
                    <tr>
                        <td>{{ $item->tanggal_keluar->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('mobil.show', $item->mobil) }}" class="fw-semibold text-decoration-none">
                                {{ $item->mobil->merek->nama_merek }} {{ $item->mobil->tipe }} ({{ $item->mobil->tahun }})
                            </a>
                            <div class="small text-muted">{{ $item->mobil->nopol ?? 'Tanpa Nopol' }}</div>
                        </td>
                        <td class="fw-semibold">{{ $item->pelanggan->nama }}</td>
                        <td>{{ $item->pelanggan->no_hp }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                        <td>{{ $item->user->nama ?? '-' }}</td>
                        <td class="text-end">
                            <a href="{{ route('mobil-keluar.edit', $item) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            @if (auth()->user()->isPemilik())
                                <form action="{{ route('mobil-keluar.destroy', $item) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus catatan mobil keluar ini? Status mobil akan dikembalikan ke Siap Dipasarkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data mobil keluar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($daftarKeluar->hasPages())
        <div class="card-footer bg-white">
            {{ $daftarKeluar->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection