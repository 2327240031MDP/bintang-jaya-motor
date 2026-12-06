@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="mb-0">Dashboard Operasional</h4>
        <small class="text-muted">Selamat datang, {{ auth()->user()->nama }} ({{ strtoupper(auth()->user()->role) }})</small>
    </div>
    <a href="{{ route('mobil.create') }}" class="btn btn-primary btn-sm">+ Tambah Mobil Masuk</a>
</div>

{{-- Kartu Ringkasan Stok --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-4 border-secondary h-100">
            <div class="card-body">
                <div class="small text-muted">Baru Masuk</div>
                <div class="fs-3 fw-bold">{{ $jumlahPerStatus['baru_masuk'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="small text-muted">Dalam Servis</div>
                <div class="fs-3 fw-bold">{{ $jumlahPerStatus['dalam_servis'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="small text-muted">Siap Dipasarkan</div>
                <div class="fs-3 fw-bold">{{ $jumlahPerStatus['siap_dipasarkan'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm border-0 border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="small text-muted">Terjual</div>
                <div class="fs-3 fw-bold">{{ $jumlahPerStatus['terjual'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Ringkasan Pengajuan Baru & Peringatan Aging Stock --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm border-0 {{ $agingRingkasan['total_aging'] > 0 ? 'border-start border-4 border-danger' : '' }} h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Peringatan Aging Stock (&gt; {{ $agingRingkasan['batas_hari'] }} hari)</div>
                    <div class="fs-3 fw-bold {{ $agingRingkasan['total_aging'] > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $agingRingkasan['total_aging'] }} Unit
                    </div>
                    <small class="text-muted">Mendekati batas: {{ $agingRingkasan['total_mendekati'] }} unit</small>
                </div>
                <a href="{{ route('aging-stock.index', ['filter' => 'aging']) }}" class="btn btn-sm btn-outline-danger">
                    Pantau Aging Stock
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 {{ $pengajuanBaru > 0 ? 'border-start border-4 border-primary' : '' }} h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted">Pengajuan Minat &amp; Penawaran (Status Baru)</div>
                    <div class="fs-3 fw-bold text-primary">{{ $pengajuanBaru }} Pengajuan</div>
                    <small class="text-muted">Menunggu tindak lanjut tim showroom</small>
                </div>
                <a href="{{ route('pengajuan.index', ['status' => 'baru']) }}" class="btn btn-sm btn-outline-primary">
                    Kelola Pengajuan
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Peringatan Dini Aging Stock --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <span class="fw-bold">
            Peringatan Dini: Kendaraan Melewati Batas Aging Stock ({{ $agingRingkasan['batas_hari'] }} Hari)
        </span>
        <div class="d-flex gap-2">
            @if (auth()->user()->isPemilik())
                <a href="{{ route('pengaturan.edit') }}" class="btn btn-sm btn-outline-secondary">Ubah Batas Hari</a>
            @endif
            <a href="{{ route('aging-stock.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
    </div>

    @if ($agingRingkasan['daftar_aging']->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kendaraan</th>
                        <th>Nopol</th>
                        <th>Tgl Siap Dipasarkan</th>
                        <th>Lama di Stok</th>
                        <th>Kelebihan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($agingRingkasan['daftar_aging'] as $mobil)
                        <tr>
                            <td class="fw-semibold">
                                {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})
                            </td>
                            <td>{{ $mobil->nopol ?? '-' }}</td>
                            <td>{{ $mobil->aging_tanggal_acuan->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $mobil->aging_lama_hari }} hari</span>
                            </td>
                            <td class="text-danger small fw-semibold">
                                +{{ $mobil->aging_selisih_hari }} hari dari batas
                            </td>
                            <td class="text-end">
                                <a href="{{ route('mobil.show', $mobil) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="card-body text-center text-muted py-4">
            Tidak ada unit kendaraan yang melewati batas Aging Stock ({{ $agingRingkasan['batas_hari'] }} hari) saat ini.
        </div>
    @endif
</div>
@endsection