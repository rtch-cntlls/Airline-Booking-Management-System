<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Skyline Operations Control Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('style/auth.css') }}">
</head>
<body class="h-100 bg-white text-secondary">

    <div id="login-content" class="container-fluid h-100 p-0 d-flex flex-column">
        <header class="enterprise-header px-4 py-3 border-bottom d-flex align-items-center justify-content-between bg-white">
            <div class="d-flex align-items-center gap-3">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="Skyline Logo" width="40" height="38" class="me-2">
                </div>
                <div>
                    <h6 class="mb-0 fw-semibold text-dark tracking-tight">Skyline Airline Management System</h6>
                    <span class="text-muted small">Administration &amp; Control Center</span>
                </div>
            </div>
        </header>

        <div class="row g-0 flex-grow-1 overflow-hidden">
            <div class="col-lg-6 enterprise-info-panel d-none d-lg-flex flex-column justify-content-center p-5 text-white position-relative overflow-hidden">
                <div class="position-absolute top-0 end-0 h-100 w-100 p-0 z-1 pointer-events-none">
                    <svg class="h-100 w-100" viewBox="0 0 100 100" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="curtainTexture" x1="0%" y1="0%" x2="100%" y2="0%">
                                <stop offset="0%" stop-color="#090d16" />
                                <stop offset="15%" stop-color="#0f172a" />
                                <stop offset="30%" stop-color="#1e293b" />
                                <stop offset="45%" stop-color="#0f172a" />
                                <stop offset="60%" stop-color="#090d16" />
                                <stop offset="75%" stop-color="#1e293b" />
                                <stop offset="90%" stop-color="#0f172a" />
                                <stop offset="100%" stop-color="#090d16" />
                            </linearGradient>
                        </defs>
                        <path d="M 0,0 L 100,0 L 100,100 L 0,100 Z" fill="url(#curtainTexture)" />
                    </svg>
                </div>

                <div class="position-relative z-2 px-xl-5">
                    <h1 class="display-5 fw-semibold text-white tracking-tight mb-3">Flight Operations Management</h1>
                    <p class="lead text-light opacity-75 fs-6">
                        Secure gateway for airline dispatchers, administrative personnel, financial auditors, and infrastructure supervisors.
                    </p>
                </div>
            </div>

            <div class="col-lg-6 d-flex flex-column justify-content-between bg-white p-4 p-sm-5 overflow-y-auto">
                <div class="w-100 mx-auto my-auto" style="max-width: 420px;">
                    <div class="mb-4">
                        <div class="mb-4">
                            <img src="{{ asset('images/logo.png') }}" alt="Skyline Logo" width="40" height="38" class="me-2">
                        </div>
                        <h2 class="fw-semibold text-dark fs-3 mb-1 tracking-tight">Welcome Back</h2>
                        <p class="text-muted small">Please input your administrative enterprise credentials to continue.</p>
                    </div>

                    @if($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 small py-2 px-3 mb-3" role="alert">
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium text-dark">Email Address</label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                class="form-control form-control-enterprise @error('email') is-invalid @enderror"
                                placeholder="admin@skyline-operations.com"
                                required
                                autofocus
                            >
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label small fw-medium text-dark">Password</label>
                                <a href="#" class="small text-decoration-none text-primary fw-medium">Forgot password?</a>
                            </div>
                            <div class="input-group">
                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    autocomplete="current-password"
                                    class="form-control form-control-enterprise border-end-0 @error('password') is-invalid @enderror"
                                    placeholder="Enter secure password"
                                    required
                                >
                                <button type="button" id="togglePassword" class="btn btn-outline-secondary border-start-0 text-muted bg-transparent" aria-label="Toggle password visibility" tabindex="-1">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" name="remember" value="1" class="form-check-input rounded-1" id="rememberDevice" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="rememberDevice">Remember this device session</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="loginBtn" class="btn btn-enterprise-primary fw-medium py-2 shadow-sm d-flex align-items-center justify-content-center">
                                <span id="btnText">Sign In to Control Center</span>
                                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <footer class="pt-4 border-top text-center text-muted small">
                    <div class="d-flex justify-content-center gap-3 mb-2 flex-wrap">
                        <a href="#" class="text-decoration-none text-muted">Privacy Policy</a>
                        <span>&bull;</span>
                        <a href="#" class="text-decoration-none text-muted">Terms of Use</a>
                        <span>&bull;</span>
                        <a href="#" class="text-decoration-none text-muted">Security Notice</a>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            document.getElementById('btnText').textContent = 'Authenticating...';
            document.getElementById('btnSpinner').classList.remove('d-none');
        });

        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePassword.addEventListener('click', function() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            toggleIcon.classList.toggle('bi-eye', !isHidden);
            toggleIcon.classList.toggle('bi-eye-slash', isHidden);
        });
    </script>
</body>
</html>
