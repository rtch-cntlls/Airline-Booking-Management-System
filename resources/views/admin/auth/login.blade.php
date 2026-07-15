<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Airline Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style/auth.css">
    <link rel="stylesheet" href="../style/custom.css">
</head>
<body class="bg-light">

    <div id="splash-screen" class="position-fixed top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="z-index: 10000; transition: opacity 0.6s ease;">
        <img src="../images/logo.png" alt="Logo" width="150" class="mb-4 filter-white">
        <h1 class="fw-bold display-4"><span class="title">Skyline</span> <span class="air">Airline</span> Portal</h1>
        <p class="lead mb-4">Professional flight operation management.</p>
        <button id="startBtn" class="btn btn-dark px-5">Get Started</button>
    </div>

    <div id="login-content">
        <div class="container-fluid p-0">
            <div class="row g-0 min-vh-100-custom">
                <div class="col-md-6 auth-img-col d-none d-md-flex flex-column justify-content-center align-items-center p-5 text-white">
                    <div>
                         <h2 class="fw-bold display-5 tracking-tight mb-2">Skyline Admin Portal</h2>
                         <p class="lead text-white max-w-md">The complete management ecosystem for flight operations.</p>
                    </div>
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-4 p-sm-5">
                    <div class="w-100" style="max-width: 400px;">
                        <div class="card login-card p-4 border-0">
                            <div class="card-body">
                                <h4 class="card-title mb-1 fw-bold">Sign In</h4>
                                <p class="text-muted small mb-4">Please log into your administrative dashboard account.</p>
                                <hr>
                                <form id="loginForm" action="{{ route('admin.login.submit') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="email" class="form-label small fw-medium">Email Address</label>
                                        <input type="email" name="email" id="email" class="form-control" required autofocus>
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label small fw-medium">Password</label>
                                        <input type="password" name="password" id="password" class="form-control" required>
                                    </div>
                                    <div class="d-grid gap-2 mt-4">
                                        <button type="submit" id="loginBtn" class="btn btn-auth fw-medium py-2 shadow-sm">
                                            <span id="btnText">Login to Dashboard</span>
                                            <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status"></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
       document.getElementById('startBtn').addEventListener('click', function() {
            const splash = document.getElementById('splash-screen');
            const loginContent = document.getElementById('login-content');

            splash.classList.add('fade-out');
            splash.style.opacity = '0';
            
            setTimeout(() => {
                splash.style.display = 'none';
                loginContent.classList.add('show');
            }, 600);
        });

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.disabled = true;
            document.getElementById('btnText').classList.add('d-none');
            document.getElementById('btnSpinner').classList.remove('d-none');
        });
    </script>
</body>
</html>