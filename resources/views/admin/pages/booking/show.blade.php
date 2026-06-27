@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="mb-4">
        <a href="{{ route('admin.booking.index') }}" class="text-decoration-none text-muted fw-semibold">
            <i class="bi bi-arrow-left"></i> Back to Reservation Log
        </a>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <h1 class="h3 mb-0 text-gray-800 fw-bold">File Matrix: #{{ $booking->booking_reference }}</h1>
            <div>
                @if($booking->status === 'confirmed')
                    <span class="badge bg-success fs-6 px-3 py-2"><i class="bi bi-check-circle-fill me-1"></i> Active Confirmed Record</span>
                @elseif($booking->status === 'pending')
                    <span class="badge bg-warning text-dark fs-6 px-3 py-2"><i class="bi bi-clock-history me-1"></i> Awaiting Clearing</span>
                @elseif($booking->status === 'cancelled')
                    <span class="badge bg-danger fs-6 px-3 py-2"><i class="bi bi-x-circle me-1"></i> Cancelled Record</span>
                @else
                    <span class="badge bg-info fs-6 px-3 py-2"><i class="bi bi-arrow-left-right me-1"></i> Archive Settled Refund</span>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>Swal.fire({ icon: 'success', title: 'System Updated', text: "{{ session('success') }}" });</script>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-light">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-people me-2"></i>Passenger Manifest Breakdown</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Passenger Legal Identity Name</th>
                                    <th>Passport Details</th>
                                    <th>Assigned Seat Code</th>
                                    <th>Flight Segment</th>
                                    <th class="text-end pe-4">Segment Fare</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($booking->tickets as $ticket)
                                <tr>
                                    <td class="ps-4 fw-semibold text-dark">
                                        {{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}
                                    </td>
                                    <td><span class="font-monospace">{{ $ticket->passenger_passport_number ?? 'Not Required' }}</span></td>
                                    <td><span class="badge bg-dark">{{ $ticket->seat->seat_number ?? $ticket->seat_id }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-bold text-secondary font-monospace">FL{{ $ticket->flight_id }}</span>
                                            <a href="{{ route('admin.flights.manifest', $ticket->flight_id) }}" class="btn btn-sm btn-link text-decoration-none p-0 fs-7" title="Export Manifest File">
                                                <i class="bi bi-download"></i> CSV Manifest
                                            </a>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4 fw-bold font-monospace">${{ number_format($ticket->final_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light border-0 py-3 text-end pe-4">
                    <span class="text-muted me-2">Aggregate Total File Revenue Value:</span>
                    <span class="fs-4 fw-bold text-dark font-monospace">${{ number_format($booking->total_price, 2) }}</span>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-light">
                    <h5 class="card-title mb-0 fw-bold text-dark"><i class="bi bi-shield-check me-2"></i>Audit Trail & Administrative Adjustments</h5>
                </div>
                <div class="card-body">
                    @forelse($booking->overrides as $override)
                        <div class="p-3 border rounded mb-2 bg-light">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold text-dark font-monospace text-uppercase">{{ str_replace('_', ' ', $override->action_type) }}</span>
                                <small class="text-muted">{{ $override->created_at->format('Y-M-d H:i') }}</small>
                            </div>
                            <p class="mb-1 text-secondary fs-7">"{{ $override->reason }}"</p>
                            <small class="text-muted d-block">Authorized Sign-off: <strong>{{ $override->admin->name ?? 'System Officer' }}</strong> @if($override->refund_amount > 0) | Handled Refund Disbursement: <strong>${{ $override->refund_amount }}</strong> @endif</small>
                        </div>
                    @empty
                        <p class="text-muted text-center py-4 mb-0"><i class="bi bi-patch-check me-2"></i>This commercial reservation transaction profile operates within native automated code guidelines. No manual operational overrides logged.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 2rem;">
                <div class="card-header bg-white py-3 border-light">
                    <h5 class="card-title mb-0 fw-bold text-danger"><i class="bi bi-sliders me-2"></i>Operational Control Overrides</h5>
                </div>
                <div class="card-body">
                    @if(in_array($booking->status, ['cancelled', 'refunded']))
                        <div class="alert alert-secondary mb-0 border-0" role="alert">
                            <i class="bi bi-lock-fill me-2"></i> This file has reached a terminal structural status. Manual adjustments are disabled.
                        </div>
                    @else
                        <form action="{{ route('admin.booking.override', $booking->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Override Selection Type</label>
                                <select name="action_type" id="actionTypeSelect" class="form-select" onchange="toggleControlSubsections()">
                                    <option value="modify_price">Manual Fare Adjustment Override</option>
                                    <option value="cancel">Enforce Administrative File Cancellation</option>
                                    <option value="refund">Process Complete File Return Refund</option>
                                </select>
                            </div>

                            <div class="mb-3 control-fields-group" id="group_modify_price">
                                <label class="form-label fw-semibold">Modified Net Total Bill Target ($)</label>
                                <input type="number" step="0.01" name="new_total" class="form-control" value="{{ $booking->total_price }}">
                            </div>
                            
                            <div class="mb-3 control-fields-group d-none" id="group_refund">
                                <label class="form-label fw-semibold">Authorization Disbursable Refund Amount ($)</label>
                                <input type="number" step="0.01" name="refund_amount" class="form-control" value="{{ $booking->total_price }}">
                                <small class="text-muted mt-1 d-block">Cannot exceed max total calculation value profile cap.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Mandatory Business Justification Logic Ledger</label>
                                <textarea name="reason" rows="3" class="form-control" placeholder="Provide a detailed explanation for this manual adjustment..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 fw-bold shadow-sm">
                                Execute Administrative Adjustment Command
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleControlSubsections() {
    const action = document.getElementById('actionTypeSelect').value;
    document.querySelectorAll('.control-fields-group').forEach(element => element.classList.add('d-none'));
    
    const contextGroup = document.getElementById('group_' + action);
    if(contextGroup) {
        contextGroup.classList.remove('d-none');
    }
}
</script>
@endsection