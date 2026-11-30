@extends('layouts.public')

@section('title', 'Katalog Mobil Bekas')

@section('content')
{{-- Hero Banner --}}
<section class="bg-primary text-white py-5">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">Katalog Mobil Bekas Bintang Jaya Motor</h1>
                <p class="mb-0 text-white-50">
                    Temukan mobil bekas berkualitas siap pakai di Palembang. Cek spesifikasi lengkap secara daring sebelum berkunjung ke showroom.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                {{-- Tombol ini akan diaktifkan menuju Formulir Penawaran Jual pada Fase 5 --}}
                <button type="button" class="btn btn-light fw-semibold" disabled
                        title="Akan diaktifkan pada Fase 5">
                    Ingin Menjual Mobil? (Fase 5)
                </button>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
    {{-- Panel Filter & Pencarian --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('katalog.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted mb-1">Cari Kendaraan</label>
                    <input type="text" name="q" class="form-control"
                           placeholder="Contoh: Sigra, Innova, Hitam..." value="{{ request('q') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Merek</label>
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
                    <label class="form-label small text-muted mb-1">Kategori</label>
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" @selected(request('kategori_id') == $kategori->id)>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach ($daftarTahun as $thn)
                            <option value="{{ $thn }}" @selected(request('tahun') == $thn)>
                                {{ $thn }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted mb-1">Urutkan</label>
                    <select name="urut" class="form-select">
                        <option value="terbaru" @selected(request('urut', 'terbaru') === 'terbaru')>Terbaru</option>
                        <option value="harga_asc" @selected(request('urut') === 'harga_asc')>Harga Terendah</option>
                        <option value="harga_desc" @selected(request('urut') === 'harga_desc')>Harga Tertinggi</option>
                        <option value="tahun_desc" @selected(request('urut') === 'tahun_desc')>Tahun Terbaru</option>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>

            @if (request()->hasAny(['q', 'merek_id', 'kategori_id', 'tahun', 'urut']))
                <div class="mt-2 d-flex justify-content-between align-items-center">
                    <small class="text-muted">Menampilkan {{ $daftarMobil->total() }} unit tersedia.</small>
                    <a href="{{ route('katalog.index') }}" class="small text-decoration-none">Reset Filter</a>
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
                <div class="card h-100 shadow-sm border-0 card-mobil overflow-hidden">
                    <a href="{{ route('katalog.show', $mobil) }}" class="text-decoration-none">
                        @if ($fotoSampul)
                            <img src="{{ asset('storage/' . $fotoSampul->path_foto) }}"
                                 alt="{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}"
                                 class="card-img-top object-fit-cover" style="height: 220px;">
                        @else
                            <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                                 style="height: 220px;">
                                Foto Belum Tersedia
                            </div>
                        @endif
                    </a>

                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <span class="badge bg-light text-dark border">{{ $mobil->tahun }}</span>
                            @if ($mobil->kategori)
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $mobil->kategori->nama_kategori }}</span>
                            @endif
                        </div>

                        <h5 class="card-title fw-bold mb-1">
                            <a href="{{ route('katalog.show', $mobil) }}" class="text-dark text-decoration-none">
                                {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}
                            </a>
                        </h5>

                        <div class="fs-5 fw-bold text-primary mb-2">
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                        </div>

                        <div class="small text-muted mb-3">
                            {{ $mobil->warna }}
                            @if ($mobil->transmisi) • {{ $mobil->transmisi }} @endif
                            @if ($mobil->kilometer) • {{ number_format($mobil->kilometer, 0, ',', '.') }} km @endif
                        </div>

                        <div class="mt-auto">
                            <a href="{{ route('katalog.show', $mobil) }}" class="btn btn-outline-primary w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm text-center py-5">
                    <div class="card-body">
                        <h5 class="text-muted mb-2">Belum ada kendaraan yang sesuai</h5>
                        <p class="text-muted small mb-3">
                            Coba ubah kata kunci atau reset filter pencarian Anda.
                        </p>
                        <a href="{{ route('katalog.index') }}" class="btn btn-primary btn-sm">Tampilkan Semua Mobil</a>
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