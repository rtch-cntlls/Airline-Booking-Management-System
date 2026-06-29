@extends('layout.client')

@section('title', 'Skyline Airways | Premium Global Routes')

@section('content')
<section class="premium-hero-box d-flex align-items-center pt-5 pb-5 text-white">
    <div class="premium-hero-backdrop" id="parallax-bg"></div>
    <div class="container hero-text-contain text-center text-lg-start">
        <div class="row pb-5 mb-5 justify-content-center justify-content-lg-start">
            <div class="col-lg-8 col-xl-7 reveal-node">
                <span class="badge bg-light bg-opacity-10 text-info mb-3 px-3 py-2 rounded-pill fw-semibold text-uppercase tracking-wider small" style="letter-spacing: 1.5px;">Aviation Refined</span>
                <h1 class="display-2 fw-bold mb-3 tracking-tight text-white" style="font-weight: 800;">Experience travel without friction.</h1>
                <p class="lead text-white-50 fs-5 mb-0">Uncompromising flight performance structures built seamlessly around your itinerary.</p>
            </div>
        </div>
    </div>
</section>

@include('client.pages.landing.includes.search')
@include('client.pages.landing.includes.flight')
@include('client.pages.landing.includes.trends')


@endsection

@section('scripts')
<script>
    @if(session('tracked_flight'))
        document.addEventListener("DOMContentLoaded", function() {
            var trackerTab = document.querySelector('#tracker-tab');
            if (trackerTab) {
                bootstrap.Tab.getInstance(trackerTab)?.show() || new bootstrap.Tab(trackerTab).show();
            }
        });
    @endif

    document.addEventListener("scroll", function() {
        const parallaxBg = document.getElementById("parallax-bg");
        if (parallaxBg) {
            let offset = window.pageYOffset;
            parallaxBg.style.transform = `translateY(${offset * 0.4}px)`;
        }
    }, { passive: true });
</script>
@endsection