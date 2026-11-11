<section class="about-section-wrapper py-5 my-4">
    <div class="container py-4">
        <div class="text-center d-flex flex-column align-items-center mb-5">
            <span class="about-section-eyebrow mb-2">Our Commitment To Travel</span>
            <h2 class="about-section-heading fw-bold text-dark mb-3">
                Connecting Islands & International Horizons.
            </h2>
            <p class="about-section-lead fw-normal mb-0">
                Skyline Airways is dedicated to elevating commercial air travel through flight schedule reliability, strict fleet maintenance standards, and authentic hospitality across all our routes.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <article class="about-section-card h-100 d-flex flex-column justify-content-between p-3 overflow-hidden">
                    <div>
                        <div class="about-section-img-container position-relative mb-3 rounded-4 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=800&q=80" class="w-100 h-100 object-fit-cover about-section-img" alt="Modern Airline Fleet Operations">
                        </div>

                        <div class="px-2">
                            <h3 class="h5 fw-bold text-dark mb-2">On-Time Performance & Fleet Precision</h3>
                            <p class="text-secondary small mb-3" style="line-height: 1.6;">
                                We utilize flight tracking systems and optimized air routing to maximize schedule integrity, reducing airport delays and keeping your journey running smoothly.
                            </p>
                        </div>
                    </div>

                    <div class="px-2 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                        <span class="text-muted fs-xs"><i class="bi bi-clock me-1"></i> 3 min read</span>
                        <button type="button" class="btn btn-link p-0 about-section-link text-decoration-none fw-semibold fs-sm d-inline-flex align-items-center gap-1 border-0 bg-transparent" data-bs-toggle="modal" data-bs-target="#aboutModalFlightStandards">
                            Our Standards <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </article>
            </div>

            <div class="col-lg-6">
                <article class="about-section-card h-100 d-flex flex-column justify-content-between p-3 overflow-hidden">
                    <div>
                        <div class="about-section-img-container position-relative mb-3 rounded-4 overflow-hidden" style="height: 240px;">
                            <img src="https://images.unsplash.com/photo-1570710891163-6d3b5c47248b?auto=format&fit=crop&w=800&q=80" class="w-100 h-100 object-fit-cover about-section-img" alt="Passenger Hospitality Service">
                        </div>

                        <div class="px-2">
                            <h3 class="h5 fw-bold text-dark mb-2">Warm Hospitality & Seamless Travel</h3>
                            <p class="text-secondary small mb-3" style="line-height: 1.6;">
                                From streamlined online check-in and luggage handling to attentive cabin care, every touchpoint is designed to deliver a comfortable and stress-free passenger experience.
                            </p>
                        </div>
                    </div>

                    <div class="px-2 pt-3 border-top border-light d-flex align-items-center justify-content-between">
                        <span class="text-muted fs-xs"><i class="bi bi-clock me-1"></i> 3 min read</span>
                        <button type="button" class="btn btn-link p-0 about-section-link text-decoration-none fw-semibold fs-sm d-inline-flex align-items-center gap-1 border-0 bg-transparent" data-bs-toggle="modal" data-bs-target="#aboutModalHospitality">
                            In-Flight Services <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <div class="modal fade" id="aboutModalFlightStandards" tabindex="-1" aria-labelledby="aboutModalFlightStandardsLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <span class="badge  text-dark px-3 py-1 rounded-pill fs-xs fw-bold mb-2">Flight Standards</span>
                        <h3 class="modal-title fw-bold text-dark" id="aboutModalFlightStandardsLabel">On-Time Performance & Fleet Precision</h3>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-4 rounded-4 overflow-hidden" style="height: 240px;">
                        <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=800&q=80" class="w-100 h-100 object-fit-cover" alt="Modern Airline Fleet Operations">
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-speedometer2 text-dark me-2"></i>Schedule Reliability & Dispatch Efficiency</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            At Skyline Airways, punctuality is foundational to our operations. We monitor weather patterns, airport congestion metrics, and runway congestion using automated dispatch integration to maintain peak schedule reliability.
                        </p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-cpu text-dark me-2"></i>Optimized Flight Path Orchestration</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            Every active route calculates fuel burn efficiency and real-time wind trajectories. This proactive routing reduces unnecessary flight holds and ensures predictable arrival times for both passenger connections and cargo transfers.
                        </p>
                    </div>

                    <div>
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-check-circle text-dark me-2"></i>Turnaround Operational Standards</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            Ground crews follow standardized fleet turnaround checklists between regional domestic and international sectors, ensuring rapid aircraft servicing, safety verification, and timely gate departure clearance.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn small fw-semibold" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('client.flight_status') }}" class="btn btn-dark rounded-pill px-4 py-2 small fw-semibold">Check Flight Radar</a>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="aboutModalHospitality" tabindex="-1" aria-labelledby="aboutModalHospitalityLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 rounded-4 shadow-lg">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <span class="badge  text-dark px-3 py-1 rounded-pill fs-xs fw-bold mb-2">Passenger Service</span>
                        <h3 class="modal-title fw-bold text-dark" id="aboutModalHospitalityLabel">Warm Hospitality & Seamless Travel</h3>
                    </div>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body px-4 py-4">
                    <div class="mb-4 rounded-4 overflow-hidden" style="height: 240px;">
                        <img src="https://images.unsplash.com/photo-1570710891163-6d3b5c47248b?auto=format&fit=crop&w=800&q=80" class="w-100 h-100 object-fit-cover" alt="Passenger Hospitality Service">
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-qr-code-scan text-dark me-2"></i>Effortless Digital Passenger Touchpoints</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            From instant online flight booking and 24-hour web check-in to digital boarding passes and real-time SMS baggage updates, our platform minimizes airport queue time so you can travel effortlessly.
                        </p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-cup-hot text-dark me-2"></i>Curated In-Flight Dining & Comfort</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            Enjoy regional specialty meals, fresh beverages, and ergonomic seat design across our cabin classes. Passengers can pre-select dietary meals during booking for a personalized inflight dining experience.
                        </p>
                    </div>

                    <div>
                        <h5 class="fw-bold text-dark fs-6 mb-2"><i class="bi bi-heart text-dark me-2"></i>Attentive In-Cabin Care</h5>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            Our cabin crew is trained to international hospitality and safety standards, providing attentive assistance, special care support, and warm, authentic service from takeoff to landing.
                        </p>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <button type="button" class="btn small fw-semibold" data-bs-dismiss="modal">Close</button>
                    <a href="{{ route('client.home') }}" class="btn btn-dark rounded-pill px-4 py-2 small fw-semibold">Book a Flight</a>
                </div>
            </div>
        </div>
    </div>
</section>