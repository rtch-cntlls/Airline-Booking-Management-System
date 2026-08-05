<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Skyline Operations Control Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../style/auth.css">
    <link rel="stylesheet" href="../style/custom.css">
</head>
<body class="h-100 bg-enterprise text-secondary">

    <div id="login-content" class="container-fluid h-100 p-0 d-flex flex-column">
        <header class="enterprise-header px-4 py-3 border-bottom d-flex align-items-center justify-content-between bg-white bg-opacity-75 backdrop-blur">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-icon-wrapper bg-dark text-white rounded-2 d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px;">
                    <i class="bi bi-airplane-engines"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-semibold text-dark tracking-tight">Skyline Airline Management System</h6>
                    <span class="text-muted small">Enterprise Administration & Control Center</span>
                </div>
            </div>
            <div class="d-none d-sm-flex align-items-center aling-items-center gap-2">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill small m-0 d-flex align-items-center">
                    <span class="spinner-grow spinner-grow-sm me-1" role="status" style="width: 0.5rem; height: 0.5rem;"></span> Operational
                </span>
                <span class="badge bg-secondary-subtle text-secondary border px-2 py-1 rounded-pill small font-monospace">v4.8.2-prod</span>
            </div>
        </header>

        <div class="row g-0 flex-grow-1 overflow-hidden">
            <div class="col-lg-7 col-xl-8 enterprise-info-panel d-none d-lg-flex flex-column justify-content-between p-5 text-white position-relative">
                <div class="operational-bg-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                
                <div class="position-relative z-1">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 border border-white border-opacity-15 mb-4">
                        <i class="bi bi-shield-lock-fill text-info"></i>
                        <span class="small fw-medium text-white tracking-wide">Administrative Portal &bull; Restricted Environment</span>
                    </div>
                    <h1 class="display-6 fw-semibold text-white tracking-tight mb-3">Flight Operations Management</h1>
                    <p class="lead text-light opacity-75 max-w-lg fs-6">
                        Secure gateway for airline dispatchers, administrative personnel, financial auditors, and infrastructure supervisors.
                    </p>
                </div>

                <div class="row g-3 position-relative z-1 my-4">
                    <div class="col-md-6 col-xl-4">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 backdrop-blur h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-cpu text-info"></i>
                                <span class="small fw-semibold text-white">System Architecture</span>
                            </div>
                            <p class="small text-light opacity-75 mb-0">High-availability node clusters with automated failover active.</p>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-4">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 backdrop-blur h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-shield-check text-success"></i>
                                <span class="small fw-semibold text-white">Compliance & Security</span>
                            </div>
                            <p class="small text-light opacity-75 mb-0">SOC 2 Type II Certified, ISO 27001, and FAA Digital Standard Compliant.</p>
                        </div>
                    </div>
                    <div class="col-md-12 col-xl-4">
                        <div class="p-3 rounded-3 bg-white bg-opacity-10 border border-white border-opacity-10 backdrop-blur h-100">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <i class="bi bi-activity text-warning"></i>
                                <span class="small fw-semibold text-white">Network Telemetry</span>
                            </div>
                            <p class="small text-light opacity-75 mb-0">TLS 1.3 End-to-End Encryption with Hardware Security Module (HSM) tracking.</p>
                        </div>
                    </div>
                </div>

                <div class="position-relative z-1 d-flex flex-wrap align-items-center justify-content-between pt-3 border-top border-white border-opacity-15 small text-light opacity-75">
                    <div>Environment: <span class="badge bg-danger bg-opacity-75 text-white font-monospace">PRODUCTION</span></div>
                    <div>&copy; 2026 Skyline Aviation Infrastructure</div>
                </div>
            </div>

            <div class="col-lg-5 col-xl-4 d-flex flex-column justify-content-between bg-white p-4 p-sm-5 overflow-y-auto">
                <div class="w-100 mx-auto" style="max-width: 420px;">
                    
                    <div class="mb-4">
                        <div class="d-inline-block p-2 bg-light rounded-3 border mb-3 text-primary">
                            <i class="bi bi-lock-fill fs-5"></i>
                        </div>
                        <h2 class="fw-semibold text-dark fs-3 mb-1 tracking-tight">Welcome Back</h2>
                        <p class="text-muted small">Please input your administrative enterprise credentials to continue.</p>
                    </div>

                    <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium text-dark">Email Address</label>
                            <input type="email" name="email" id="email" class="form-control form-control-enterprise" placeholder="admin@skyline-operations.com" required autofocus>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="password" class="form-label small fw-medium text-dark">Password</label>
                                <a href="#" class="small text-decoration-none text-primary fw-medium">Forgot password?</a>
                            </div>
                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control form-control-enterprise border-end-0" placeholder="Enter secure password" required>
                                <button type="button" id="togglePassword" class="btn btn-outline-secondary border-start-0 text-muted bg-transparent" tabindex="-1">
                                    <i class="bi bi-eye" id="toggleIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4 form-check">
                            <input type="checkbox" class="form-check-input rounded-1" id="rememberDevice">
                            <label class="form-check-label small text-muted" for="rememberDevice">Remember this device for 30 days</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="loginBtn" class="btn btn-enterprise-primary fw-medium py-2 shadow-sm d-flex align-items-center justify-content-center">
                                <span id="btnText">Sign In to Control Center</span>
                                <span id="btnSpinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                            </button>
                        </div>

                        <div class="mt-3 text-center">
                            <span class="text-muted small"><i class="bi bi-shield-check text-success me-1"></i> Multi-Factor Authentication (MFA) required post-login</span>
                        </div>
                    </form>
                </div>

                <footer class="pt-4 mt-5 border-top text-center text-muted small">
                    <div class="d-flex justify-content-center gap-3 mb-2 flex-wrap">
                        <a href="#" class="text-decoration-none text-muted">Privacy Policy</a>
                        <span>&bull;</span>
                        <a href="#" class="text-decoration-none text-muted">Terms of Use</a>
                        <span>&bull;</span>
                        <a href="#" class="text-decoration-none text-muted">Security Notice</a>
                    </div>
                    <p class="mb-0 text-secondary" style="font-size: 11px;">Skyline Operations Control &bull; TLS Encrypted Session</p>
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
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>