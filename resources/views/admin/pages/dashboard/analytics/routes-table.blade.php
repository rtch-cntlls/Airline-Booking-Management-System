@php
    $currentSort = request('r_sort', 'route_revenue');
    $currentDir = request('r_dir', 'desc');
    $columns = [
        ['key' => 'departure_airport_id', 'label' => 'Sector', 'align' => 'start', 'pad' => 'ps-4'],
        ['key' => 'distance_miles', 'label' => 'Dist. (nm)', 'align' => 'end', 'pad' => ''],
        ['key' => 'yield_per_mile', 'label' => 'Yield / nm', 'align' => 'end', 'pad' => ''],
        ['key' => 'route_revenue', 'label' => 'Revenue', 'align' => 'end', 'pad' => 'pe-4'],
    ];
    $maxSectorRevenue = max(1, (float) collect($topRoutes->items())->max('route_revenue'));
@endphp

<div class="card border-0 bg-white h-100 routes-table-card">
    <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="h6 fw-semibold text-dark mb-0">High-Yield Route Sectors</h2>
            <div class="text-secondary small">Distance, revenue per nautical mile, and total sector revenue.</div>
        </div>
        <span class="badge bg-light text-secondary fw-medium font-monospace routes-meta-badge">
            {{ number_format($topRoutes->total()) }} {{ \Illuminate\Support\Str::plural('sector', $topRoutes->total()) }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0 routes-table">
            <thead>
                <tr class="text-secondary small">
                    @foreach($columns as $col)
                        @php
                            $isActive = $currentSort === $col['key'];
                            $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                            <a
                                href="{{ request()->fullUrlWithQuery(['r_sort' => $col['key'], 'r_dir' => $nextDir]) }}"
                                class="routes-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                            >
                                <span>{{ $col['label'] }}</span>
                                @if($isActive)
                                    <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                @else
                                    <i class="bi bi-arrow-down-up routes-sort-idle"></i>
                                @endif
                            </a>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($topRoutes as $route)
                    @php
                        $sharePct = min(100, max(4, round(((float) $route->route_revenue / $maxSectorRevenue) * 100)));
                    @endphp
                    <tr class="routes-row">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2 font-monospace fw-medium text-dark">
                                <span>{{ $route->departureAirport->iata_code ?? '---' }}</span>
                                <i class="bi bi-arrow-right text-secondary routes-arrow"></i>
                                <span>{{ $route->arrivalAirport->iata_code ?? '---' }}</span>
                            </div>
                            <div class="text-secondary routes-subtext">
                                {{ $route->departureAirport->city ?? '' }} &rarr; {{ $route->arrivalAirport->city ?? '' }}
                            </div>
                        </td>
                        <td class="text-end py-3 font-monospace text-secondary routes-num">
                            {{ number_format($route->distance_miles) }}
                        </td>
                        <td class="text-end py-3 font-monospace text-dark routes-num">
                            ₱{{ number_format($route->yield_per_mile, 1) }}
                        </td>
                        <td class="text-end pe-4 py-3">
                            <div class="font-monospace fw-medium text-dark routes-num">
                                ₱{{ number_format($route->route_revenue, 0) }}
                            </div>
                            <div class="routes-share-track ms-auto mt-1">
                                <div class="routes-share-fill" style="width: {{ $sharePct }}%;"></div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                <i class="bi bi-signpost-split fs-5"></i>
                                <span>No route revenue data for the selected dates.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($topRoutes->hasPages())
        <div class="card-footer bg-white border-0 py-3 px-4">
            {{ $topRoutes->links() }}
        </div>
    @endif
</div>
