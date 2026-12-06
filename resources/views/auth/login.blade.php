<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Staff - Showroom Bintang Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }
        .login-card {
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .form-control {
            border-color: #cbd5e1;
            border-radius: 0.5rem;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card shadow-lg">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <div class="bg-primary text-white rounded-3 d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width: 48px; height: 48px; font-size: 1.4rem;">
                                <i class="bi bi-car-front-fill"></i>
                            </div>
                            <h4 class="fw-bold mb-1">Bintang Jaya Motor</h4>
                            <p class="text-muted small mb-0">Panel Internal Manajemen Showroom</p>
                        </div>

                        @if (session('status'))
                            <div class="alert alert-success small py-2">
                                <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small py-2">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.proses') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="username" class="form-label small fw-semibold">Username</label>
                                <input type="text" name="username" id="username"
                                       class="form-control" placeholder="Masukkan username"
                                       value="{{ old('username') }}" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label small fw-semibold">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                           class="form-control" placeholder="Masukkan password" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                            id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                                        <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                                <div id="capsLockWarning" class="form-text text-warning fw-semibold d-none mt-1">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Caps Lock sedang aktif.
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                Masuk ke Sistem
                            </button>
                        </form>

                        <a href="{{ route('katalog.index') }}"
                           class="d-block text-center small mt-4 text-muted text-decoration-none">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Katalog Mobil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('togglePassword');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');
        const capsLockWarning = document.getElementById('capsLockWarning');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePasswordIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            passwordInput.focus();
        });

        function checkCapsLock(event) {
            if (typeof event.getModifierState === 'function') {
                const isCapsOn = event.getModifierState('CapsLock');
                capsLockWarning.classList.toggle('d-none', !isCapsOn);
            }
        }

        passwordInput.addEventListener('keydown', checkCapsLock);
        passwordInput.addEventListener('keyup', checkCapsLock);
    </script>
</body>
</html>