@extends('layouts.public')

@section('title', $mobil->merek->nama_merek . ' ' . $mobil->tipe . ' ' . $mobil->tahun)

@section('content')
@php
    $fotoUtama = $mobil->foto->firstWhere('is_utama', true) ?? $mobil->foto->first();
@endphp

<div class="container py-4">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item">
                <a href="{{ route('katalog.index') }}" class="text-decoration-none">
                    <i class="bi bi-grid me-1"></i>Katalog Mobil
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})
            </li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Kolom Kiri: Galeri Foto & Deskripsi --}}
        <div class="col-lg-7">
            <div class="card shadow-sm overflow-hidden mb-3">
                @if ($fotoUtama)
                    <img id="fotoUtamaPreview"
                         src="{{ asset('storage/' . $fotoUtama->path_foto) }}"
                         alt="{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}"
                         class="w-100 object-fit-cover" style="height: 440px;">
                @else
                    <div class="bg-secondary-subtle text-muted d-flex flex-column align-items-center justify-content-center"
                         style="height: 440px;">
                        <i class="bi bi-image fs-1 mb-2"></i>
                        <span>Foto Kendaraan Belum Tersedia</span>
                    </div>
                @endif
            </div>

            @if ($mobil->foto->count() > 1)
                <div class="row g-2 mb-4">
                    @foreach ($mobil->foto as $foto)
                        <div class="col-3 col-md-2">
                            <img src="{{ asset('storage/' . $foto->path_foto) }}"
                                 alt="Foto {{ $loop->iteration }}"
                                 class="img-fluid rounded border border-2 thumb-foto {{ $foto->id === $fotoUtama->id ? 'active' : '' }}"
                                 style="height: 74px; width: 100%; object-fit: cover;"
                                 onclick="gantiFotoUtama(this)">
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Ringkasan Cepat 4 Atribut Utama --}}
            <div class="row g-2 mb-4">
                <div class="col-6 col-sm-3">
                    <div class="card shadow-sm text-center p-2 h-100">
                        <i class="bi bi-calendar-event text-primary fs-5 mb-1"></i>
                        <div class="small text-muted">Tahun</div>
                        <div class="fw-bold small">{{ $mobil->tahun }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card shadow-sm text-center p-2 h-100">
                        <i class="bi bi-gear text-primary fs-5 mb-1"></i>
                        <div class="small text-muted">Transmisi</div>
                        <div class="fw-bold small">{{ $mobil->transmisi ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card shadow-sm text-center p-2 h-100">
                        <i class="bi bi-fuel-pump text-primary fs-5 mb-1"></i>
                        <div class="small text-muted">Bahan Bakar</div>
                        <div class="fw-bold small">{{ $mobil->bahan_bakar ?? '-' }}</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="card shadow-sm text-center p-2 h-100">
                        <i class="bi bi-speedometer text-primary fs-5 mb-1"></i>
                        <div class="small text-muted">Kilometer</div>
                        <div class="fw-bold small">
                            {{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : '-' }}
                        </div>
                    </div>
                </div>
            </div>

            @if ($mobil->deskripsi)
                <div class="card shadow-sm">
                    <div class="card-body p-3 p-md-4">
                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-card-text text-primary me-2"></i>Deskripsi Kendaraan
                        </h6>
                        <p class="small text-muted mb-0" style="line-height: 1.7;">{{ $mobil->deskripsi }}</p>
                    </div>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Info Utama, Spesifikasi Lengkap, & Tombol CTA --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                            <i class="bi bi-check-circle-fill me-1"></i>Siap Dipasarkan
                        </span>
                        @if ($mobil->kategori)
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                                {{ $mobil->kategori->nama_kategori }}
                            </span>
                        @endif
                    </div>

                    <div class="small text-muted fw-medium">{{ $mobil->merek->nama_merek }}</div>
                    <h3 class="fw-bold mb-1">{{ $mobil->tipe }}</h3>
                    <div class="text-muted small mb-3">Tahun {{ $mobil->tahun }} • Warna {{ $mobil->warna }}</div>

                    <div class="p-3 rounded-3 mb-4" style="background-color: #eff6ff; border: 1px solid #bfdbfe;">
                        <div class="small text-primary fw-medium">Harga Jual Showroom</div>
                        <div class="fs-3 fw-bold text-primary">
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Spesifikasi Lengkap</h6>
                    <table class="table table-sm table-striped mb-4 small">
                        <tbody>
                            <tr><th width="42%" class="text-muted fw-medium">Merek</th><td class="fw-semibold">{{ $mobil->merek->nama_merek }}</td></tr>
                            <tr><th class="text-muted fw-medium">Tipe / Model</th><td class="fw-semibold">{{ $mobil->tipe }}</td></tr>
                            <tr><th class="text-muted fw-medium">Kategori</th><td>{{ $mobil->kategori->nama_kategori ?? '-' }}</td></tr>
                            <tr><th class="text-muted fw-medium">Tahun</th><td>{{ $mobil->tahun }}</td></tr>
                            <tr><th class="text-muted fw-medium">Warna</th><td>{{ $mobil->warna }}</td></tr>
                            <tr><th class="text-muted fw-medium">Transmisi</th><td>{{ $mobil->transmisi ?? '-' }}</td></tr>
                            <tr><th class="text-muted fw-medium">Bahan Bakar</th><td>{{ $mobil->bahan_bakar ?? '-' }}</td></tr>
                            <tr>
                                <th class="text-muted fw-medium">Kilometer</th>
                                <td>{{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="p-3 bg-light border rounded-3 small text-muted mb-4">
                        <div class="fw-semibold text-dark mb-1">
                            <i class="bi bi-clock-history text-primary me-1"></i>Informasi Layanan Showroom
                        </div>
                        <div>{{ $infoJamLayanan['keterangan'] }}</div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('formulir.minat.create', $mobil) }}" class="btn btn-success btn-lg fw-semibold">
                            <i class="bi bi-whatsapp me-2"></i>Ajukan Minat Beli via WhatsApp
                        </a>
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekomendasi Mobil Lainnya --}}
    @if ($mobilLainnya->isNotEmpty())
        <hr class="my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Mobil Lainnya di Showroom</h5>
            <a href="{{ route('katalog.index') }}" class="small fw-semibold text-decoration-none">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @foreach ($mobilLainnya as $item)
                @php
                    $fotoItem = $item->fotoUtama ?? $item->foto->first();
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm card-mobil overflow-hidden">
                        <a href="{{ route('katalog.show', $item) }}">
                            @if ($fotoItem)
                                <img src="{{ asset('storage/' . $fotoItem->path_foto) }}"
                                     alt="{{ $item->tipe }}" class="card-img-top object-fit-cover" style="height: 175px;">
                            @else
                                <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                                     style="height: 175px;">
                                    <i class="bi bi-image fs-3"></i>
                                </div>
                            @endif
                        </a>
                        <div class="card-body">
                            <div class="small text-muted">{{ $item->merek->nama_merek }} • {{ $item->tahun }}</div>
                            <h6 class="fw-bold mb-1">{{ $item->tipe }}</h6>
                            <div class="fw-bold text-primary small mb-3">
                                {{ $item->harga_jual ? 'Rp ' . number_format($item->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                            </div>
                            <a href="{{ route('katalog.show', $item) }}" class="btn btn-sm btn-outline-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function gantiFotoUtama(thumbEl) {
        const preview = document.getElementById('fotoUtamaPreview');
        if (preview) {
            preview.src = thumbEl.src;
        }
        document.querySelectorAll('.thumb-foto').forEach(el => el.classList.remove('active'));
        thumbEl.classList.add('active');
    }
</script>
@endpush