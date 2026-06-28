@extends('layout.admin')
@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom border-secondary-subtle gap-3">
        <div>
            <h1 class="h5 fw-bold text-dark mb-0 d-flex align-items-center gap-2 tracking-tight">
                <i class="bi bi-grid-3x3-gap-fill text-secondary"></i>
                LOPA Fleet Allocation Matrix
            </h1>
            <p class="text-secondary mb-0 small" style="font-size: 0.825rem;">Authorized master directory for airframe structural configurations, passenger accommodation layouts, and seating charts.</p>
        </div>
        <div class="bg-white px-3 py-1.5 rounded-2 border border-light-subtle shadow-xs font-monospace text-xs text-muted">
            <span class="spinner-grow spinner-grow-sm text-success me-1.5" style="width: 8px; height: 8px;" role="status"></span>
            NETWORK NODE: ACTIVE_OPERATIONS
        </div>
    </div>

    <div class="row g-3">
        @foreach($fleet as $plane)
            @php
                $hasConfig = $plane->seats_count > 0;
                $compliancePct = $hasConfig ? min(($plane->seats_count / $plane->total_capacity) * 100, 100) : 0;
            @endphp
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card h-100 border-secondary-subtle shadow-xs bg-white rounded-1 overflow-hidden transition-all hover-card-lift">
                    
                    <div class="bg-dark text-light px-3 py-2 d-flex justify-content-between align-items-center border-bottom border-secondary">
                        <span class="font-monospace fw-bold bg-secondary bg-opacity-25 text-white px-2 py-0.5 rounded border border-light border-opacity-10 text-xs" style="letter-spacing: 0.05em;">
                            {{ strtoupper($plane->tail_number) }}
                        </span>
                        <span class="badge {{ $hasConfig ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} font-monospace px-2 py-0.5 rounded text-xs fw-bold" style="font-size: 0.65rem;">
                            {{ $hasConfig ? '[SYS_ACTIVE]' : '[LOPA_UNMAPPED]' }}
                        </span>
                    </div>
                    
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <div class="mb-3">
                                <span class="text-muted text-uppercase tracking-widest d-block font-monospace" style="font-size: 0.6rem; font-weight: 700;">Airframe Profile Classification</span>
                                <h5 class="h6 text-dark fw-bold mb-0 font-monospace text-uppercase" style="letter-spacing: 0.02em;">{{ $plane->model }}</h5>
                            </div>

                            <div class="p-3 bg-light rounded border border-secondary border-opacity-10 mb-2 font-monospace text-xs">
                                <div class="d-flex justify-content-between align-items-center mb-1 text-secondary">
                                    <span>STRUCTURAL LIMIT:</span>
                                    <span class="text-dark fw-bold">{{ number_format($plane->total_capacity) }} PAX</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2 text-secondary">
                                    <span>SYSTEMIC ALLOCATION:</span>
                                    <span class="{{ $hasConfig ? 'text-dark fw-bold' : 'text-danger fw-bold' }}">{{ number_format($plane->seats_count) }} NODES</span>
                                </div>

                                <div class="progress rounded-0 bg-secondary-subtle" style="height: 4px;">
                                    <div class="progress-bar {{ $compliancePct > 100 ? 'bg-danger' : 'bg-dark' }}" role="progressbar" style="width: {{ $compliancePct }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 mt-2 border-top border-light-subtle">
                            <a href="{{ route('admin.seats.configure', $plane->id) }}" class="btn {{ $hasConfig ? 'btn-outline-dark' : 'btn-dark' }} btn-sm w-100 font-monospace text-uppercase fw-bold text-xs py-2 tracking-wide shadow-xs rounded-1">
                                <i class="bi bi-terminal-fill me-1.5"></i>
                                {{ $hasConfig ? 'Execute LOPA Modification [F4]' : 'Initialize Core Structure [F4]' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<style>
.shadow-xs { box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
.text-xs { font-size: 0.725rem !important; }
.transition-all { transition: all 0.12s cubic-bezier(0.4, 0, 0.2, 1); }

::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: #f1f1f1; }
::-webkit-scrollbar-thumb { background: #ccc; border-radius: 2px; }
::-webkit-scrollbar-thumb:hover { background: #999; }
</style>
@endsection