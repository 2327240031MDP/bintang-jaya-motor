@extends('layouts.public')

@section('title', 'Tentang Kami & Hubungi Kami')

@push('styles')
<style>
    .hero-about {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    }
    .icon-box {
        width: 44px;
        height: 44px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .step-number {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
{{-- Hero Header --}}
<section class="hero-about text-white py-5">
    <div class="container py-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-25 text-info border border-info border-opacity-25 mb-2">
                    <i class="bi bi-award me-1"></i> Beroperasi Sejak 2011 • Kota Palembang
                </span>
                <h1 class="fw-bold display-6 mb-2">Tentang Showroom Bintang Jaya Motor</h1>
                <p class="mb-0 text-white-50">
                    Showroom jual beli mobil bekas di Kota Palembang yang mengutamakan keterbukaan informasi unit,
                    pemeriksaan serta persiapan kendaraan sebelum dipasarkan, dan pelayanan yang ramah.
                </p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white bg-opacity-10 border border-white border-opacity-10 rounded-3 p-3">
                    <div class="row text-center g-2">
                        <div class="col-6 border-end border-white border-opacity-10">
                            <div class="fs-3 fw-bold text-white">2011</div>
                            <div class="small text-white-50">Tahun Berdiri</div>
                        </div>
                        <div class="col-6">
                            <div class="fs-3 fw-bold text-info">{{ $jumlahSiapDipasarkan }}</div>
                            <div class="small text-white-50">Unit Siap Jual</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
    {{-- Bagian 1: Profil & Standar Layanan --}}
    <div class="row g-4 mb-5 align-items-stretch">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <span class="text-primary small fw-bold text-uppercase">Profil Showroom</span>
                    <h4 class="fw-bold mt-1 mb-3">Mengenal Bintang Jaya Motor</h4>

                    <p class="text-muted mb-3" style="line-height: 1.75;">
                        <strong>Showroom Bintang Jaya Motor</strong> merupakan usaha jual beli mobil bekas di Kota Palembang
                        yang telah menjalankan kegiatan operasionalnya sejak tahun <strong>2011</strong>. Berlokasi strategis
                        di Jl. Taman Siswa (tepat di sebelah Lapangan Hatta), showroom kami melayani pelanggan yang ingin mencari
                        mobil bekas siap pakai maupun menawarkan kendaraan miliknya.
                    </p>

                    <p class="text-muted mb-4" style="line-height: 1.75;">
                        Setiap kendaraan yang masuk ke showroom kami terlebih dahulu melalui tahap pemeriksaan kondisi,
                        persiapan, serta servis atau perapian sesuai kebutuhan sebelum dinyatakan siap dipasarkan. Melalui
                        katalog daring ini, calon pembeli dapat melihat ketersediaan unit, foto, dan spesifikasi secara praktis
                        sebelum berkunjung langsung ke lokasi showroom.
                    </p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="icon-box bg-primary-subtle text-primary">
                                    <i class="bi bi-wrench-adjustable-circle"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Diperiksa &amp; Dipersiapkan</div>
                                    <div class="small text-muted">Setiap unit melewati tahap pengecekan &amp; perapian sebelum dipajang.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-3">
                                <div class="icon-box bg-success-subtle text-success">
                                    <i class="bi bi-check2-square"></i>
                                </div>
                                <div>
                                    <div class="fw-bold small">Stok Terpantau Akurat</div>
                                    <div class="small text-muted">Katalog hanya menampilkan unit yang benar-benar siap dipasarkan.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Layanan Kami --}}
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4">
                    <span class="text-primary small fw-bold text-uppercase">Layanan Kami</span>
                    <h4 class="fw-bold mt-1 mb-3">Apa yang Kami Layani?</h4>

                    <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                        <div class="icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-car-front"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Penjualan Mobil Bekas</div>
                            <p class="small text-muted mb-0">
                                Pilihan mobil bekas berbagai merek dan kategori dengan informasi spesifikasi, foto unit, dan harga katalog yang jelas.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-3 pb-3 border-bottom">
                        <div class="icon-box bg-info-subtle text-info">
                            <i class="bi bi-tag"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Terima Penawaran Jual Mobil</div>
                            <p class="small text-muted mb-0">
                                Ingin menjual mobil Anda? Kirimkan detail singkat kendaraan melalui formulir daring untuk kami tindak lanjuti via WhatsApp.
                            </p>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3">
                        <div class="icon-box bg-success-subtle text-success">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div>
                            <div class="fw-bold">Konsultasi &amp; Cek Unit Langsung</div>
                            <p class="small text-muted mb-0">
                                Diskusikan kondisi unit atau jadwalkan kunjungan pengecekan fisik langsung ke showroom kami di Palembang.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 2: Alur Singkat Transaksi --}}
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <span class="text-primary small fw-bold text-uppercase">Mudah &amp; Transparan</span>
                <h4 class="fw-bold mt-1 mb-0">Alur Layanan di Bintang Jaya Motor</h4>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-4">
                    <div class="step-number bg-primary text-white mx-auto mb-2">1</div>
                    <h6 class="fw-bold mb-1">Pilih Unit di Katalog</h6>
                    <p class="small text-muted mb-0">
                        Telusuri daftar mobil yang siap dipasarkan, bandingkan spesifikasi, tahun, dan foto unit dari rumah.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="step-number bg-primary text-white mx-auto mb-2">2</div>
                    <h6 class="fw-bold mb-1">Hubungi via WhatsApp</h6>
                    <p class="small text-muted mb-0">
                        Ajukan minat beli atau penawaran jual melalui formulir agar tim kami langsung menerima data unit Anda.
                    </p>
                </div>
                <div class="col-md-4">
                    <div class="step-number bg-primary text-white mx-auto mb-2">3</div>
                    <h6 class="fw-bold mb-1">Cek Unit di Showroom</h6>
                    <p class="small text-muted mb-0">
                        Datang langsung ke Jl. Taman Siswa untuk melihat kondisi fisik kendaraan dan menyelesaikan kesepakatan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 3: Hubungi Kami & Peta Lokasi --}}
    <div class="row g-4 align-items-stretch" id="hubungi-kami">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <span class="text-primary small fw-bold text-uppercase">Hubungi Kami</span>
                    <h4 class="fw-bold mt-1 mb-3">Kontak &amp; Jam Operasional</h4>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="icon-box bg-light border text-primary">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">Alamat Showroom</div>
                            <div class="small text-muted">
                                Jl. Taman Siswa, 20 Ilir D. I, Kec. Ilir Timur I, Kota Palembang, Sumatera Selatan 30126
                                <span class="d-block text-dark mt-1">(Tepat di sebelah Lapangan Hatta)</span>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="icon-box bg-light border text-primary">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div>
                            <div class="fw-bold small d-flex align-items-center gap-2">
                                <span>Jam Operasional</span>
                                @if ($infoJamLayanan['dalam_jam_layanan'])
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Buka</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Tutup</span>
                                @endif
                            </div>
                            <div class="small text-muted">
                                Senin – Sabtu: {{ $infoJamLayanan['jam_buka'] }} – {{ $infoJamLayanan['jam_tutup'] }} WIB<br>
                                Minggu: Tutup
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 mb-4">
                        <div class="icon-box bg-light border text-success">
                            <i class="bi bi-whatsapp"></i>
                        </div>
                        <div>
                            <div class="fw-bold small">WhatsApp Showroom</div>
                            <div class="small text-muted">{{ $nomorWaTampil }} (Pemilik: Sanny Widjaja)</div>
                        </div>
                    </div>

                    @if (! $infoJamLayanan['dalam_jam_layanan'])
                        <div class="alert alert-warning small py-2 mb-3">
                            <i class="bi bi-info-circle me-1"></i>{{ $infoJamLayanan['keterangan'] }}
                        </div>
                    @endif

                    <div class="mt-auto d-grid gap-2">
                        <a href="{{ $waUmumUrl }}" target="_blank" rel="noopener" class="btn btn-success fw-semibold">
                            <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp Showroom
                        </a>
                        <a href="https://maps.app.goo.gl/e7JgpJ7GqUN1WwTT9" target="_blank" rel="noopener"
                           class="btn btn-outline-primary">
                            <i class="bi bi-map me-2"></i>Buka Rute di Google Maps
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm h-100 overflow-hidden">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">
                        <i class="bi bi-pin-map-fill text-danger me-2"></i>Peta Lokasi Showroom
                    </span>
                    <small class="text-muted">Jl. Taman Siswa, Palembang</small>
                </div>
                <div class="flex-grow-1" style="min-height: 360px;">
                    <iframe
                        title="Lokasi Showroom Bintang Jaya Motor Palembang"
                        src="https://maps.google.com/maps?q=Bintang%20Jaya%20Motor%20Jl.%20Taman%20Siswa%20Palembang&t=&z=16&ie=UTF8&iwloc=&output=embed"
                        width="100%"
                        height="100%"
                        style="border: 0; min-height: 360px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    {{-- Bagian 4: Call to Action Penutup --}}
    <div class="card shadow-sm mt-5 border-0" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
        <div class="card-body p-4 p-md-5 text-white d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h4 class="fw-bold mb-1">Siap Mencari atau Menjual Mobil Anda?</h4>
                <p class="small text-white-50 mb-0">
                    Lihat koleksi unit yang siap dipasarkan saat ini atau ajukan penawaran kendaraan Anda secara daring.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('katalog.index') }}" class="btn btn-primary fw-semibold px-4">
                    <i class="bi bi-grid me-1"></i>Lihat Katalog Mobil
                </a>
                <a href="{{ route('formulir.penawaran.create') }}" class="btn btn-light fw-semibold px-4">
                    <i class="bi bi-tag me-1"></i>Tawarkan Mobil Anda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection