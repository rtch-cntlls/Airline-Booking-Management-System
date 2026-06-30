@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <a href="{{ route('admin.booking.index') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center gap-1 small fw-medium hover-text-dark font-monospace mb-2">
        <i class="bi bi-arrow-left-short fs-5"></i> RETURN TO LOG
    </a>
    <div class="position-relative overflow-hidden rounded-4 p-4 border border-slate-200 station-hero-banner mb-4">
        <div class="row align-items-center g-3 position-relative z-1">
            <div class="col-12 col-md-8 text-white">
                <div class="d-flex align-items-center gap-3 mb-2">
                    <span class="badge bg-primary bg-opacity-25 text-primary border border-primary border-opacity-25 text-uppercase font-monospace tracking-widest px-2 py-1">
                        PNR_ID: {{ strtoupper($booking->booking_reference) }}
                    </span>
                    <span class="text-white opacity-75 small font-monospace">
                        <i class="bi bi-clock"></i> CREATED: {{ $booking->created_at->format('Y-m-d H:i') }}
                    </span>
                </div>
                <h1 class="h3 fw-bold text-white mb-1 tracking-tight">Booking Audit Terminal</h1>
                <p class="text-slate-400 mb-0 small font-sans opacity-90">Authorized fiscal control interface for passenger reconciliation and transaction lifecycle management.</p>
            </div>
            <div class="col-12 col-md-4 text-md-end">
                <div class="d-inline-block text-end">
                    <div class="text-slate-400 small text-uppercase fw-bold mb-1">Operational State</div>
                    <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : 'warning' }}-subtle text-{{ $booking->status === 'confirmed' ? 'success' : 'danger' }} border border-{{ $booking->status === 'confirmed' ? 'success' : 'warning' }}-subtle px-3 py-2 text-uppercase fw-bold shadow-sm">
                        {{ strtoupper($booking->status) }}_PHASE
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white p-3">
                <div class="text-muted fw-medium text-uppercase small" style="font-size: 0.65rem;">Net Tariff Value</div>
                <h4 class="fw-bold text-dark mb-0 font-monospace">₱{{ number_format($booking->total_price, 2) }}</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white p-3">
                <div class="text-muted fw-medium text-uppercase small" style="font-size: 0.65rem;">Manifest Count</div>
                <h4 class="fw-bold text-dark mb-0 font-monospace">{{ $booking->tickets->count() }} PAX</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white p-3">
                <div class="text-muted fw-medium text-uppercase small" style="font-size: 0.65rem;">Yield Per Pax</div>
                <h4 class="fw-bold text-dark mb-0 font-monospace">₱{{ number_format($booking->total_price / ($booking->tickets->count() ?: 1), 2) }}</h4>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-gray-200 rounded-3 shadow-sm h-100 bg-white p-3">
                <div class="text-muted fw-medium text-uppercase small" style="font-size: 0.65rem;">Override Count</div>
                <h4 class="fw-bold text-{{ $booking->overrides->count() > 0 ? 'danger' : 'success' }} mb-0 font-monospace">
                    {{ $booking->overrides->count() }} LOGS
                </h4>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
                    <h2 class="h6 fw-bold text-dark mb-0">Passenger Manifest Details</h2>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 custom-dashboard-table">
                        <thead class="bg-light">
                            <tr class="bg-dark">
                                <th class="text-uppercase tracking-wider small">Passenger</th>
                                <th class="text-center text-uppercase tracking-wider small">Seat</th>
                                <th class="text-center text-uppercase tracking-wider small">Flight ID</th>
                                <th class="text-end text-uppercase tracking-wider small">Tariff (PHP)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($booking->tickets as $ticket)
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark">{{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}</div>
                                    <small class="text-muted font-monospace">DOC: {{ $ticket->passenger_passport_number ?? 'NONE' }}</small>
                                </td>
                                <td class="text-center"><span class="badge bg-dark rounded-1 font-monospace">{{ $ticket->seat->seat_number ?? 'TBD' }}</span></td>
                                <td class="text-center font-monospace small">FL-{{ sprintf('%04d', $ticket->flight_id) }}</td>
                                <td class="text-end fw-bold text-dark font-monospace small">₱{{ number_format($ticket->final_price, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-gray-200 rounded-3 shadow-sm bg-white">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-dark mb-0">Financial Override Ledger</h2>
                    <span class="badge bg-light text-secondary border">HISTORICAL_SYNC</span>
                </div>
                <div class="card-body p-0">
                    @forelse($booking->overrides as $override)
                        <div class="p-3 border-bottom d-flex align-items-start gap-3">
                            <div class="bg-danger-subtle text-danger rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-bold small text-dark">{{ str_replace('_', ' ', strtoupper($override->action_type)) }}</span>
                                    <span class="small text-muted font-monospace">{{ $override->created_at->format('Y-m-d H:i') }}</span>
                                </div>
                                <p class="mb-1 text-muted small">{{ $override->reason }}</p>
                                <div class="small fw-bold text-primary">Officer: {{ $override->admin->name ?? 'SYSTEM_AUTO' }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">No manual overrides or fiscal adjustments applied to this transaction.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-gray-200 rounded-3 shadow-sm bg-white sticky-top" style="top: 2rem;">
                <div class="card-header bg-dark text-white py-3">
                    <h6 class="h7 fw-bold mb-0 text-uppercase">
                        <i class="bi bi-gear-wide-connected me-2"></i> Override Protocol
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if(in_array($booking->status, ['cancelled', 'refunded']))
                        <div class="alert alert-danger p-3 small border-0">
                            <strong>[LOCKED]</strong> Transaction lifecycle completed. No modifications permitted.
                        </div>
                    @else
                        <form action="{{ route('admin.booking.override', $booking->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.65rem;">Target Directive</label>
                                <select name="action_type" class="form-select form-select-sm border-gray-300">
                                    <option value="modify_price">Adjust Tariff</option>
                                    <option value="cancel">Administrative Void</option>
                                    <option value="refund">Process Refund</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.65rem;">Adjustment Amount (PHP)</label>
                                <input type="number" step="0.01" name="amount" class="form-control form-control-sm border-gray-300" value="{{ $booking->total_price }}">
                            </div>
                            <div class="mb-3">
                                <label class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.65rem;">Engineering Justification</label>
                                <textarea name="reason" class="form-control form-control-sm border-gray-300" rows="3" placeholder="Explain the rationale for this ledger override..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold shadow-sm py-2">EXECUTE SYSTEM OVERRIDE</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection