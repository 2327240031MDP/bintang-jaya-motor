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
            <li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog Mobil</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $mobil->merek->nama_merek }} {{ $mobil->tipe }} ({{ $mobil->tahun }})
            </li>
        </ol>
    </nav>

    <div class="row g-4">
        {{-- Kolom Kiri: Galeri Foto --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 overflow-hidden mb-3">
                @if ($fotoUtama)
                    <img id="fotoUtamaPreview"
                         src="{{ asset('storage/' . $fotoUtama->path_foto) }}"
                         alt="{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}"
                         class="w-100 object-fit-cover" style="height: 430px;">
                @else
                    <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                         style="height: 430px;">
                        Foto Kendaraan Belum Tersedia
                    </div>
                @endif
            </div>

            @if ($mobil->foto->count() > 1)
                <div class="row g-2">
                    @foreach ($mobil->foto as $foto)
                        <div class="col-3 col-md-2">
                            <img src="{{ asset('storage/' . $foto->path_foto) }}"
                                 alt="Foto {{ $loop->iteration }}"
                                 class="img-fluid rounded border border-2 thumb-foto {{ $foto->id === $fotoUtama->id ? 'active' : '' }}"
                                 style="height: 72px; width: 100%; object-fit: cover;"
                                 onclick="gantiFotoUtama(this)">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Info Utama, Spesifikasi, Deskripsi, & Tombol CTA --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <div class="d-flex gap-2 mb-2">
                        <span class="badge bg-success">Siap Dipasarkan</span>
                        @if ($mobil->kategori)
                            <span class="badge bg-info-subtle text-info-emphasis">{{ $mobil->kategori->nama_kategori }}</span>
                        @endif
                    </div>

                    <h3 class="fw-bold mb-1">{{ $mobil->merek->nama_merek }} {{ $mobil->tipe }}</h3>
                    <div class="text-muted small mb-3">Tahun {{ $mobil->tahun }} • Warna {{ $mobil->warna }}</div>

                    <div class="p-3 bg-primary-subtle rounded mb-3">
                        <div class="small text-primary-emphasis">Harga Jual</div>
                        <div class="fs-3 fw-bold text-primary">
                            {{ $mobil->harga_jual ? 'Rp ' . number_format($mobil->harga_jual, 0, ',', '.') : 'Hubungi Showroom' }}
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Spesifikasi Kendaraan</h6>
                    <table class="table table-sm table-striped mb-3">
                        <tbody>
                            <tr><th width="42%">Merek</th><td>{{ $mobil->merek->nama_merek }}</td></tr>
                            <tr><th>Tipe / Model</th><td>{{ $mobil->tipe }}</td></tr>
                            <tr><th>Kategori</th><td>{{ $mobil->kategori->nama_kategori ?? '-' }}</td></tr>
                            <tr><th>Tahun</th><td>{{ $mobil->tahun }}</td></tr>
                            <tr><th>Warna</th><td>{{ $mobil->warna }}</td></tr>
                            <tr><th>Transmisi</th><td>{{ $mobil->transmisi ?? '-' }}</td></tr>
                            <tr><th>Bahan Bakar</th><td>{{ $mobil->bahan_bakar ?? '-' }}</td></tr>
                            <tr>
                                <th>Kilometer</th>
                                <td>{{ $mobil->kilometer ? number_format($mobil->kilometer, 0, ',', '.') . ' km' : '-' }}</td>
                            </tr>
                        </tbody>
                    </table>

                    @if ($mobil->deskripsi)
                        <h6 class="fw-bold mb-1">Deskripsi</h6>
                        <p class="small text-muted mb-3">{{ $mobil->deskripsi }}</p>
                    @endif

                    <div class="p-3 bg-light border rounded small text-muted mb-3">
                        <div class="fw-semibold text-dark mb-1">Informasi Layanan Showroom</div>
                        <div>{{ $infoJamLayanan['keterangan'] }}</div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="{{ route('formulir.minat.create', $mobil) }}" class="btn btn-success btn-lg fw-semibold">
                            Ajukan Minat Beli via WhatsApp
                        </a>
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Rekomendasi Mobil Lainnya --}}
    @if ($mobilLainnya->isNotEmpty())
        <hr class="my-5">
        <h5 class="fw-bold mb-3">Mobil Lainnya di Showroom</h5>
        <div class="row g-3">
            @foreach ($mobilLainnya as $item)
                @php
                    $fotoItem = $item->fotoUtama ?? $item->foto->first();
                @endphp
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm border-0 card-mobil overflow-hidden">
                        <a href="{{ route('katalog.show', $item) }}">
                            @if ($fotoItem)
                                <img src="{{ asset('storage/' . $fotoItem->path_foto) }}"
                                     alt="{{ $item->tipe }}" class="card-img-top object-fit-cover" style="height: 170px;">
                            @else
                                <div class="bg-secondary-subtle text-muted d-flex align-items-center justify-content-center"
                                     style="height: 170px;">
                                    No Foto
                                </div>
                            @endif
                        </a>
                        <div class="card-body">
                            <h6 class="fw-bold mb-1">{{ $item->merek->nama_merek }} {{ $item->tipe }} ({{ $item->tahun }})</h6>
                            <div class="fw-semibold text-primary small mb-2">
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