@extends('layout.client')

@section('title', 'Skyline Airways | Baggage Allowances & Policies')

@section('content')
<section class="banner bg-black border-bottom py-5">
    <div class="container my-lg-3">
        <div class="row align-items-end g-4">
            <div class="col-lg-8">
                <h1 class="display-5 fw-bold text-white tracking-tight mb-3">Baggage Allowances & Frameworks</h1>
                <p class="text-white-50 mb-0 max-w-prose">
                    Transparent mass weight guidelines structured cleanly by cabin tier configuration. Ensure your luggage dimensions sit comfortably within your allowance bounds before departure.
                </p>
            </div>
        </div>
    </div>
</section>

<main class="container my-5 py-2">
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="border rounded-4 p-4 p-md-5 bg-white d-flex flex-column justify-content-between h-100">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                        <h2 class="h4 fw-bold text-dark mb-0">Cabin Tier Allowance Matrix</h2>
                        <span class="fs-xs text-muted">Verified Scale Standards</span>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr class="bg-light text-uppercase text-muted border-bottom" style="font-size: 0.75rem;">
                                    <th class="ps-3 py-3">Cabin Tier Identifier</th>
                                    <th class="py-3">Included Checked Limit</th>
                                    <th class="py-3">Carry-On Allocation</th>
                                    <th class="text-end pe-3 py-3">Excess Weight Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-bottom">
                                    <td class="ps-3 py-3 fw-bold text-dark fs-sm">First Class Sanctuary</td>
                                    <td class="text-secondary fs-xs">2 pcs up to 32kg (70lbs) each</td>
                                    <td class="text-secondary fs-xs">2 pcs up to 15kg total</td>
                                    <td class="text-end pe-3 text-dark fw-bold fs-xs">Complimentary Waiver</td>
                                </tr>
                                <tr class="border-bottom">
                                    <td class="ps-3 py-3 fw-bold text-dark fs-sm">Business Class Suite</td>
                                    <td class="text-secondary fs-xs">2 pcs up to 32kg (70lbs) each</td>
                                    <td class="text-secondary fs-xs">1 pc up to 10kg</td>
                                    <td class="text-end pe-3 text-muted fs-xs">₱850 per additional kg</td>
                                </tr>
                                <tr>
                                    <td class="ps-3 py-3 fw-bold text-dark fs-sm">Premium Economy Space</td>
                                    <td class="text-secondary fs-xs">1 pc up to 23kg (50lbs)</td>
                                    <td class="text-secondary fs-xs">1 pc up to 7kg</td>
                                    <td class="text-end pe-3 text-muted fs-xs">₱1,200 per additional kg</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-light p-3 rounded-3 mt-4">
                    <p class="text-secondary small mb-0 d-flex align-items-center gap-3">
                        <i class="bi bi-exclamation-triangle text-dark fs-5"></i>
                        <span><strong>Automated Enforcement:</strong> Excess baggage policies are strictly monitored by digital check-in terminal weight sensors prior to boarding pass issuance.</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="border rounded-4 overflow-hidden bg-white d-flex flex-column justify-content-between h-100">
                <div class="position-relative" style="height: 240px; background-color: #f1f5f9;">
                    <img src="https://images.unsplash.com/photo-1565026057447-bc90a3dceb87?q=80&w=600&auto=format&fit=crop" class="w-100 h-100 object-fit-cover" alt="Luxury luggage suite in modern premium airport lounge setup">
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-dark bg-opacity-75 text-white px-3 py-1.5 rounded-pill fs-xs fw-medium">Sizing Limits</span>
                    </div>
                </div>
                <div class="p-4 p-md-4">
                    <span class="text-uppercase fs-xs fw-bold text-dark tracking-wider d-block mb-1">Dimension Controls</span>
                    <h2 class="h4 fw-bold text-dark mb-2">Checked Baggage Sizing</h2>
                    <p class="text-secondary small mb-0" style="line-height: 1.6;">
                        The maximum total dimensions (Length + Width + Height) of any single checked item must not exceed <strong>158 cm (62 inches)</strong> inclusive of handle systems and tracking caster wheels.
                    </p>
                </div>
                <div class="p-4 pt-0">
                    <div class="d-flex align-items-center gap-2 text-muted fs-xs pt-3 border-top">
                        <i class="bi bi-info-circle text-dark"></i>
                        <span>Oversized items require prior airport handling coordination.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection