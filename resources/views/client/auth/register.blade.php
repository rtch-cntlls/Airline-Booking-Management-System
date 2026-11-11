@extends('layout.client')

@section('title', 'Skyline Airways | Join Privilege Club')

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
                <img src="https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&q=80&w=600" 
                     class="scattered-photo photo-1 rounded-4 shadow-sm" alt="Kyoto Traditional Pagoda">
                
                <img src="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&q=80&w=500" 
                     class="scattered-photo photo-2 rounded-4 shadow-sm" alt="Batanes Rolling Hills">
                
                <img src="https://images.unsplash.com/photo-1490730141103-6cac27aaab94?auto=format&fit=crop&q=80&w=500" 
                     class="scattered-photo photo-3 rounded-4 shadow-sm" alt="Mount Fuji Peak Window">
                
                <img src="https://images.unsplash.com/photo-1542856391-010fb87dcfed?auto=format&fit=crop&q=80&w=400" 
                     class="scattered-photo photo-4 rounded-4 shadow-sm" alt="Bohol Chocolate Hills Horizon">
        
                <img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&q=80&w=500" 
                     class="scattered-photo photo-5 rounded-4 shadow-sm" alt="Eiffel Tower Vista">
            </div>
        </div>

        <div class="col-md-9 col-lg-5 mx-auto bg-white rounded-4 shadow-sm">
            <div class="border-0 p-4 p-md-5">
                <div class="mb-4">
                    <h3 class="fw-bold text-dark tracking-tight mb-1">Create an Account</h3>
                    <p class="text-secondary small mb-0">Unlock dynamic booking parameters and priority support networks.</p>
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

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-secondary fs-xs fw-bold text-uppercase tracking-wider">Full Legal Name</label>
                        <input type="text" name="name" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="John Doe" value="{{ old('name') }}" required>
                        <div class="form-text text-muted" style="font-size: 0.7rem;">Must match your official passport documentation identity parameters.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fs-xs fw-bold text-uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="passport@skyline.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label class="form-label text-secondary fs-xs fw-bold text-uppercase tracking-wider">Password</label>
                            <input type="password" name="password" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="Minimum 8 characters" required>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label text-secondary fs-xs fw-bold text-uppercase tracking-wider">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control bg-light border-0 px-3 py-2 rounded-3 text-dark" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-medium shadow-sm mb-3">
                        Complete Registration <i class="fa-solid fa-user-plus ms-2 small"></i>
                    </button>

                    <div class="text-center mt-3 pt-3 border-top">
                        <span class="text-secondary small">Already registered? </span>
                        <a href="{{ route('login') }}" class="text-dark fw-bold text-decoration-none small">Sign In here</a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</main>
@endsection