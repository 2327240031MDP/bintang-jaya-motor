@extends('layouts.public')

@section('title', 'Katalog Mobil Bekas')

@push('styles')
<style>
    .hero-bjm {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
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
{{-- Hero Banner --}}
<section class="hero-bjm text-white py-5">
    <div class="container py-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 mb-2">
                    <i class="bi bi-geo-alt me-1"></i> Showroom Mobil Bekas Palembang
                </span>
                <h1 class="fw-bold display-6 mb-2">Temukan Mobil Bekas Siap Pakai di Bintang Jaya Motor</h1>
                <p class="mb-0 text-white-50">
                    Cek ketersediaan stok, foto asli, dan spesifikasi lengkap secara daring sebelum berkunjung ke showroom kami.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('formulir.penawaran.create') }}" class="btn btn-light btn-lg fw-semibold px-4">
                    <i class="bi bi-tag-fill text-primary me-2"></i>Tawarkan Mobil Anda
                </a>
                <div class="small text-white-50 mt-2">
                    Ingin menjual mobil? Ajukan penawaran langsung via WhatsApp.
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    {{-- Panel Filter & Pencarian --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body p-3 p-md-4">
            <form method="GET" action="{{ route('katalog.index') }}" class="row g-2 align-items-end">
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
                        <i class="bi bi-funnel me-1"></i>Menampilkan <strong>{{ $daftarMobil->total() }}</strong> unit tersedia.
                    </small>
                    <a href="{{ route('katalog.index') }}" class="small fw-semibold text-decoration-none">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filter
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Grid Kartu Mobil --}}
    <div class="row g-4">
        @forelse ($daftarMobil as $mobil)
            @php
                $fotoSampul = $mobil->fotoUtama ?? $mobil->foto->first();
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm card-mobil overflow-hidden">
                    <a href="{{ route('katalog.show', $mobil) }}" class="text-decoration-none position-relative d-block">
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
                        <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm px-3">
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