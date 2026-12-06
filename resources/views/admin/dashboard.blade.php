@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Operasional</h4>
        <small class="text-muted">
            Selamat datang, <strong>{{ auth()->user()->nama }}</strong>
            • {{ now()->timezone('Asia/Jakarta')->translatedFormat('d M Y') }}
        </small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('mobil.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i>Tambah Mobil Masuk
        </a>
    </div>
</div>

{{-- Kartu Ringkasan Stok --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-medium">Baru Masuk</div>
                    <div class="fs-3 fw-bold mt-1">{{ $jumlahPerStatus['baru_masuk'] }}</div>
                </div>
                <div class="bg-secondary-subtle text-secondary rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-box-arrow-in-down"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-medium">Dalam Servis</div>
                    <div class="fs-3 fw-bold mt-1 text-warning">{{ $jumlahPerStatus['dalam_servis'] }}</div>
                </div>
                <div class="bg-warning-subtle text-warning rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-tools"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-medium">Siap Dipasarkan</div>
                    <div class="fs-3 fw-bold mt-1 text-success">{{ $jumlahPerStatus['siap_dipasarkan'] }}</div>
                </div>
                <div class="bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-car-front-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-medium">Terjual</div>
                    <div class="fs-3 fw-bold mt-1 text-primary">{{ $jumlahPerStatus['terjual'] }}</div>
                </div>
                <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center"
                     style="width: 44px; height: 44px; font-size: 1.25rem;">
                    <i class="bi bi-check2-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Sorotan: Peringatan Aging Stock & Pengajuan Baru --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100 {{ $agingRingkasan['total_aging'] > 0 ? 'border-danger-subtle' : '' }}">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="{{ $agingRingkasan['total_aging'] > 0 ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }} rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px; font-size: 1.35rem;">
                        <i class="bi {{ $agingRingkasan['total_aging'] > 0 ? 'bi-exclamation-triangle-fill' : 'bi-shield-check' }}"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Peringatan Aging Stock (&gt; {{ $agingRingkasan['batas_hari'] }} hari)</div>
                        <div class="fs-4 fw-bold {{ $agingRingkasan['total_aging'] > 0 ? 'text-danger' : 'text-success' }}">
                            {{ $agingRingkasan['total_aging'] }} Unit
                        </div>
                        <small class="text-muted">Mendekati batas: {{ $agingRingkasan['total_mendekati'] }} unit</small>
                    </div>
                </div>
                <a href="{{ route('aging-stock.index', ['filter' => 'aging']) }}" class="btn btn-sm btn-outline-danger text-nowrap">
                    Pantau
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body d-flex justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 48px; height: 48px; font-size: 1.35rem;">
                        <i class="bi bi-chat-left-dots-fill"></i>
                    </div>
                    <div>
                        <div class="small text-muted">Pengajuan Minat &amp; Penawaran (Baru)</div>
                        <div class="fs-4 fw-bold text-primary">{{ $pengajuanBaru }} Pengajuan</div>
                        <small class="text-muted">Menunggu tindak lanjut tim showroom</small>
                    </div>
                </div>
                <a href="{{ route('pengajuan.index', ['status' => 'baru']) }}" class="btn btn-sm btn-outline-primary text-nowrap">
                    Kelola
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Peringatan Dini Aging Stock --}}
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold">
            <i class="bi bi-clock-history text-danger me-2"></i>
            Peringatan Dini: Unit Melewati Batas Aging Stock ({{ $agingRingkasan['batas_hari'] }} Hari)
        </span>
        <div class="d-flex gap-2">
            @if (auth()->user()->isPemilik())
                <a href="{{ route('pengaturan.edit') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-sliders me-1"></i>Ubah Batas
                </a>
            @endif
            <a href="{{ route('aging-stock.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
    </div>

    @if ($agingRingkasan['daftar_aging']->isNotEmpty())
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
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
        <div class="card-body text-center text-muted py-5">
            <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
            <div class="fw-semibold text-dark">Semua stok dalam kondisi aman</div>
            <small>Tidak ada unit kendaraan yang melewati batas Aging Stock ({{ $agingRingkasan['batas_hari'] }} hari) saat ini.</small>
        </div>
    @endif
</div>
@endsection