<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Bintang Jaya Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Bintang Jaya Motor</a>
            <div class="d-flex align-items-center text-white gap-3">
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
            <aside class="col-md-3 col-lg-2 mb-3">
                <div class="list-group shadow-sm">
                    <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action active">
                        Dashboard
                    </a>
                    <span class="list-group-item text-muted small fw-bold bg-light">OPERASIONAL</span>
                    <a href="#" class="list-group-item list-group-item-action disabled">Inventaris Mobil (Fase 3)</a>
                    <a href="#" class="list-group-item list-group-item-action disabled">Servis / Persiapan (Fase 3)</a>
                    <a href="#" class="list-group-item list-group-item-action disabled">Mobil Keluar (Fase 3)</a>
                    <a href="#" class="list-group-item list-group-item-action disabled">Aging Stock (Fase 6)</a>
                    <a href="#" class="list-group-item list-group-item-action disabled">Minat & Penawaran (Fase 7)</a>

                    @if (auth()->user()->isPemilik())
                        <span class="list-group-item text-muted small fw-bold bg-light">KHUSUS PEMILIK</span>
                        <a href="{{ route('tes.pemilik') }}" class="list-group-item list-group-item-action">
                            Tes Akses Pemilik
                        </a>
                        <a href="#" class="list-group-item list-group-item-action disabled">Laporan Operasional (Fase 8)</a>
                        <a href="#" class="list-group-item list-group-item-action disabled">Pengaturan Sistem (Fase 6)</a>
                        <a href="#" class="list-group-item list-group-item-action disabled">Kelola Akun (Fase 9)</a>
                    @endif
                </div>
            </aside>

            <main class="col-md-9 col-lg-10">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>