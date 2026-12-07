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

    <footer class="footer-bjm py-4 mt-5">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-7">
                    <div class="fw-bold text-white mb-1">Showroom Bintang Jaya Motor</div>
                    <p class="small mb-1 text-secondary">
                        <i class="bi bi-geo-alt me-1"></i>
                        Jl. Taman Siswa, 20 Ilir D. I, Kec. Ilir Timur I, Kota Palembang (Sebelah Lapangan Hatta)
                    </p>
                    <p class="small mb-0 text-secondary">
                        <i class="bi bi-clock me-1"></i>
                        Jam Operasional: Senin – Sabtu, 08.00 – 17.00 WIB
                    </p>
                </div>
                <div class="col-md-5 text-md-end d-flex flex-wrap justify-content-md-end gap-2">
                    <a href="{{ route('tentang') }}" class="btn btn-outline-light btn-sm px-3">
                        <i class="bi bi-info-circle me-1"></i> Tentang &amp; Kontak
                    </a>
                    <a href="https://maps.app.goo.gl/e7JgpJ7GqUN1WwTT9" target="_blank" rel="noopener"
                       class="btn btn-outline-light btn-sm px-3">
                        <i class="bi bi-map me-1"></i> Google Maps
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>