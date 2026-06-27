<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Airline Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../style/auth.css">
</head>
<body class="bg-light">

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100-custom">
            
            <div class="col-md-6 auth-img-col d-flex flex-column justify-content-center align-items-center p-5 text-white">
               <div>
                    <img src="../images/logo.png" alt="SkyBook Logo" width="85" class="mb-3 filter-white">
                    <h2 class="fw-bold display-5 tracking-tight mb-2">SkyBook Administrator</h2>
                    <p class="lead text-white-50 max-w-md">The complete management ecosystem for flight operations, scheduling, and real-time portal monitoring.</p>
               </div>
            </div>

            <div class="col-md-6 d-flex align-items-center justify-content-center bg-white p-4 p-sm-5">
                <div class="w-100" style="max-width: 400px;">

                    <div class="card login-card p-4 border-0">
                        <div class="card-body">
                            <h4 class="card-title mb-1 fw-bold ">Sign In</h4>
                            <p class="text-muted small mb-4">Please log into your administrative dashboard account.</p>
                            <hr>
                            @if ($errors->has('email') && !$errors->has('password'))
                                <div class="alert alert-danger py-2 small" role="alert">
                                    {{ $errors->first('email') }}
                                </div>
                            @endif

                            <form action="{{ route('admin.login.submit') }}" method="POST">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="email" class="form-label small fw-medium">Email Address</label>
                                    <input type="email" name="email" id="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           value="{{ old('email') }}" required autofocus>
                                    @error('email')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label for="password" class="form-label small fw-medium mb-0">Password</label>
                                    </div>
                                    <input type="password" name="password" id="password" 
                                           class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password')
                                        <div class="invalid-feedback small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3 form-check">
                                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                    <label class="form-check-label small text-muted" for="remember">Remember me on this device</label>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" id="loginBtn" class="btn btn-auth fw-medium py-2 shadow-sm">
                                        <span id="btnText">Login to Dashboard</span>
                                        
                                        <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                        <span id="loadingText" class="ms-2 d-none">Logging in...</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="/" class="text-decoration-none small text-muted fw-medium">← Back to Main Website</a>
                    </div>

                </div>
            </div> </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        document.querySelector('form').addEventListener('submit', function (e) {
            const loginBtn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');
            const loadingText = document.getElementById('loadingText');
    
            loginBtn.disabled = true;
  
            btnText.classList.add('d-none');
   
            btnSpinner.classList.remove('d-none');
            loadingText.classList.remove('d-none');
        });
    </script>
</body>
</html>