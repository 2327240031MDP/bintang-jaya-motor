@extends('layouts.public')

@section('title', 'Katalog Mobil Bekas')

@push('styles')
<style>
    .hero-carousel-wrap {
        background: radial-gradient(circle at 85% 20%, rgba(37, 99, 235, 0.24), transparent 45%),
                    linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }
    .hero-slide-inner {
        min-height: 350px;
        display: flex;
        align-items: center;
        padding: 3rem 0 3.75rem;
    }
    .hero-glass-card {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 0.85rem;
    }
    .hero-featured-img {
        width: 100%;
        height: 240px;
        object-fit: cover;
        border-radius: 0.75rem;
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
    .hero-carousel-wrap .carousel-indicators {
        margin-bottom: 1rem;
    }
    .hero-carousel-wrap .carousel-indicators [data-bs-target] {
        width: 26px;
        height: 4px;
        border-radius: 2px;
    }
    .hero-carousel-wrap .carousel-control-prev,
    .hero-carousel-wrap .carousel-control-next {
        width: 4%;
        min-width: 36px;
    }
    .trust-icon {
        width: 40px;
        height: 40px;
        border-radius: 0.6rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .quick-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #cbd5e1;
        color: #334155;
        background-color: #ffffff;
        transition: all 0.15s ease;
    }
    .quick-pill:hover {
        border-color: #2563eb;
        color: #2563eb;
        background-color: #eff6ff;
    }
    .quick-pill.active {
        background-color: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
    }
    .quick-pill .count-badge {
        font-size: 0.72rem;
        padding: 0.1rem 0.45rem;
        border-radius: 999px;
        background-color: #f1f5f9;
        color: #475569;
    }
    .quick-pill.active .count-badge {
        background-color: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .card-mobil .img-wrap {
        overflow: hidden;
    }
    .card-mobil .img-wrap img {
        transition: transform 0.28s ease;
    }
    .card-mobil:hover .img-wrap img {
        transform: scale(1.04);
    }
    .spec-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.78rem;
        color: #475569;
        background-color: #f1f5f9;
        padding: 0.25rem 0.55rem;
        border-radius: 0.4rem;
    }
</style>
@endpush

@section('content')
{{-- 1. Hero Carousel (3 Slide) --}}
<section class="hero-carousel-wrap text-white">
    <div id="heroCarouselBjm" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6500">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarouselBjm" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarouselBjm" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarouselBjm" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            {{-- Slide 1: Profil Utama & Ringkasan Stok --}}
            <div class="carousel-item active">
                <div class="hero-slide-inner">
                    <div class="container px-4 px-md-5">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-7">
                                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 mb-3 px-3 py-2">
                                    <i class="bi bi-geo-alt me-1"></i> Showroom Mobil Bekas Palembang • Sejak 2011
                                </span>
                                <h1 class="fw-bold display-6 mb-3">
                                    Temukan Mobil Bekas Siap Pakai di Bintang Jaya Motor
                                </h1>
                                <p class="text-white-50 mb-4" style="max-width: 560px; line-height: 1.7;">
                                    Telusuri stok kendaraan yang siap dipasarkan lengkap dengan foto asli dan spesifikasi,
                                    lalu hubungi kami via WhatsApp sebelum berkunjung ke showroom.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="#daftar-katalog" class="btn btn-primary fw-semibold px-4 py-2">
                                        <i class="bi bi-search me-2"></i>Jelajahi Katalog
                                    </a>
                                    <a href="{{ route('tentang') }}" class="btn btn-outline-light fw-semibold px-4 py-2">
                                        <i class="bi bi-building me-2"></i>Tentang Kami
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="hero-glass-card p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-white border-opacity-10">
                                        <div>
                                            <div class="small text-white-50">Ketersediaan Stok Saat Ini</div>
                                            <div class="fs-2 fw-bold text-white">{{ $totalUnitSiap }} Unit Siap Jual</div>
                                        </div>
                                        <span class="bg-primary bg-opacity-25 text-info rounded-3 d-inline-flex align-items-center justify-content-center"
                                              style="width: 48px; height: 48px; font-size: 1.4rem;">
                                            <i class="bi bi-car-front-fill"></i>
                                        </span>
                                    </div>
                                    <div class="row g-3 small">
                                        <div class="col-6">
                                            <div class="text-white-50 mb-1">Layanan Showroom</div>
                                            <div class="fw-semibold text-white">
                                                {{ $infoJamLayanan['jam_buka'] }} – {{ $infoJamLayanan['jam_tutup'] }} WIB
                                            </div>
                                            <div class="mt-1">
                                                @if ($infoJamLayanan['dalam_jam_layanan'])
                                                    <span class="badge bg-success-subtle text-success">Sedang Buka</span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning-emphasis">Di Luar Jam Layanan</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="text-white-50 mb-1">Lokasi Showroom</div>
                                            <div class="fw-semibold text-white">Jl. Taman Siswa</div>
                                            <div class="text-white-50">Sebelah Lapangan Hatta</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2: Sorotan Unit Terbaru (Otomatis dari Database) --}}
            <div class="carousel-item">
                <div class="hero-slide-inner">
                    <div class="container px-4 px-md-5">
                        @if ($mobilUnggulan)
                            @php
                                $fotoUnggulan = $mobilUnggulan->fotoUtama ?? $mobilUnggulan->foto->first();
                            @endphp
                            <div class="row align-items-center g-4">
                                <div class="col-lg-7">
                                    <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 mb-3 px-3 py-2">
                                        <i class="bi bi-stars me-1"></i> Unit Terbaru Siap Dipasarkan
                                    </span>
                                    <h2 class="fw-bold display-6 mb-2">
                                        {{ $mobilUnggulan->merek->nama_merek }} {{ $mobilUnggulan->tipe }} ({{ $mobilUnggulan->tahun }})
                                    </h2>
                                    <div class="fs-4 fw-bold text-info mb-3">
                                        {{ $mobilUnggulan->harga_jual ? 'Rp ' . number_format($mobilUnggulan->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                                    </div>
                                    <div class="d-flex flex-wrap gap-2 small text-white-50 mb-4">
                                        <span class="badge bg-white bg-opacity-10 text-light fw-normal px-2 py-1">
                                            <i class="bi bi-palette me-1"></i>{{ $mobilUnggulan->warna }}
                                        </span>
                                        @if ($mobilUnggulan->transmisi)
                                            <span class="badge bg-white bg-opacity-10 text-light fw-normal px-2 py-1">
                                                <i class="bi bi-gear me-1"></i>{{ $mobilUnggulan->transmisi }}
                                            </span>
                                        @endif
                                        @if ($mobilUnggulan->bahan_bakar)
                                            <span class="badge bg-white bg-opacity-10 text-light fw-normal px-2 py-1">
                                                <i class="bi bi-fuel-pump me-1"></i>{{ $mobilUnggulan->bahan_bakar }}
                                            </span>
                                        @endif
                                        @if ($mobilUnggulan->kilometer)
                                            <span class="badge bg-white bg-opacity-10 text-light fw-normal px-2 py-1">
                                                <i class="bi bi-speedometer me-1"></i>{{ number_format($mobilUnggulan->kilometer, 0, ',', '.') }} km
                                            </span>
                                        @endif
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('katalog.show', $mobilUnggulan) }}" class="btn btn-primary fw-semibold px-4 py-2">
                                            <i class="bi bi-eye me-2"></i>Lihat Detail Unit
                                        </a>
                                        <a href="{{ route('formulir.minat.create', $mobilUnggulan) }}" class="btn btn-success fw-semibold px-4 py-2">
                                            <i class="bi bi-whatsapp me-2"></i>Ajukan Minat Beli
                                        </a>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    @if ($fotoUnggulan)
                                        <a href="{{ route('katalog.show', $mobilUnggulan) }}">
                                            <img src="{{ asset('storage/' . $fotoUnggulan->path_foto) }}"
                                                 alt="{{ $mobilUnggulan->merek->nama_merek }} {{ $mobilUnggulan->tipe }}"
                                                 class="hero-featured-img shadow">
                                        </a>
                                    @else
                                        <div class="hero-glass-card d-flex flex-column align-items-center justify-content-center text-white-50"
                                             style="height: 240px;">
                                            <i class="bi bi-car-front fs-1 mb-2"></i>
                                            <span class="small">Unit Siap Dipasarkan di Showroom</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="row align-items-center g-4">
                                <div class="col-lg-8">
                                    <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 mb-3 px-3 py-2">
                                        <i class="bi bi-shield-check me-1"></i> Kualitas &amp; Persiapan Terjaga
                                    </span>
                                    <h2 class="fw-bold display-6 mb-3">Setiap Unit Diperiksa Sebelum Dipasarkan</h2>
                                    <p class="text-white-50 mb-4" style="max-width: 580px; line-height: 1.7;">
                                        Showroom Bintang Jaya Motor melakukan pemeriksaan dan perapian kendaraan sebelum unit ditampilkan
                                        pada katalog agar calon pembeli mendapatkan informasi yang jelas dan akurat.
                                    </p>
                                    <a href="{{ route('tentang') }}" class="btn btn-outline-light fw-semibold px-4 py-2">
                                        <i class="bi bi-building me-2"></i>Kenali Showroom Kami
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Slide 3: Promo Layanan Penawaran Jual Mobil --}}
            <div class="carousel-item">
                <div class="hero-slide-inner">
                    <div class="container px-4 px-md-5">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-7">
                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 mb-3 px-3 py-2">
                                    <i class="bi bi-tag-fill me-1"></i> Layanan Terima Jual Kendaraan
                                </span>
                                <h2 class="fw-bold display-6 mb-3">
                                    Ingin Menjual Mobil Anda dengan Proses yang Praktis?
                                </h2>
                                <p class="text-white-50 mb-4" style="max-width: 560px; line-height: 1.7;">
                                    Kirimkan informasi singkat kendaraan yang ingin Anda tawarkan melalui formulir daring kami.
                                    Tim showroom akan menindaklanjuti penawaran Anda langsung via WhatsApp.
                                </p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('formulir.penawaran.create') }}" class="btn btn-light fw-semibold px-4 py-2">
                                        <i class="bi bi-tag-fill text-primary me-2"></i>Tawarkan Mobil Sekarang
                                    </a>
                                    <a href="{{ route('tentang') }}#hubungi-kami" class="btn btn-outline-light fw-semibold px-4 py-2">
                                        <i class="bi bi-geo-alt me-2"></i>Lokasi Showroom
                                    </a>
                                </div>
                            </div>

                            <div class="col-lg-5">
                                <div class="hero-glass-card p-4">
                                    <div class="fw-bold text-white mb-3">Keuntungan Menawarkan ke Kami</div>
                                    <ul class="list-unstyled small text-white-50 d-flex flex-column gap-2 mb-0">
                                        <li class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-info"></i>
                                            <span>Formulir ringkas, tanpa perlu login atau unggah dokumen</span>
                                        </li>
                                        <li class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-info"></i>
                                            <span>Terhubung langsung ke WhatsApp resmi showroom</span>
                                        </li>
                                        <li class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-info"></i>
                                            <span>Pengecekan unit transparan langsung di lokasi Palembang</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarouselBjm" data-bs-slide="prev" aria-label="Sebelumnya">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarouselBjm" data-bs-slide="next" aria-label="Berikutnya">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>
</section>

{{-- 2. Bilah Keunggulan Showroom (Trust Bar) --}}
<section class="bg-white border-bottom py-4">
    <div class="container">
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-icon bg-primary-subtle text-primary">
                        <i class="bi bi-award"></i>
                    </div>
                    <div>
                        <div class="fw-bold small">Beroperasi Sejak 2011</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Berpengalaman di Palembang</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-icon bg-success-subtle text-success">
                        <i class="bi bi-tools"></i>
                    </div>
                    <div>
                        <div class="fw-bold small">Siap Pakai &amp; Terawat</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Melalui tahap cek &amp; persiapan</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-icon bg-info-subtle text-info">
                        <i class="bi bi-check2-circle"></i>
                    </div>
                    <div>
                        <div class="fw-bold small">Stok Selalu Terbarui</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Hanya unit siap dipasarkan</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="trust-icon bg-warning-subtle text-warning">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div>
                        <div class="fw-bold small">Terhubung WhatsApp</div>
                        <div class="text-muted" style="font-size: 0.78rem;">Minat beli &amp; penawaran cepat</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4" id="daftar-katalog">
    {{-- 3. Quick Filter Kategori --}}
    @if ($kategoris->isNotEmpty())
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="small fw-semibold text-muted me-1">Kategori Cepat:</span>
            <a href="{{ route('katalog.index', request()->except(['kategori_id', 'page'])) }}#daftar-katalog"
               class="quick-pill {{ ! request()->filled('kategori_id') ? 'active' : '' }}">
                <span>Semua</span>
                <span class="count-badge">{{ $totalUnitSiap }}</span>
            </a>
            @foreach ($kategoris as $kategori)
                <a href="{{ route('katalog.index', array_merge(request()->except(['page']), ['kategori_id' => $kategori->id])) }}#daftar-katalog"
                   class="quick-pill {{ request('kategori_id') == $kategori->id ? 'active' : '' }}">
                    <span>{{ $kategori->nama_kategori }}</span>
                    <span class="count-badge">{{ $kategori->siap_count }}</span>
                </a>
            @endforeach
        </div>
    @endif

    {{-- 4. Panel Filter & Pencarian --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('katalog.index') }}#daftar-katalog" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-muted mb-1">Cari Kendaraan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white text-muted border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-start-0"
                               placeholder="Sigra, Innova, Hitam..." value="{{ request('q') }}">
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Merek</label>
                    <select name="merek_id" class="form-select">
                        <option value="">Semua Merek</option>
                        @foreach ($mereks as $merek)
                            <option value="{{ $merek->id }}" @selected(request('merek_id') == $merek->id)>
                                {{ $merek->nama_merek }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach ($daftarTahun as $thn)
                            <option value="{{ $thn }}" @selected(request('tahun') == $thn)>
                                {{ $thn }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="form-label small fw-semibold text-muted mb-1">Urutkan</label>
                    <select name="urut" class="form-select">
                        <option value="terbaru" @selected(request('urut', 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga Terendah</option>
                        <option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga Tertinggi</option>
                        <option value="tahun_desc" @selected(request('urut') === 'tahun_desc')>Tahun Terbaru</option>
                    </select>
                </div>
                <div class="col-12 col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>

            @if (request()->hasAny(['q', 'merek_id', 'kategori_id', 'tahun', 'urut']))
                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center">
                    <small class="text-muted">
                        <i class="bi bi-funnel me-1"></i>Menampilkan <strong>{{ $daftarMobil->total() }}</strong> unit sesuai filter.
                    </small>
                    <a href="{{ route('katalog.index') }}#daftar-katalog" class="small fw-semibold text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- 5. Header Daftar Unit --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-0">Daftar Mobil Siap Dipasarkan</h5>
            <small class="text-muted">
                Menampilkan {{ $daftarMobil->count() }} dari {{ $daftarMobil->total() }} unit tersedia
            </small>
        </div>
    </div>

    {{-- 6. Grid Kartu Mobil --}}
    <div class="row g-4">
        @forelse ($daftarMobil as $mobil)
            @php
                $fotoSampul = $mobil->fotoUtama ?? $mobil->foto->first();
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm card-mobil overflow-hidden">
                    <a href="{{ route('katalog.show', $mobil) }}" class="text-decoration-none position-relative d-block img-wrap">
                        @if ($fotoSampul)
                            <img src="{{ asset('storage/' . $fotoSampul->path_foto) }}"
                                 alt="{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}"
                                 class="card-img-top object-fit-cover" style="height: 225px;">
                        @else
                            <div class="bg-secondary-subtle text-muted d-flex flex-column align-items-center justify-content-center"
                                 style="height: 225px;">
                                <i class="bi bi-image fs-2 mb-1"></i>
                                <span class="small">Foto Belum Tersedia</span>
                            </div>
                        @endif
                        <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2 px-2 py-1">
                            {{ $mobil->tahun }}
                        </span>
                        @if ($mobil->kategori)
                            <span class="badge bg-white text-dark shadow-sm position-absolute top-0 end-0 m-2 px-2 py-1">
                                {{ $mobil->kategori->nama_kategori }}
                            </span>
                        @endif
                    </a>

                    <div class="card-body d-flex flex-column p-3 p-md-4">
                        <div class="small text-muted fw-medium mb-1">{{ $mobil->merek->nama_merek }}</div>
                        <h5 class="card-title fw-bold mb-2">
                            <a href="{{ route('katalog.show', $mobil) }}" class="text-dark text-decoration-none">
                                {{ $mobil->tipe }}
                            </a>
                        </h5>

                        <div class="fs-5 fw-bold text-primary mb-3">
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                        </div>

                        <div class="d-flex flex-wrap gap-1 mb-3">
                            <span class="spec-pill"><i class="bi bi-palette"></i>{{ $mobil->warna }}</span>
                            @if ($mobil->transmisi)
                                <span class="spec-pill"><i class="bi bi-gear"></i>{{ $mobil->transmisi }}</span>
                            @endif
                            @if ($mobil->bahan_bakar)
                                <span class="spec-pill"><i class="bi bi-fuel-pump"></i>{{ $mobil->bahan_bakar }}</span>
                            @endif
                            @if ($mobil->kilometer)
                                <span class="spec-pill"><i class="bi bi-speedometer"></i>{{ number_format($mobil->kilometer, 0, ',', '.') }} km</span>
                            @endif
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('katalog.show', $mobil) }}" class="btn btn-outline-primary w-100">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-car-front fs-1 text-muted d-block mb-2"></i>
                        <h5 class="fw-bold text-dark mb-1">Belum ada kendaraan yang sesuai</h5>
                        <p class="text-muted small mb-3">
                            Coba ubah kata kunci atau atur ulang filter pencarian Anda.
                        </p>
                        <a href="{{ route('katalog.index') }}#daftar-katalog" class="btn btn-primary btn-sm px-3">
                            Tampilkan Semua Mobil
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Paginasi --}}
    @if ($daftarMobil->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $daftarMobil->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection