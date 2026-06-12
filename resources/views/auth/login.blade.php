<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sertifikat Manager PWA</title>
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('icon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('icon.png') }}" type="image/png">
    <!-- PWA Meta Tags -->
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#37C3D9">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="Sertifikat Manager">
    <link rel="apple-touch-icon" href="{{ asset('icon-192x192.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow-lg">
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="{{ asset('icon.png') }}" alt="App Logo" width="120" class="mb-3" style="mix-blend-mode: multiply; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.1));">
                        <h4 class="fw-bold">Sertifikat Manager</h4>
                        <p class="text-muted small">Sistem Monitoring Sertifikat Digital</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PWA Service Worker Registration -->
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js')
                .then(reg => console.log('[PWA] Service Worker terdaftar di login:', reg.scope))
                .catch(err => console.warn('[PWA] SW gagal:', err));
        });
    }
</script>
</body>
</html>
