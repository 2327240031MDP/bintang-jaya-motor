@extends('layouts.admin')

@section('title', 'Pantau Aging Stock')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Pantau Aging Stock</h4>
        <small class="text-muted">
            Batas waktu aktif saat ini: <strong>{{ $batasHari }} hari</strong> sejak kendaraan berstatus Siap Dipasarkan.
        </small>
    </div>
    @if (auth()->user()->isPemilik())
        <a href="{{ route('pengaturan.edit') }}" class="btn btn-outline-dark btn-sm">
            Atur Batas Hari
        </a>
    @endif
</div>

{{-- Kartu Ringkasan Aging Stock --}}
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="small text-muted">Total Siap Dipasarkan</div>
                <div class="fs-4 fw-bold">{{ $totalSiap }} Unit</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-danger h-100">
            <div class="card-body">
                <div class="small text-muted">Melewati Batas (&gt; {{ $batasHari }} hr)</div>
                <div class="fs-4 fw-bold text-danger">{{ $totalAging }} Unit</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="small text-muted">Mendekati Batas</div>
                <div class="fs-4 fw-bold text-warning">{{ $totalMendekati }} Unit</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="small text-muted">Aman</div>
                <div class="fs-4 fw-bold text-success">{{ $totalAman }} Unit</div>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('aging-stock.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control"
                       placeholder="Cari merek, tipe, nopol, warna..." value="{{ request('q') }}">
            </div>
            <div class="col-md-4">
                <select name="filter" class="form-select">
                    <option value="semua" @selected($filter === 'semua')>Semua Unit Siap Dipasarkan</option>
                    <option value="aging" @selected($filter === 'aging')>Hanya Peringatan Aging Stock (&gt; {{ $batasHari }} hari)</option>
                    <option value="mendekati" @selected($filter === 'mendekati')>Mendekati Batas</option>
                    <option value="aman" @selected($filter === 'aman')>Status Aman</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-dark w-100">Terapkan</button>
                <a href="{{ route('aging-stock.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Pemantauan --}}
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kendaraan</th>
                    <th>Nopol</th>
                    <th>Harga Jual</th>
                    <th>Tgl Siap Dipasarkan</th>
                    <th>Usia Stok</th>
                    <th>Status Peringatan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarMobil as $mobil)
                    <tr class="{{ $mobil->aging_melewati_batas ? 'table-danger' : ($mobil->aging_mendekati_batas ? 'table-warning' : '') }}">
                        <td>
                            <div class="fw-semibold">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})</div>
                            <small class="text-muted">{{ $mobil->warna }} • {{ $mobil->kategori->nama_kategori ?? '-' }}</small>
                        </td>
                        <td>{{ $mobil->nopol ?? '-' }}</td>
                        <td>
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Belum ditentukan' }}
                        </td>
                        <td>{{ $mobil->aging_tanggal_acuan->format('d/m/Y') }}</td>
                        <td class="fw-bold">{{ $mobil->aging_lama_hari }} hari</td>
                        <td>
                            @if ($mobil->aging_melewati_batas)
                                <span class="badge bg-danger">Peringatan Aging Stock</span>
                                <div class="small text-danger mt-1">Melewati batas +{{ $mobil->aging_selisih_hari }} hari</div>
                            @elseif ($mobil->aging_mendekati_batas)
                                <span class="badge bg-warning text-dark">Mendekati Batas</span>
                                <div class="small text-muted mt-1">Sisa {{ $mobil->aging_selisih_hari }} hari lagi</div>
                            @else
                                <span class="badge bg-success">Aman</span>
                                <div class="small text-muted mt-1">Sisa {{ $mobil->aging_selisih_hari }} hari lagi</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('mobil.show', $mobil) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Tidak ada kendaraan pada kategori filter ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection