<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Bintang Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bjm-navy: #0f172a;
            --bjm-accent: #2563eb;
            --bjm-bg: #f1f5f9;
            --bjm-border: #e2e8f0;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--bjm-bg);
            color: #1e293b;
        }
        .navbar-admin {
            background-color: var(--bjm-navy);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .sidebar-card {
            background: #ffffff;
            border: 1px solid var(--bjm-border);
            border-radius: 0.75rem;
            padding: 0.75rem;
        }
        .sidebar-section {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.35rem;
            text-transform: uppercase;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.55rem 0.75rem;
            border-radius: 0.5rem;
            color: #334155;
            font-size: 0.88rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar-link i {
            font-size: 1rem;
            color: #64748b;
        }
        .sidebar-link:hover {
            background-color: #f1f5f9;
            color: var(--bjm-navy);
        }
        .sidebar-link.active {
            background-color: #eff6ff;
            color: var(--bjm-accent);
            font-weight: 600;
        }
        .sidebar-link.active i {
            color: var(--bjm-accent);
        }
        .card {
            border: 1px solid var(--bjm-border) !important;
            border-radius: 0.75rem;
        }
        .card-header {
            border-bottom: 1px solid var(--bjm-border);
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
            padding: 0.85rem 1.1rem;
        }
        .table thead th {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom-width: 1px;
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }
        .table tbody td {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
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
        .badge {
            font-weight: 600;
            padding: 0.38em 0.65em;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-admin sticky-top py-2 d-print-none">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <span class="bg-primary text-white rounded-2 d-inline-flex align-items-center justify-content-center"
                      style="width: 30px; height: 30px;">
                    <i class="bi bi-car-front-fill"></i>
                </span>
                <span>Bintang Jaya Motor</span>
            </a>

            <div class="d-flex align-items-center text-white gap-2 gap-md-3">
                <a href="{{ route('katalog.index') }}" target="_blank" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i>
                    <span class="d-none d-sm-inline">Lihat Katalog</span>
                </a>
                <div class="small d-none d-md-flex align-items-center gap-2 border-start border-secondary ps-3">
                    <span>{{ auth()->user()->nama }}</span>
                    <span class="badge bg-primary-subtle text-primary text-uppercase">{{ auth()->user()->role }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-3 px-lg-4 py-4">
        <div class="row g-4">
            <aside class="col-md-3 col-lg-2 d-print-none">
                <div class="sidebar-card shadow-sm">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>

                    <div class="sidebar-section">Operasional</div>
                    <a href="{{ route('mobil.index') }}"
                       class="sidebar-link {{ request()->routeIs('mobil.*') ? 'active' : '' }}">
                        <i class="bi bi-car-front"></i>
                        <span>Inventaris Mobil</span>
                    </a>
                    <a href="{{ route('persiapan.index') }}"
                       class="sidebar-link {{ request()->routeIs('persiapan.*') ? 'active' : '' }}">
                        <i class="bi bi-tools"></i>
                        <span>Servis / Persiapan</span>
                    </a>
                    <a href="{{ route('mobil-keluar.index') }}"
                       class="sidebar-link {{ request()->routeIs('mobil-keluar.*') ? 'active' : '' }}">
                        <i class="bi bi-check2-circle"></i>
                        <span>Mobil Keluar</span>
                    </a>
                    <a href="{{ route('aging-stock.index') }}"
                       class="sidebar-link {{ request()->routeIs('aging-stock.*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle"></i>
                        <span>Aging Stock</span>
                    </a>
                    <a href="{{ route('pengajuan.index') }}"
                       class="sidebar-link {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Minat &amp; Penawaran</span>
                    </a>

                    @if (auth()->user()->isPemilik())
                        <div class="sidebar-section">Khusus Pemilik</div>
                        <a href="{{ route('laporan.index') }}"
                           class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Laporan Operasional</span>
                        </a>
                        <a href="{{ route('master.index') }}"
                           class="sidebar-link {{ request()->routeIs('master.*') ? 'active' : '' }}">
                            <i class="bi bi-tags"></i>
                            <span>Data Master</span>
                        </a>
                        <a href="{{ route('pengaturan.edit') }}"
                           class="sidebar-link {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                            <i class="bi bi-sliders"></i>
                            <span>Pengaturan Sistem</span>
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="bi bi-people"></i>
                            <span>Kelola Akun</span>
                        </a>
                    @endif
                </div>
            </aside>

            <main class="col-md-9 col-lg-10">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm d-print-none" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm d-print-none" role="alert">
                        <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm d-print-none">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali isian Anda:</div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>