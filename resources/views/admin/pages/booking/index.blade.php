@extends('layout.admin')

@section('title', 'Reservation Lifecycle — Skyline Airways')
@section('page_title', 'Reservations')

@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Header + Summary Cards --}}
    <div class="card border-0 bg-white booking-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 pb-3 mb-3">
                <div>
                    <h1 class="h6 fw-semibold text-dark mb-1">Reservation Lifecycle Audit</h1>
                    <p class="text-secondary small mb-0">
                        Monitor active booking states, transactional integrity, and administrative overrides.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-dark px-3 py-2 rounded-pill" data-bs-toggle="modal" data-bs-target="#createReservationModal">
                        <i class="bi bi-plus-lg me-1"></i>Process Manual Booking
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary px-3 py-2 rounded-pill">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i>Export Manifests
                    </button>
                </div>
            </div>

            @include('admin.pages.booking.card')
        </div>
    </div>

    {{-- Search & Status Filter --}}
    @php
        $bookingStatuses = [
            ''          => 'All Statuses',
            'pending'   => 'Pending',
            'confirmed' => 'Confirmed',
            'cancelled' => 'Cancelled',
            'refunded'  => 'Refunded',
        ];
        $activeStatus = request('status', '');
        $activeStatusLabel = $bookingStatuses[$activeStatus] ?? 'All Statuses';
    @endphp

    <form action="{{ route('admin.booking.index') }}" method="GET" id="bookingFilterForm" class="row g-2 align-items-center">
        @foreach(request()->except(['search', 'status', 'page']) as $key => $val)
            @if(is_scalar($val))
                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
            @endif
        @endforeach

        <input type="hidden" name="status" id="bookingStatusInput" value="{{ $activeStatus }}">

        <div class="col-12 col-md-5 col-lg-4">
            <div class="input-group rounded-pill overflow-hidden booking-search-group">
                <span class="input-group-text border-0 ps-3 text-secondary">
                    <i class="bi bi-search"></i>
                </span>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search PNR, passenger, or flight..."
                    autocomplete="off"
                    class="form-control border-0 p-2 text-dark"
                >
            </div>
        </div>

        <div class="col-12 col-md-auto">
            <div class="booking-filter-picker" data-booking-picker>
                <button
                    type="button"
                    class="booking-filter-trigger"
                    aria-expanded="false"
                    aria-haspopup="listbox"
                >
                    <span class="booking-filter-left">
                        <span class="booking-filter-dot booking-dot--{{ $activeStatus !== '' ? $activeStatus : 'all' }}" data-booking-dot></span>
                        <span data-booking-label>{{ $activeStatusLabel }}</span>
                    </span>
                    <i class="bi bi-chevron-down booking-filter-chevron"></i>
                </button>

                <div class="booking-filter-menu" role="listbox" hidden>
                    @foreach($bookingStatuses as $value => $label)
                        @php $isSelected = $activeStatus === $value; @endphp
                        <button
                            type="button"
                            class="booking-filter-option {{ $isSelected ? 'is-selected' : '' }}"
                            role="option"
                            aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                            data-value="{{ $value }}"
                            data-dot-class="booking-dot--{{ $value !== '' ? $value : 'all' }}"
                        >
                            <span class="booking-filter-dot booking-dot--{{ $value !== '' ? $value : 'all' }}"></span>
                            <span>{{ $label }}</span>
                            @if($isSelected)
                                <i class="bi bi-check2 ms-auto"></i>
                            @endif
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-12 col-md-auto d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark px-4 py-2 rounded-pill">
                <i class="bi bi-funnel me-1"></i>Filter Parameters
            </button>
            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.booking.index', request()->except(['search', 'status', 'page'])) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2">
                    Reset
                </a>
            @endif
        </div>
    </form>

    @include('components.alert')

    {{-- Reservation Log Matrix --}}
    @php
        $currentSort = request('s', 'created_at');
        $currentDir = request('d', 'desc');
        $columns = [
            ['key' => 'booking_reference', 'label' => 'PNR', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => null, 'label' => 'Manifest Data', 'align' => 'start', 'pad' => ''],
            ['key' => null, 'label' => 'Flight Routing', 'align' => 'start', 'pad' => ''],
            ['key' => 'total_price', 'label' => 'Gross Fare', 'align' => 'end', 'pad' => ''],
            ['key' => 'status', 'label' => 'Status', 'align' => 'start', 'pad' => ''],
            ['key' => null, 'label' => 'Audit Action', 'align' => 'end', 'pad' => 'pe-4'],
        ];
    @endphp

    <div class="card border-0 bg-white booking-card mb-2">
        <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
                <h2 class="h6 fw-semibold text-dark mb-0">Reservation Log Matrix</h2>
                <div class="text-secondary small">Audit trail of PNR records, manifest composition, and fare status.</div>
            </div>
            <span class="badge bg-light text-secondary fw-medium booking-meta-badge">
                {{ number_format($bookings->total()) }} {{ \Illuminate\Support\Str::plural('booking', $bookings->total()) }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-borderless table-hover align-middle mb-0 booking-table">
                <thead>
                    <tr class="text-dark text-uppercase">
                        @foreach($columns as $col)
                            @php
                                $isSortable = !empty($col['key']);
                                $isActive = $isSortable && $currentSort === $col['key'];
                                $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                            @endphp
                            <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                                @if($isSortable)
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['s' => $col['key'], 'd' => $nextDir]) }}"
                                        class="booking-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                                    >
                                        <span>{{ $col['label'] }}</span>
                                        @if($isActive)
                                            <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                        @else
                                            <i class="bi bi-arrow-down-up booking-sort-idle"></i>
                                        @endif
                                    </a>
                                @else
                                    <span class="booking-sort-link">{{ $col['label'] }}</span>
                                @endif
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        @php
                            $firstTicket = $booking->tickets->first();
                            $statusKey = strtolower((string) $booking->status);
                            $statusClass = match ($statusKey) {
                                'confirmed' => 'booking-status-pill--confirmed',
                                'pending'   => 'booking-status-pill--pending',
                                'cancelled' => 'booking-status-pill--cancelled',
                                'refunded'  => 'booking-status-pill--refunded',
                                default     => 'booking-status-pill--refunded',
                            };
                        @endphp
                        <tr class="booking-row">
                            <td class="ps-4 py-2">
                                <div class="fw-semibold text-dark small">
                                    {{ strtoupper($booking->booking_reference) }}
                                </div>
                                @if($booking->overrides->count() > 0)
                                    <div class="text-danger booking-subtext mt-1">
                                        <i class="bi bi-exclamation-circle me-1"></i>{{ $booking->overrides->count() }} override
                                    </div>
                                @endif
                            </td>
                            <td class="py-2">
                                <div class="fw-medium text-dark small">
                                    {{ $firstTicket ? trim($firstTicket->passenger_first_name . ' ' . $firstTicket->passenger_last_name) : 'Unassigned' }}
                                </div>
                                <div class="text-secondary booking-subtext">
                                    {{ $booking->tickets->count() }} pax · {{ $firstTicket && $firstTicket->passenger_passport_number ? strtoupper($firstTicket->passenger_passport_number) : 'No passport' }}
                                </div>
                            </td>
                            <td class="py-2">
                                @if($firstTicket && $firstTicket->flight)
                                    <div class="fw-medium text-dark small">{{ strtoupper($firstTicket->flight->flight_number) }}</div>
                                    <div class="text-secondary booking-subtext">
                                        {{ strtoupper($firstTicket->flight->route->departureAirport->iata_code ?? '---') }}
                                        <i class="bi bi-arrow-right mx-1"></i>
                                        {{ strtoupper($firstTicket->flight->route->arrivalAirport->iata_code ?? '---') }}
                                    </div>
                                @else
                                    <span class="text-secondary small">Unassigned</span>
                                @endif
                            </td>
                            <td class="text-end py-2 fw-semibold text-dark small">
                                ₱{{ number_format((float) $booking->total_price, 2) }}
                            </td>
                            <td class="py-2">
                                <span class="booking-status-pill {{ $statusClass }}">
                                    {{ ucfirst($statusKey) }}
                                </span>
                            </td>
                            <td class="text-end pe-4 py-2">
                                <a href="{{ route('admin.booking.show', $booking->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                    View Log
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                    <i class="bi bi-journal-x fs-4 opacity-50"></i>
                                    <span>No active reservation logs found.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
             <div class="card-footer bg-white pt-3">
                {{ $bookings->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@include('admin.pages.booking.create')
@push('scripts')
    <script src="{{ asset('scripts/admin/booking.js') }}"></script>
@endpush
@endsection