<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Mobil Bekas') - Showroom Bintang Jaya Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card-mobil {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-mobil:hover {
            transform: translateY(-3px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
        }
        .thumb-foto {
            cursor: pointer;
            opacity: 0.7;
            transition: opacity 0.15s ease, border-color 0.15s ease;
        }
        .thumb-foto:hover,
        .thumb-foto.active {
            opacity: 1;
            border-color: #0d6efd !important;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('katalog.index') }}">
                Bintang Jaya Motor
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublik">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarPublik">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('katalog.*') ? 'active' : '' }}"
                           href="{{ route('katalog.index') }}">
                            Katalog Mobil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('formulir.penawaran.*') ? 'active' : '' }}"
                           href="{{ route('formulir.penawaran.create') }}">
                            Tawarkan Mobil Anda
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-info btn-sm">
                            Dashboard Internal
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                            Login Staff
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-7">
                    <h6 class="fw-bold mb-1">Showroom Bintang Jaya Motor</h6>
                    <p class="small text-secondary mb-1">
                        Jl. Taman Siswa, 20 Ilir D. I, Kec. Ilir Timur I, Kota Palembang (Sebelah Lapangan Hatta)
                    </p>
                    <p class="small text-secondary mb-0">
                        Jam Operasional: Senin – Sabtu, 08.00 – 17.00 WIB
                    </p>
                </div>
                <div class="col-md-5 text-md-end">
                    <a href="https://maps.app.goo.gl/e7JgpJ7GqUN1WwTT9" target="_blank" rel="noopener"
                       class="btn btn-outline-light btn-sm">
                        Lihat Lokasi di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>