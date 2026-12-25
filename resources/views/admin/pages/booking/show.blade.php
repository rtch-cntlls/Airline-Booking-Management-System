@extends('layout.admin')

@section('title', 'Booking Audit — ' . strtoupper($booking->booking_reference))
@section('page_title', 'Booking Audit')

@section('content')
@php
    $ticketCount = $booking->tickets->count();
    $yieldPerPax = (float) $booking->total_price / ($ticketCount ?: 1);
    $overrideCount = $booking->overrides->count();

    $statusConfig = match ($booking->status) {
        'confirmed' => ['label' => 'Confirmed', 'class' => 'audit-pill--success'],
        'pending'   => ['label' => 'Pending',   'class' => 'audit-pill--warning'],
        'cancelled' => ['label' => 'Cancelled', 'class' => 'audit-pill--danger'],
        'refunded'  => ['label' => 'Refunded',  'class' => 'audit-pill--neutral'],
        default     => ['label' => ucfirst((string) $booking->status), 'class' => 'audit-pill--neutral'],
    };

    $stats = [
        [
            'title'  => 'Net Tariff Value',
            'value'  => '₱' . number_format((float) $booking->total_price, 2),
            'badge'  => 'Revenue',
            'tone'   => 'success',
            'note'   => 'Recorded booking total',
        ],
        [
            'title'  => 'Manifest Count',
            'value'  => $ticketCount . ' ' . ($ticketCount === 1 ? 'pax' : 'pax'),
            'badge'  => 'Capacity',
            'tone'   => 'neutral',
            'note'   => 'Issued passenger tickets',
        ],
        [
            'title'  => 'Yield Per Pax',
            'value'  => '₱' . number_format($yieldPerPax, 2),
            'badge'  => 'Metric',
            'tone'   => 'neutral',
            'note'   => 'Average fare per passenger',
        ],
        [
            'title'  => 'Override Logs',
            'value'  => (string) $overrideCount,
            'badge'  => 'Audit',
            'tone'   => $overrideCount > 0 ? 'danger' : 'neutral',
            'note'   => 'Manual adjustments recorded',
        ],
    ];
@endphp

<div class="d-flex flex-column gap-3">

    {{-- Header --}}
    <div class="card border-0 bg-white audit-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <a href="{{ route('admin.booking.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-arrow-left me-1"></i>Bookings
                        </a>
                        <span class="audit-ref-badge">{{ strtoupper($booking->booking_reference) }}</span>
                        <span class="text-secondary small">
                            Created {{ $booking->created_at->format('M d, Y · g:i A') }}
                        </span>
                    </div>
                    <h1 class="h5 fw-semibold text-dark mb-1">Booking Audit Terminal</h1>
                    <p class="text-secondary small mb-0">
                        Passenger manifest verification, approval controls, and financial override history.
                    </p>
                </div>

                <div class="text-md-end">
                    <div class="text-secondary small mb-1">Status</div>
                    <span class="audit-pill {{ $statusConfig['class'] }}">
                        {{ $statusConfig['label'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    @include('components.alert')

    {{-- KPI Strip --}}
    <div class="row g-3">
        @foreach($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 bg-white audit-card h-100">
                    <div class="card-body p-3 p-md-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-secondary small fw-medium">{{ $stat['title'] }}</span>
                            <span class="audit-pill audit-pill--{{ $stat['tone'] }}">{{ $stat['badge'] }}</span>
                        </div>
                        <div class="h4 fw-semibold text-dark mb-1">{{ $stat['value'] }}</div>
                        <div class="text-secondary audit-note">{{ $stat['note'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Main Workspace --}}
    <div class="row g-3 align-items-start">
        <div class="col-12 col-lg-8 d-flex flex-column gap-3">

            {{-- Passenger Manifest --}}
            <div class="card border-0 bg-white audit-card overflow-hidden">
                <div class="card-header bg-white border-0 p-4 pb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 fw-semibold text-dark mb-0">Passenger Manifest</h2>
                        <div class="text-secondary small">Tickets attached to this reservation.</div>
                    </div>
                    <span class="badge bg-light text-secondary fw-medium audit-count-badge">
                        {{ $ticketCount }}
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle mb-0 audit-table">
                        <thead>
                            <tr class="text-secondary text-uppercase">
                                <th class="ps-4 fw-medium">Passenger</th>
                                <th class="text-center fw-medium">Seat</th>
                                <th class="fw-medium">Flight</th>
                                <th class="text-end fw-medium">Fare</th>
                                <th class="text-end pe-4 fw-medium">Approval</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($booking->tickets as $ticket)
                                @php
                                    $passport = $ticket->passenger_passport_number
                                        ? strtoupper($ticket->passenger_passport_number)
                                        : 'No passport on file';
                                    $flightCode = $ticket->flight->flight_number
                                        ?? ('FL-' . str_pad((string) $ticket->flight_id, 4, '0', STR_PAD_LEFT));
                                @endphp
                                <tr class="audit-row">
                                    <td class="ps-4 py-2">
                                        <div class="fw-medium text-dark small">
                                            {{ $ticket->passenger_last_name }}, {{ $ticket->passenger_first_name }}
                                        </div>
                                        <div class="text-secondary audit-note">{{ $passport }}</div>
                                    </td>
                                    <td class="text-center py-2">
                                        <span class="audit-seat-tag">
                                            {{ $ticket->seat->seat_number ?? 'TBD' }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-secondary small">
                                        {{ strtoupper($flightCode) }}
                                    </td>
                                    <td class="text-end py-2 fw-semibold text-dark small">
                                        ₱{{ number_format((float) $ticket->final_price, 2) }}
                                    </td>
                                    <td class="text-end pe-4 py-2">
                                        @if($booking->status === 'pending' && $ticket->status !== 'confirmed')
                                            <form action="{{ route('admin.booking.ticket.approve', $ticket->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-dark rounded-pill px-3">
                                                    <i class="bi bi-check2 me-1"></i>Approve
                                                </button>
                                            </form>
                                        @elseif($booking->status === 'confirmed')
                                            <span class="audit-pill audit-pill--success">Confirmed</span>
                                        @else
                                            <span class="audit-pill audit-pill--neutral">{{ ucfirst((string) $booking->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-secondary small">
                                            <i class="bi bi-people fs-4 d-block mb-2 opacity-75"></i>
                                            No passenger tickets are attached to this booking.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Financial Override Ledger --}}
            <div class="card border-0 bg-white audit-card overflow-hidden">
                <div class="card-header bg-white border-0 p-4 pb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="h6 fw-semibold text-dark mb-0">Financial Override Ledger</h2>
                        <div class="text-secondary small">Chronological record of administrative adjustments.</div>
                    </div>
                    <span class="badge bg-light text-secondary fw-medium audit-count-badge">
                        {{ $overrideCount }}
                    </span>
                </div>

                <div class="card-body p-0">
                    @forelse($booking->overrides as $override)
                        <div class="px-4 py-2 d-flex align-items-start gap-3 {{ $loop->last ? '' : 'audit-divider' }}">
                            <div class="audit-ledger-icon d-flex align-items-center justify-content-center flex-shrink-0 mt-1">
                                <i class="bi bi-sliders2"></i>
                            </div>

                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="fw-semibold text-dark small">
                                            {{ ucwords(str_replace('_', ' ', (string) $override->action_type)) }}
                                        </span>
                                        @if((float) $override->refund_amount > 0)
                                            <span class="audit-pill audit-pill--danger">
                                                Refund ₱{{ number_format((float) $override->refund_amount, 2) }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-secondary audit-note">
                                        {{ $override->created_at->format('M d, Y · H:i') }}
                                    </span>
                                </div>

                                <p class="text-secondary small mb-2">{{ $override->reason }}</p>

                                <div class="text-secondary audit-note">
                                    Officer: <span class="text-dark fw-medium">{{ $override->admin->name ?? 'System' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-5 text-center text-secondary small">
                            <i class="bi bi-shield-check fs-4 d-block mb-2 opacity-75"></i>
                            No manual overrides or fiscal adjustments have been recorded.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Override Controls --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 bg-white audit-card audit-sticky">
                <div class="card-header bg-white border-0 p-4 pb-3">
                    <h2 class="h6 fw-semibold text-dark mb-0">Override Protocol</h2>
                    <div class="text-secondary small">Apply a fare update, cancellation, or refund.</div>
                </div>

                <div class="card-body px-4 pb-4 pt-0">
                    @if(in_array($booking->status, ['cancelled', 'refunded'], true))
                        <div class="audit-locked-box d-flex align-items-start gap-2 p-3">
                            <i class="bi bi-lock-fill mt-1 flex-shrink-0"></i>
                            <div class="small">
                                <div class="fw-semibold">Booking Locked</div>
                                <div>Cancelled or refunded reservations cannot be modified.</div>
                            </div>
                        </div>
                    @else
                        <form
                            action="{{ route('admin.booking.override', $booking->id) }}"
                            method="POST"
                            class="d-flex flex-column gap-3"
                            data-override-form
                        >
                            @csrf

                            <div>
                                <label for="overrideActionSelect" class="form-label small fw-medium text-dark mb-1">
                                    Action
                                </label>
                                <select
                                    id="overrideActionSelect"
                                    name="action_type"
                                    class="form-select form-select-sm audit-input @error('action_type') is-invalid @enderror"
                                    data-override-action
                                >
                                    <option value="modify_price" @selected(old('action_type', 'modify_price') === 'modify_price')>
                                        Adjust Tariff
                                    </option>
                                    <option value="refund" @selected(old('action_type') === 'refund')>
                                        Process Refund
                                    </option>
                                    <option value="cancel" @selected(old('action_type') === 'cancel')>
                                        Cancel Reservation
                                    </option>
                                </select>
                                @error('action_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div data-override-amount-group>
                                <label for="overrideAmountInput" class="form-label small fw-medium text-dark mb-1" data-override-amount-label>
                                    New Total (PHP)
                                </label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text audit-input-prefix">₱</span>
                                    <input
                                        type="number"
                                        id="overrideAmountInput"
                                        name="new_total"
                                        step="0.01"
                                        min="0"
                                        max="{{ $booking->total_price }}"
                                        value="{{ old('new_total', old('refund_amount', $booking->total_price)) }}"
                                        class="form-control audit-input @error('new_total') is-invalid @enderror @error('refund_amount') is-invalid @enderror"
                                        data-max-refund="{{ $booking->total_price }}"
                                        data-default-total="{{ $booking->total_price }}"
                                    >
                                </div>
                                @error('new_total')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                @error('refund_amount')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div>
                                <label for="overrideReasonInput" class="form-label small fw-medium text-dark mb-1">
                                    Justification
                                </label>
                                <textarea
                                    id="overrideReasonInput"
                                    name="reason"
                                    rows="3"
                                    minlength="5"
                                    maxlength="500"
                                    class="form-control form-control-sm audit-input @error('reason') is-invalid @enderror"
                                    placeholder="Document the operational reason for this change..."
                                    required
                                >{{ old('reason') }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-sm btn-dark rounded-pill py-2 fw-medium w-100">
                                Execute Override
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@push('scripts')
    <script src="{{ asset('scripts/admin/booking-show.js') }}"></script>
@endpush
@endsection
