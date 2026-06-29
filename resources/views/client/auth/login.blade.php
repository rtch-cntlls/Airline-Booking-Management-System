@extends('layout.client')

@section('title', 'Skyline Airways | Privilege Sign In')

@section('content')
<main class="container my-5 py-4">
    <div class="row align-items-center g-5">

        <div class="col-lg-7 d-none d-lg-block reveal-node stagger-1">
            <div class="scattered-gallery-container">
                <img src="https://www.strogilisantorini.com/blog/user/pages/01.home/01.oia-santorini-greece/beautiful-oia-santorini-greece-by-strogili-studios-apartments.jpg" 
                     class="scattered-photo photo-1" alt="Santorini Caldera Perspective">
                
                <img src="https://framerusercontent.com/images/CsJCqUMr8rtKqAZMwXOOM04j0XU.webp?width=1600&height=1067" 
                     class="scattered-photo photo-2" alt="El Nido Paradise Lagoon">
                
                <img src="https://cdn.moanavoyages.com/img/hotels/4732.jpg" 
                     class="scattered-photo photo-3" alt="Bora Bora Luxury Bungalows">
                
                <img src="https://ak-d.tripcdn.com/images/1mi2e12000l7zl3od6A05.jpg?proc=resize%2Fm_z%2Cw_375%2Ch_0%3Bformat%2Ff_webp%2C9C2E" 
                     class="scattered-photo photo-4" alt="Positano Coastal Horizon">
           
                <img src="https://deih43ym53wif.cloudfront.net/banaue-rice-terraces-philippines-shutterstock_627323633_4d13478f9e.jpeg" 
                     class="scattered-photo photo-5" alt="Banaue Emerald Terraces">
            </div>
        </div>

        <div class="col-md-8 col-lg-5 mx-auto reveal-node stagger-2">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white">
                <div class="text-center mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill small text-uppercase tracking-wider">Welcome Back</span>
                    <h3 class="fw-bold text-dark tracking-tight">Sign In to Skyline</h3>
                    <p class="text-muted small">Manage your dynamic itineraries and access privileges</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="name@domain.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <label class="form-label text-secondary small fw-bold text-uppercase tracking-wider mb-1">Password</label>
                            <a href="#" class="text-primary text-decoration-none small" style="font-size: 0.75rem;">Forgot Password?</a>
                        </div>
                        <input type="password" name="password" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="••••••••" required>
                    </div>

                    <div class="form-check mb-4 align-items-center">
                        <input class="form-check-input border-secondary border-opacity-30" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label text-muted small user-select-none" for="rememberMe">
                            Keep me logged in on this device
                        </label>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 rounded-pill py-2.5 fw-medium shadow-sm mb-3">
                        Sign In <i class="fa-solid fa-arrow-right-to-bracket ms-2 small"></i>
                    </button>

                    <div class="text-center mt-3">
                        <span class="text-muted small">New to Skyline? </span>
                        <a href="{{ route('register') }}" class="text-dark fw-medium text-decoration-none small">Join Privilege Club</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>
@endsection