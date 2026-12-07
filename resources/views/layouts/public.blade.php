<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Mobil Bekas') - Showroom Bintang Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bjm-navy: #0f172a;
            --bjm-slate: #1e293b;
            --bjm-accent: #2563eb;
            --bjm-bg: #f8fafc;
            --bjm-border: #e2e8f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bjm-bg);
            color: #1e293b;
        }
        .navbar-bjm {
            background-color: var(--bjm-navy);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-bjm .nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            border-radius: 0.5rem;
            transition: color 0.15s ease, background-color 0.15s ease;
        }
        .navbar-bjm .nav-link:hover,
        .navbar-bjm .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.09);
        }
        .card {
            border: 1px solid var(--bjm-border) !important;
            border-radius: 0.75rem;
        }
        .card-mobil {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .card-mobil:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.12) !important;
        }
        .thumb-foto {
            cursor: pointer;
            opacity: 0.65;
            transition: opacity 0.15s ease, border-color 0.15s ease;
        }
        .thumb-foto:hover,
        .thumb-foto.active {
            opacity: 1;
            border-color: var(--bjm-accent) !important;
        }
        .form-control, .form-select {
            border-color: #cbd5e1;
            border-radius: 0.5rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--bjm-accent);
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }
        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
        }
        .footer-bjm {
            background-color: var(--bjm-navy);
            color: #cbd5e1;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .footer-link {
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.15s ease;
        }
        .footer-link:hover {
            color: #ffffff;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-bjm sticky-top py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('katalog.index') }}">
                <span class="bg-primary text-white rounded-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 32px; height: 32px;">
                    <i class="bi bi-car-front-fill"></i>
                </span>
                <span>Bintang Jaya Motor</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublik">
                <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}"
                           href="{{ route('katalog.index') }}">
                            <i class="bi bi-grid me-1"></i> Katalog Mobil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('formulir.penawaran.*') ? 'active' : '' }}"
                           href="{{ route('formulir.penawaran.create') }}">
                            <i class="bi bi-tag me-1"></i> Tawarkan Mobil Anda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tentang') ? 'active' : '' }}"
                           href="{{ route('tentang') }}">
                            <i class="bi bi-building me-1"></i> Tentang Kami
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2 mt-2 mt-lg-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Internal
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Staff
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="footer-bjm pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                {{-- Kolom 1: Profil Singkat --}}
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="bg-primary text-white rounded-2 d-inline-flex align-items-center justify-content-center"
                              style="width: 30px; height: 30px;">
                            <i class="bi bi-car-front-fill"></i>
                        </span>
                        <span class="fw-bold text-white fs-5">Bintang Jaya Motor</span>
                    </div>
                    <p class="small text-secondary mb-3" style="line-height: 1.65;">
                        Showroom jual beli mobil bekas di Kota Palembang yang beroperasi sejak 2011.
                        Setiap unit melalui tahap pemeriksaan dan persiapan sebelum siap dipasarkan.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @if (! empty($footerInfo['wa_umum_url']))
                            <a href="{{ $footerInfo['wa_umum_url'] }}" target="_blank" rel="noopener"
                               class="btn btn-success btn-sm px-3">
                                <i class="bi bi-whatsapp me-1"></i> Chat WhatsApp
                            </a>
                        @endif
                        <a href="https://maps.app.goo.gl/e7JgpJ7GqUN1WwTT9" target="_blank" rel="noopener"
                           class="btn btn-outline-light btn-sm px-3">
                            <i class="bi bi-map me-1"></i> Google Maps
                        </a>
                    </div>
                </div>

                {{-- Kolom 2: Navigasi Publik --}}
                <div class="col-6 col-lg-3 offset-lg-1">
                    <h6 class="text-white fw-bold small text-uppercase mb-3" style="letter-spacing: 0.05em;">
                        Navigasi
                    </h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        <li>
                            <a href="{{ route('katalog.index') }}" class="footer-link">
                                <i class="bi bi-chevron-right small me-1"></i>Katalog Mobil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('formulir.penawaran.create') }}" class="footer-link">
                                <i class="bi bi-chevron-right small me-1"></i>Tawarkan Mobil Anda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('tentang') }}" class="footer-link">
                                <i class="bi bi-chevron-right small me-1"></i>Tentang &amp; Hubungi Kami
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Kolom 3: Lokasi & Jam Operasional Dinamis --}}
                <div class="col-6 col-lg-4">
                    <h6 class="text-white fw-bold small text-uppercase mb-3" style="letter-spacing: 0.05em;">
                        Lokasi &amp; Jam Layanan
                    </h6>
                    <ul class="list-unstyled small text-secondary d-flex flex-column gap-2 mb-0">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-geo-alt-fill text-primary mt-1"></i>
                            <span>
                                Jl. Taman Siswa, 20 Ilir D. I, Kec. Ilir Timur I, Kota Palembang
                                (Sebelah Lapangan Hatta)
                            </span>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bi bi-clock-fill text-primary mt-1"></i>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="text-light">
                                        Senin – Sabtu, {{ $footerInfo['jam_buka'] }} – {{ $footerInfo['jam_tutup'] }} WIB
                                    </span>
                                    @if ($footerInfo['dalam_jam_layanan'])
                                        <span class="badge bg-success-subtle text-success" style="font-size: 0.68rem;">Buka</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis" style="font-size: 0.68rem;">Tutup</span>
                                    @endif
                                </div>
                                <div class="text-secondary" style="font-size: 0.78rem;">Minggu: Tutup</div>
                            </div>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp text-success"></i>
                            <span class="text-light">{{ $footerInfo['nomor_wa_tampil'] }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary">
                <div>&copy; {{ date('Y') }} Showroom Bintang Jaya Motor Palembang.</div>
                <div>Showroom Jual Beli Mobil Bekas Palembang</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>