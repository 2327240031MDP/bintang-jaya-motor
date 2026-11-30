<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Showroom Bintang Jaya Motor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="text-center fw-bold mb-1">Bintang Jaya Motor</h4>
                        <p class="text-center text-muted small mb-4">Masuk ke Panel Internal Showroom</p>

                        @if (session('status'))
                            <div class="alert alert-success small">{{ session('status') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger small">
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
                                <label for="username" class="form-label">Username</label>
                                <input type="text" name="username" id="username"
                                       class="form-control" value="{{ old('username') }}" required autofocus>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                           class="form-control" required>
                                    <button type="button" class="btn btn-outline-secondary"
                                            id="togglePassword" aria-label="Tampilkan atau sembunyikan password">
                                        Lihat
                                    </button>
                                </div>
                                <div id="capsLockWarning" class="form-text text-warning fw-semibold d-none mt-1">
                                    Caps Lock sedang aktif.
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Masuk</button>
                        </form>
                        <a href="{{ route('katalog.index') }}" class="d-block text-center small mt-3 text-decoration-none">
                            ← Kembali ke Katalog Mobil
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordBtn = document.getElementById('togglePassword');
        const capsLockWarning = document.getElementById('capsLockWarning');

        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePasswordBtn.textContent = isPassword ? 'Sembunyi' : 'Lihat';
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