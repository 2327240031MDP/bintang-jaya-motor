<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan | Bintang Jaya Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body p-5">
                        <div class="display-3 fw-bold text-secondary mb-2">404</div>
                        <h4 class="fw-bold mb-2">Halaman Tidak Ditemukan</h4>
                        <p class="text-muted small mb-4">
                            Halaman atau data kendaraan yang Anda cari tidak tersedia, telah terjual, atau sudah tidak dipasarkan lagi.
                        </p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Katalog</a>
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary">Ke Dashboard</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>