<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Bintang Jaya Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark d-print-none">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Bintang Jaya Motor</a>
            <div class="d-flex align-items-center text-white gap-3">
                <a href="{{ route('katalog.index') }}" target="_blank" class="btn btn-outline-info btn-sm">
                    Lihat Katalog
                </a>
                <span class="small">
                    {{ auth()->user()->nama }}
                    <span class="badge bg-info text-dark text-uppercase">{{ auth()->user()->role }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row">
            <aside class="col-md-3 col-lg-2 mb-3 d-print-none">
                <div class="list-group shadow-sm">
                    <a href="{{ route('dashboard') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <span class="list-group-item text-muted small fw-bold bg-light">OPERASIONAL</span>
                    <a href="{{ route('mobil.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('mobil.*') ? 'active' : '' }}">
                        Inventaris Mobil
                    </a>
                    <a href="{{ route('persiapan.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('persiapan.*') ? 'active' : '' }}">
                        Servis / Persiapan
                    </a>
                    <a href="{{ route('mobil-keluar.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('mobil-keluar.*') ? 'active' : '' }}">
                        Mobil Keluar
                    </a>
                    <a href="{{ route('aging-stock.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('aging-stock.*') ? 'active' : '' }}">
                        Aging Stock
                    </a>
                    <a href="{{ route('pengajuan.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('pengajuan.*') ? 'active' : '' }}">
                        Minat &amp; Penawaran
                    </a>

                    @if (auth()->user()->isPemilik())
                        <span class="list-group-item text-muted small fw-bold bg-light">KHUSUS PEMILIK</span>
                        <a href="{{ route('laporan.index') }}"
                           class="list-group-item list-group-item-action {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                            Laporan Operasional
                        </a>
                        <a href="{{ route('master.index') }}"
                           class="list-group-item list-group-item-action {{ request()->routeIs('master.*') ? 'active' : '' }}">
                            Data Master
                        </a>
                        <a href="{{ route('pengaturan.edit') }}"
                           class="list-group-item list-group-item-action {{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
                            Pengaturan Sistem
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="list-group-item list-group-item-action {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            Kelola Akun
                        </a>
                    @endif
                </div>
            </aside>

            <main class="col-md-9 col-lg-10">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-print-none" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-print-none" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger d-print-none">
                        <ul class="mb-0 ps-3">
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