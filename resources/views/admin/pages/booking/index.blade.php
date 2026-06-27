@extends('layout.admin')

@section('content')
<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-4 mb-4 gap-3">
        <div>
            <h1 class="h5 fw-semibold text-dark mb-1">Commercial Reservation Log</h1>
            <p class="text-secondary small mb-0" style="font-size: 0.825rem;">Audit, track, and adjust system-wide passenger bookings and manual override exceptions.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-3 border border-success-subtle bg-success-subtle text-success-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="p-3 border border-danger-subtle bg-danger-subtle text-danger-emphasis rounded-2 small mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') ?? 'Operational exception detected. Please check form validation constraints.' }}
        </div>
    @endif

    <div class="mb-4">
        <form action="{{ route('admin.booking.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Filter reference, passenger names, flight code..." class="form-control form-control-sm border-start-0 ps-0 text-sm" style="font-size: 0.825rem;">
                </div>
            </div>
            <div class="col-6 col-md-3">
                <select name="status" class="form-select form-select-sm text-sm" style="font-size: 0.825rem;">
                    <option value="">All Verification Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed Record</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date" value="{{ request('date') }}" class="form-control form-control-sm text-sm" style="font-size: 0.825rem;">
            </div>
            <div class="col-12 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-outline-secondary btn-sm px-3 fw-medium" style="font-size: 0.8rem;">Apply Filter</button>
                @if(request('search') || request('status') || request('date'))
                    <a href="{{ route('admin.booking.index') }}" class="btn btn-link text-secondary text-decoration-none small align-self-center px-1" style="font-size: 0.8rem;">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <div class="border border-light-subtle rounded-3 overflow-hidden bg-white shadow-sm mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.825rem;">
                <thead class="bg-light border-bottom border-light-subtle text-uppercase tracking-wider text-secondary" style="font-size: 0.725rem; font-weight: 600;">
                    <tr>
                        <th style="width: 15%; padding: 12px 16px;">Booking Ref</th>
                        <th style="width: 30%; padding: 12px 16px;">Primary Passenger / User</th>
                        <th style="width: 15%; padding: 12px 16px;">Assigned Flights</th>
                        <th style="width: 15%; padding: 12px 16px;">Total Fare</th>
                        <th style="width: 15%; padding: 12px 16px;">Operational Status</th>
                        <th style="width: 10%; padding: 12px 16px;" class="text-end">Management</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light">
                    @forelse($bookings as $booking)
                        <tr>
                            <td style="padding: 14px 16px;">
                                <span class="font-monospace fw-semibold bg-light text-primary px-2 py-1 rounded border border-light-subtle" style="font-size: 0.775rem;">
                                    {{ $booking->booking_reference }}
                                </span>
                            </td>
                            <td style="padding: 14px 16px;">
                                @if($booking->tickets->isNotEmpty())
                                    <span class="d-block text-dark fw-medium">
                                        {{ $booking->tickets->first()->passenger_last_name }}, {{ $booking->tickets->first()->passenger_first_name }}
                                    </span>
                                @else
                                    <span class="d-block text-muted style-italic">No passengers mapped</span>
                                @endif
                                <small class="text-secondary font-monospace d-block" style="font-size: 0.75rem;">{{ $booking->user->email ?? 'Guest Checkout' }}</small>
                            </td>
                            <td style="padding: 14px 16px;">
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($booking->tickets->groupBy('flight_id') as $flightId => $tickets)
                                        <span class="badge bg-light text-secondary border border-light-subtle font-monospace px-1.5 py-1 text-dark" style="font-size: 0.725rem; font-weight: 500;">
                                            FL{{ $tickets->first()->flight_id }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-dark fw-semibold" style="padding: 14px 16px;">
                                font-monospace">${{ number_format($booking->total_price, 2) }}
                            </td>
                            <td style="padding: 14px 16px;">
                                @if($booking->status === 'confirmed')
                                    <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-success-subtle text-success-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-success rounded-circle"></span> Confirmed
                                    </div>
                                @elseif($booking->status === 'pending')
                                    <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-warning-subtle text-warning-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-warning rounded-circle"></span> Pending
                                    </div>
                                @elseif($booking->status === 'cancelled')
                                    <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-danger-subtle text-danger-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-danger rounded-circle"></span> Cancelled
                                    </div>
                                @else
                                    <div class="d-inline-flex align-items-center gap-1.5 px-2 py-0.5 rounded-pill bg-info-subtle text-info-emphasis fw-medium" style="font-size: 0.75rem;">
                                        <span class="p-1 bg-info rounded-circle"></span> Refunded
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 14px 16px;" class="text-end">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="btn btn-link p-0 text-secondary hover-text-dark text-decoration-none fw-medium" style="font-size: 0.775rem;">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary style-italic" style="font-size: 0.8rem;">
                                <i class="bi bi-inbox fs-4 d-block mb-2 text-muted"></i>
                                No active records matched current reservation validation criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-top border-light-subtle p-3 bg-light-subtle d-flex justify-content-between align-items-center" style="font-size: 0.75rem;">
            <div class="text-secondary">
                Displaying ledger index values for compiled operations logs.
            </div>
            <div>
                {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection