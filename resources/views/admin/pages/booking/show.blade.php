@extends('layout.admin')

@section('content')
<div class="container-fluid px-0">
    <div class="card border-0 overflow-hidden position-relative shadow-sm rounded-2 mb-3">
        <div class="position-absolute top-0 start-0 w-100 h-100" 
             style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.4)), url('{{ asset('images/bg-image.avif') }}'); background-size: cover; background-position: center; z-index: 0;">
        </div>
        <div class="position-relative p-2 p-md-4 z-1">
            <div class="row align-items-center">
                <div class="col-12 col-md-8">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <span class="badge bg-white bg-opacity-10 border border-white border-opacity-25 text-white text-uppercase tracking-widest px-2 py-1">
                            ID: {{ strtoupper($booking->booking_reference) }}
                        </span>
                        <span class="text-white opacity-75 small">
                            <i class="bi bi-clock"></i> CREATED: {{ $booking->created_at->format('M d, Y H:i a') }}
                        </span>
                    </div>
                    <h5 class=" fw-bold text-white mb-1 tracking-tight">Booking Audit Terminal</h5>
                    <p class="text-white mb-0 small opacity-75">Authorized fiscal control interface for passenger reconciliation and transaction lifecycle management.</p>
                </div>
                
                <div class="col-12 col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-block text-end">
                        <div class="text-white opacity-75 small text-uppercase fw-bold mb-1">Operational State</div>
                        <span class="badge bg-{{ $booking->status === 'confirmed' ? 'success' : 'danger' }}-subtle text-{{ $booking->status === 'confirmed' ? 'success' : 'danger' }} px-3 py-2 text-uppercase fw-bold shadow-sm">
                            {{ strtoupper($booking->status) }}_PHASE
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['title' => 'Net Tariff Value', 'value' => '₱' . number_format($booking->total_price, 2), 'badge' => 'REVENUE', 'bg' => '#dcfce7', 'text' => '#166534'],
                ['title' => 'Manifest Count', 'value' => $booking->tickets->count() . ' PAX', 'badge' => 'CAPACITY', 'bg' => '#dbeafe', 'text' => '#1e40af'],
                ['title' => 'Yield Per Pax', 'value' => '₱' . number_format($booking->total_price / ($booking->tickets->count() ?: 1), 2), 'badge' => 'METRIC', 'bg' => '#fef3c7', 'text' => '#92400e'],
                ['title' => 'Override Count', 'value' => $booking->overrides->count() . ' LOGS', 'badge' => 'AUDIT', 'bg' => $booking->overrides->count() > 0 ? '#fee2e2' : '#f3f4f6', 'text' => $booking->overrides->count() > 0 ? '#991b1b' : '#374151']
            ];
        @endphp
    
        @foreach($stats as $stat)
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card rounded-2 border-0 shadow-sm h-100 bg-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
                            {{ $stat['title'] }}
                        </span>
                        <span class="badge rounded-pill" style="background-color: {{ $stat['bg'] }}; color: {{ $stat['text'] }}; font-size: 0.6rem;">
                            {{ $stat['badge'] }}
                        </span>
                    </div>
    
                    <div class="d-flex align-items-baseline">
                        <h3 class="h3 fw-bolder mb-0" style="color: {{ $stat['text'] }}">{{ $stat['value'] }}</h3>
                    </div>
                    
                    <p class="text-muted mt-2 mb-0" style="font-size: 0.65rem;">System calculated value</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-gray-200 rounded-3 shadow-sm overflow-hidden bg-white mb-4">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3">
                    <h2 class="h6 fw-bold text-dark mb-0">Passenger Manifest Details</h2>
                </div>
            
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 custom-telemetry-table">
                        <thead>
                            <tr class="text-uppercase text-muted" style="font-size: 0.7rem;">
                                <th class="ps-3">Passenger</th>
                                <th class="text-center">Seat</th>
                                <th class="text-center">Flight ID</th>
                                <th class="text-end pe-3">Tariff (PHP)</th>
                                <th class="text-center pe-3">Approval</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($booking->tickets as $ticket)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">
                                            {{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}
                                        </div>
                                        <div class="text-muted" style="font-size: 0.7rem;">
                                            DOC: {{ strtoupper($ticket->passenger_passport_number) ?? 'NONE' }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-dark px-2 py-1 rounded-1" style="font-size: 0.75rem;">
                                            {{ $ticket->seat->seat_number ?? 'TBD' }}
                                        </span>
                                    </td>
                                    <td class="text-center text-muted" style="font-size: 0.75rem;">
                                        FL-{{ sprintf('%04d', $ticket->flight_id) }}
                                    </td>
                                    <td class="text-end pe-3 fw-bold text-dark" style="font-size: 0.85rem;">
                                        ₱{{ number_format($ticket->final_price, 2) }}
                                    </td>
                                    <td class="text-center pe-3">
                                        @if($booking->status === 'pending' && $ticket->status !== 'confirmed')
                                            <form action="{{ route('admin.booking.ticket.approve', $ticket->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-success" style="font-size: 12px;">
                                                    <i class="bi bi-check-lg"></i> Approve this booking
                                                </button>
                                            </form>
                                        @elseif($booking->status === 'confirmed')
                                            <span class="text-success small fw-bold"><i class="bi bi-shield-check"></i> CONFIRMED</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                            <i class="bi bi-people fs-2 mb-2 opacity-50"></i>
                                            <h6 class="fw-bold text-secondary mb-1">No Manifest Data</h6>
                                            <p class="small mb-0">This booking currently has no associated passenger tickets.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-gray-200 rounded-3 shadow-sm bg-white">
                <div class="card-header bg-white border-bottom border-gray-200 py-3 px-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold text-dark mb-0">Financial Override Ledger</h2>
                    <span class="badge bg-light text-secondary border" style="font-size: 0.65rem;">HISTORICAL_SYNC</span>
                </div>
                
                <div class="card-body p-0">
                    @forelse($booking->overrides as $override)
                        <div class="p-3 border-bottom d-flex align-items-start gap-3 {{ $loop->last ? 'border-0' : '' }}">
                            <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" 
                                 style="width: 32px; height: 32px;">
                                <i class="bi bi-shield-exclamation" style="font-size: 0.9rem;"></i>
                            </div>
                            
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold text-dark text-uppercase" style="font-size: 0.75rem;">
                                        {{ str_replace('_', ' ', $override->action_type) }}
                                    </span>
                                    <span class="text-muted" style="font-size: 0.7rem;">
                                        {{ $override->created_at->format('Y-m-d H:i') }}
                                    </span>
                                </div>
                                
                                <p class="mb-2 text-muted" style="font-size: 0.8rem; line-height: 1.4;">{{ $override->reason }}</p>
                                
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10" style="font-size: 0.65rem;">
                                        OFFICER: {{ strtoupper($override->admin->name ?? 'SYSTEM_AUTO') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-shield-check fs-2 opacity-50 mb-2 d-block"></i>
                            <p class="small mb-0">No fiscal adjustments or manual overrides applied.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-gray-200 rounded-3 shadow-sm bg-white sticky-top" style="top: 2rem;">
                <div class="card-header bg-dark text-white py-3 px-3 border-0">
                    <h6 class="fw-bold mb-0 text-uppercase" style="font-size: 0.8rem; letter-spacing: 0.05em;">
                        <i class="bi bi-gear-wide-connected me-2"></i> Override Protocol
                    </h6>
                </div>
                <div class="card-body p-4">
                    @if(in_array($booking->status, ['cancelled', 'refunded']))
                        <div class="d-flex align-items-center p-3 bg-danger-subtle text-danger rounded-2 border border-danger-subtle">
                            <i class="bi bi-lock-fill me-2 fs-5"></i>
                            <div class="small fw-bold">[LOCKED] Lifecycle complete. No modifications permitted.</div>
                        </div>
                    @else
                        <form action="{{ route('admin.booking.override', $booking->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="text-uppercase fw-bold text-muted mb-1 d-block" style="font-size: 0.65rem;">Target Directive</label>
                                <select name="action_type" class="form-select border-gray-200 shadow-none py-2" style="font-size: 0.85rem;">
                                    <option value="modify_price">Adjust Tariff</option>
                                    <option value="cancel">Administrative Void</option>
                                    <option value="refund">Process Refund</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="text-uppercase fw-bold text-muted mb-1 d-block" style="font-size: 0.65rem;">Adjustment Amount (PHP)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-gray-200 text-muted" style="font-size: 0.8rem;">₱</span>
                                    <input type="number" step="0.01" name="amount" class="form-control border-gray-200 shadow-none" value="{{ $booking->total_price }}" style="font-size: 0.85rem;">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="text-uppercase fw-bold text-muted mb-1 d-block" style="font-size: 0.65rem;">Engineering Justification</label>
                                <textarea name="reason" class="form-control border-gray-200 shadow-none" rows="3" placeholder="Explain the rationale..." style="font-size: 0.85rem;" required></textarea>
                            </div>
            
                            <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm py-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em;">
                                Execute System Override
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection