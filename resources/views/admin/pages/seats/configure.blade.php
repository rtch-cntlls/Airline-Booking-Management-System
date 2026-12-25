@extends('layout.admin')

@section('title', 'Cabin Layout — ' . strtoupper($airplane->tail_number))
@section('page_title', 'Cabin Configuration')

@section('content')
<div class="d-flex flex-column gap-3">

    {{-- Top Workbench Header --}}
    <div class="card border-0 bg-white lopa-card">
        <div class="card-body p-3 p-md-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <a
                        href="{{ route('admin.seats.index') }}"
                        class="text-decoration-none text-secondary small d-inline-flex align-items-center gap-1 mb-2 lopa-back-link"
                    >
                        <i class="bi bi-arrow-left"></i>
                        <span>Back to Fleet Registry</span>
                    </a>

                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h1 class="h5 fw-semibold text-dark mb-0">
                            {{ strtoupper($airplane->tail_number) }} Cabin Layout
                        </h1>
                        <span class="badge bg-light text-secondary fw-medium lopa-meta-badge">
                            {{ $airplane->model }}
                        </span>
                    </div>

                    <p class="text-secondary small mb-0 mt-1">
                        Configure seating rows, cabin zones, and individual seat availability.
                    </p>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-3 lopa-spec-pill px-3 py-2">
                    <div>
                        <div class="text-secondary lopa-micro-label">Hull Capacity</div>
                        <div class="fw-semibold text-dark small">
                            {{ number_format((int) $airplane->total_capacity) }} seats
                        </div>
                    </div>
                    <div class="vr opacity-25"></div>
                    <div>
                        <div class="text-secondary lopa-micro-label">Mapped Seats</div>
                        <div class="fw-semibold text-dark small">
                            {{ number_format((int) $airplane->seats->count()) }} seats
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.alert')

    {{-- Summary Strip --}}
    @if(!$groupedSeats->isEmpty())
        <div class="row g-3">
            @foreach($summaryCards as $card)
                @php
                    $type = $card['type'] ?? 'zone';
                    $pct = (float) ($card['pct'] ?? 0);
                    $compliant = (bool) ($card['is_compliant'] ?? true);
                    $ready = (bool) ($card['ready'] ?? false);
                @endphp
                <div class="col-12 col-sm-6 col-xl">
                    <div class="card border-0 bg-white h-100 lopa-kpi-card">
                        <div class="card-body p-3 d-flex flex-column justify-content-between">
                            <div class="text-secondary small fw-medium mb-2">
                                {{ $card['title'] }}
                            </div>

                            @if($type === 'utilization')
                                <div class="d-flex align-items-baseline justify-content-between gap-2">
                                    <div class="fs-5 fw-semibold text-dark">
                                        {{ number_format((int) $card['value']) }}
                                        <span class="text-secondary fw-normal small">/ {{ number_format((int) $card['max']) }}</span>
                                    </div>
                                    <span class="small fw-medium {{ $compliant ? 'text-success' : 'text-danger' }}">
                                        {{ number_format($pct, 0) }}%
                                    </span>
                                </div>
                                <progress
                                    class="lopa-progress mt-2 {{ $compliant ? 'lopa-progress--ok' : 'lopa-progress--over' }}"
                                    value="{{ min(max($pct, 0), 100) }}"
                                    max="100"
                                >
                                    {{ number_format($pct, 0) }}%
                                </progress>
                            @elseif($type === 'telemetry')
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <div class="fs-5 fw-semibold {{ $ready ? 'text-success' : 'text-secondary' }}">
                                        {{ number_format((int) $card['value']) }}
                                    </div>
                                    <span class="lopa-pill {{ $ready ? 'lopa-pill--ready' : 'lopa-pill--staged' }}">
                                        {{ $ready ? 'Ready' : 'Staged' }}
                                    </span>
                                </div>
                            @else
                                <div class="d-flex align-items-baseline justify-content-between gap-2">
                                    <div class="fs-5 fw-semibold text-dark">
                                        {{ number_format((int) $card['value']) }}
                                    </div>
                                    <span class="text-secondary small">seats</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Split Workbench: Generator + Seat Map --}}
    <div class="row g-3 align-items-start">

        {{-- Left: Layout Generator --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 bg-white lopa-card">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h2 class="h6 fw-semibold text-dark mb-1">Layout Generator</h2>
                    <p class="text-secondary small mb-0">
                        Build a fresh row and column grid for this airframe.
                    </p>
                </div>

                <div class="card-body p-4">
                    <form
                        action="{{ route('admin.seats.generate', $airplane->id) }}"
                        method="POST"
                        id="cabinGeneratorForm"
                        data-hull-limit="{{ (int) $airplane->total_capacity }}"
                        data-confirm="Generating a new layout will replace existing seat records for this airframe. Continue?"
                        class="d-flex flex-column gap-3"
                    >
                        @csrf

                        <div class="row g-3">
                            <div class="col-6">
                                <label for="inputRows" class="form-label small fw-medium text-dark mb-1">
                                    Rows
                                </label>
                                <input
                                    type="number"
                                    name="rows"
                                    id="inputRows"
                                    value="{{ old('rows') }}"
                                    class="form-control form-control-sm lopa-input"
                                    min="1"
                                    max="80"
                                    placeholder="24"
                                    required
                                >
                            </div>

                            <div class="col-6">
                                <label for="inputColumns" class="form-label small fw-medium text-dark mb-1">
                                    Abreast Layout
                                </label>
                                <select
                                    name="columns"
                                    id="inputColumns"
                                    class="form-select form-select-sm lopa-input"
                                    required
                                >
                                    <option value="D" data-count="4" @selected(old('columns') === 'D')>4 seats (A–D)</option>
                                    <option value="F" data-count="6" @selected(old('columns', 'F') === 'F')>6 seats (A–F)</option>
                                    <option value="H" data-count="8" @selected(old('columns') === 'H')>8 seats (A–H)</option>
                                </select>
                            </div>
                        </div>

                        <div class="lopa-section">
                            <div class="lopa-section-title">Cabin Class Row Cutoffs</div>
                            <div class="row g-2">
                                <div class="col-6">
                                    <label for="firstRowsInput" class="form-label small text-secondary mb-1">
                                        First up to row
                                    </label>
                                    <input
                                        type="number"
                                        id="firstRowsInput"
                                        name="class_mapping[first]"
                                        value="{{ old('class_mapping.first') }}"
                                        min="0"
                                        max="80"
                                        class="form-control form-control-sm lopa-input"
                                        placeholder="0"
                                    >
                                </div>
                                <div class="col-6">
                                    <label for="businessRowsInput" class="form-label small text-secondary mb-1">
                                        Business up to row
                                    </label>
                                    <input
                                        type="number"
                                        id="businessRowsInput"
                                        name="class_mapping[business]"
                                        value="{{ old('class_mapping.business') }}"
                                        min="0"
                                        max="80"
                                        class="form-control form-control-sm lopa-input"
                                        placeholder="0"
                                    >
                                </div>
                            </div>
                        </div>

                        <div id="liveTelemetryAlert" class="lopa-preview-box d-none" aria-live="polite">
                            <div class="d-flex justify-content-between align-items-center small">
                                <span class="text-secondary">Calculated seats</span>
                                <span class="fw-semibold text-dark" id="calcSeats">0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small mt-1">
                                <span class="text-secondary">Hull check</span>
                                <span class="fw-medium" id="calcStatus">Within limit</span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-sm btn-dark rounded-pill py-2 fw-medium w-100">
                            <i class="bi bi-grid-3x3-gap me-1"></i>Generate Cabin Layout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: Interactive Cabin Map --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 bg-white lopa-card">
                <div class="card-header bg-white border-0 p-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h6 fw-semibold text-dark mb-0">Cabin Seat Map</h2>
                        <div class="text-secondary small">Click any seat to toggle active or disabled status.</div>
                    </div>

                    @if(!$groupedSeats->isEmpty())
                        <span class="badge bg-light text-secondary fw-medium lopa-meta-badge">
                            Interactive
                        </span>
                    @endif
                </div>

                <div class="card-body px-4 pb-4 pt-0">
                    @if($groupedSeats->isEmpty())
                        <div class="text-center py-5 text-secondary">
                            <i class="bi bi-grid fs-3 d-block mb-2 opacity-50"></i>
                            <div class="fw-medium text-dark small">No seat map generated yet</div>
                            <div class="small">Use the Layout Generator on the left to build rows and seats.</div>
                        </div>
                    @else
                        {{-- Legend --}}
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 px-3 py-2 mb-3 lopa-legend">
                            <div class="d-flex flex-wrap align-items-center gap-3 small">
                                <span class="d-inline-flex align-items-center gap-2">
                                    <span class="lopa-legend-swatch lopa-seat--first"></span>
                                    <span>First</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2">
                                    <span class="lopa-legend-swatch lopa-seat--business"></span>
                                    <span>Business</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2">
                                    <span class="lopa-legend-swatch lopa-seat--economy"></span>
                                    <span>Economy</span>
                                </span>
                                <span class="d-inline-flex align-items-center gap-2">
                                    <span class="lopa-legend-swatch lopa-seat--disabled"></span>
                                    <span>Disabled</span>
                                </span>
                            </div>
                            <span class="text-secondary small">Front to rear</span>
                        </div>

                        {{-- Fuselage Matrix --}}
                        <div class="lopa-cabin-frame p-3 p-md-4">
                            <div class="lopa-bulkhead mb-3">Nose / Cockpit</div>

                            <div class="d-flex flex-column align-items-center gap-2">
                                @foreach($groupedSeats as $rowNum => $rowSeats)
                                    @php
                                        $sortedSeats = $rowSeats->sortBy('column_letter')->values();
                                        $midpoint = (int) ceil($sortedSeats->count() / 2);
                                    @endphp
                                    <div class="d-flex align-items-center gap-2 lopa-row">
                                        <span class="lopa-row-label text-secondary small fw-medium">
                                            {{ $rowNum }}
                                        </span>

                                        @foreach($sortedSeats as $index => $seat)
                                            @if($index === $midpoint && $sortedSeats->count() >= 4)
                                                <span class="lopa-aisle" aria-hidden="true"></span>
                                            @endif

                                            @php
                                                $classKey = in_array($seat->class, ['first', 'business', 'economy'], true)
                                                    ? $seat->class
                                                    : 'economy';
                                                $stateClass = $seat->is_active ? "lopa-seat--{$classKey}" : 'lopa-seat--disabled';
                                            @endphp

                                            <button
                                                type="button"
                                                class="lopa-seat {{ $stateClass }}"
                                                data-seat-toggle
                                                data-url="{{ route('admin.seats.toggle', [$airplane->id, $seat->id]) }}"
                                                data-class-key="{{ $classKey }}"
                                                data-active="{{ $seat->is_active ? '1' : '0' }}"
                                                aria-pressed="{{ $seat->is_active ? 'true' : 'false' }}"
                                                aria-label="Seat {{ $seat->seat_number }}, {{ ucfirst($classKey) }}, {{ $seat->is_active ? 'active' : 'disabled' }}"
                                                title="{{ $seat->seat_number }} · {{ ucfirst($classKey) }}"
                                            >
                                                {{ $seat->column_letter }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <div class="lopa-bulkhead mt-4">Tail / Aft</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>
@push('scripts')
    <script src="{{ asset('scripts/admin/seats-configure.js') }}"></script>
@endpush
@endsection
