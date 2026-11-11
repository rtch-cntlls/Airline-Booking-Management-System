@extends('layout.client')

@section('title', 'Skyline Airways | Privilege Club Sign In')

@section('content')
<main class="container my-5 py-lg-4">
    <div class="row align-items-center justify-content-center g-5">
        <div class="col-lg-6 d-none d-lg-block">
           <div class="mb-4 ps-2">
                <h2 class="display-6 fw-bold text-dark tracking-tight mb-2">Explore Destinations Near & Far</h2>
                <p class="text-secondary small mb-0" style="max-width: 520px;">
                    Unlock priority boarding, exclusive seat upgrades, and premium airport lounge access across our domestic and international flight networks.
                </p>
            </div>

            <div class="scattered-gallery-container mt-4">
                <img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1000&q=80" 
                     class="scattered-photo photo-1 rounded-4 shadow-sm" alt="El Nido Palawan Limestone Cliffs">
                
                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1000&q=80" 
                     class="scattered-photo photo-2 rounded-4 shadow-sm" alt="Boracay Crystal Waters">
                
                <img src="https://images.unsplash.com/photo-1589182373726-e4f658ab50f0?auto=format&fit=crop&w=1000&q=80" 
                     class="scattered-photo photo-3 rounded-4 shadow-sm" alt="Banaue Emerald Terraces">
                
                <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=1000&q=80" 
                     class="scattered-photo photo-4 rounded-4 shadow-sm" alt="Siargao Island Horizon">
                
                <img src="https://deih43ym53wif.cloudfront.net/banaue-rice-terraces-philippines-shutterstock_627323633_4d13478f9e.jpeg" 
                     class="scattered-photo photo-5" alt="Banaue Emerald Terraces">
            </div>
        </div>

      

          <div class="col-md-9 col-lg-5 mx-auto bg-white rounded-4 shadow-sm">
            <div class="border-0 p-4 p-md-5">
                <div class="mb-5">
                    <h3 class="fw-bold text-dark mb-1">Sign In to Skyline</h3>
                    <p class="text-secondary small mb-0">Manage your flight bookings, miles, and member perks.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small mb-4 py-2 px-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li class="fs-xs">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-uppercase fs-xs fw-bold text-secondary">Email Address</label>
                        <input type="email" name="email" class="form-control bg-light border-0 px-3 py-2 text-dark" placeholder="name@domain.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-uppercase fs-xs fw-bold text-secondary mb-0">Password</label>
                            <a href="#" class="text-primary text-decoration-none fs-xs fw-semibold">Forgot Password?</a>
                        </div>
                        <input type="password" name="password" class="form-control bg-light border-0 px-3 py-2 text-dark" placeholder="••••••••" required>
                    </div>

                    <div class="form-check mb-4 align-items-center">
                        <input class="form-check-input border-secondary border-opacity-30" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label text-secondary fs-xs user-select-none" for="rememberMe">
                            Keep me logged in on this device
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold shadow-sm mb-3">
                        Sign In <i class="bi bi-arrow-right ms-1"></i>
                    </button>

                    <div class="text-center mt-3 pt-3 border-top">
                        <span class="text-secondary fs-xs">New to Skyline? </span>
                        <a href="{{ route('register') }}" class="text-dark fw-bold text-decoration-none fs-xs">Create Account</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>
@endsection