@extends('layout.client')

@section('title', 'Skyline Airways | Baggage Allowances & Policies')

@section('content')
<!-- Hero Premium Banner -->
<div class="bg-dark text-white py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #111111 0%, #222222 100%);">
    <div class="container my-4 position-relative z-1">
        <div class="row">
            <div class="col-lg-7">
                <span class="badge bg-white bg-opacity-10 text-white mb-3 px-3 py-1.5 rounded-pill small text-uppercase tracking-wider">Travel Logistics Guardrails</span>
                <h1 class="fw-black text-white tracking-tight display-5 mb-3">Baggage Allowances & Frameworks</h1>
                <p class="text-white-50 leading-relaxed mb-0">Transparent mass weight guidelines structured cleanly by cabin tier configuration. Ensure your luggage dimensions sit comfortably within your allowance bounds before departure.</p>
            </div>
        </div>
    </div>
</div>

<main class="container  py-4">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 p-4 p-md-5 rounded-4 shadow-sm bg-white d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fw-bold text-dark tracking-tight mb-4">Cabin Tier Matrix</h4>
                    <div class="table-responsive">
                        <table class="table table-borderless align-middle mb-0">
                            <thead>
                                <tr class="table-light text-uppercase font-monospace text-muted border-bottom" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                    <th class="ps-3 py-3">Cabin Tier Identifier</th>
                                    <th class="py-3">Included Checked Limit</th>
                                    <th class="py-3">Carry-On Allocation</th>
                                    <th class="text-end pe-3 py-3">Excess Weight Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom border-light">
                                    <td class="ps-3 py-3 fw-bold text-dark">First Class Sanctuary</td>
                                    <td class="text-secondary font-monospace">2 pcs up to 32kg (70lbs) each</td>
                                    <td class="text-secondary">2 pcs up to 15kg total</td>
                                    <td class="text-end pe-3 text-dark fw-bold font-monospace">Complimentary Waiver</td>
                                </tr>
                                <tr class="border-bottom border-light">
                                    <td class="ps-3 py-3 fw-bold text-dark">Business Class Suite</td>
                                    <td class="text-secondary font-monospace">2 pcs up to 32kg (70lbs) each</td>
                                    <td class="text-secondary">1 pc up to 10kg</td>
                                    <td class="text-end pe-3 text-muted font-monospace">$15 per additional kg</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-3 fw-bold text-dark">Premium Economy Space</td>
                                    <td class="text-secondary font-monospace">1 pc up to 23kg (50lbs)</td>
                                    <td class="text-secondary">1 pc up to 7kg</td>
                                    <td class="text-end pe-3 text-muted font-monospace">$25 per additional kg</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-light p-3 rounded-3 mt-5 border-start border-dark border-3">
                    <p class="text-muted small mb-0"><i class="fa-solid fa-triangle-exclamation me-1.5 text-dark"></i> <strong>Dynamic Rule Framework Note:</strong> Excess baggage rules are enforced strictly by our automated cargo scanning platforms at the point of terminal check-in vectors.</p>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden h-75 d-flex flex-column justify-content-between">
                <div class="position-relative overflow-hidden flex-grow-1" style="min-height: 250px;">
                    <img src="https://images.unsplash.com/photo-1565026057447-bc90a3dceb87?q=80&w=600&auto=format&fit=crop" class="w-100 h-100 object-fit-cover" alt="Luxury luggage suite in modern premium airport lounge setup">
                </div>
                <div class="p-4 p-md-5">
                    <span class="font-monospace text-uppercase small text-muted tracking-widest fw-bold">Dimension Controls</span>
                    <h4 class="fw-bold text-dark mt-1 mb-2">Checked Baggage Sizing</h4>
                    <p class="text-muted small leading-relaxed mb-0">The maximum total dimensions (Length + Width + Height) of any single checked item must not exceed **158 cm (62 inches)** inclusive of handle systems and tracking caster wheels.</p>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection