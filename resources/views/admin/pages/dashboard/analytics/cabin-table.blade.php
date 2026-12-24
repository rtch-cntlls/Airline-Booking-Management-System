<div class="card border-0 bg-white h-100 cabin-table-card">
    <div class="card-header bg-white border-0 p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>
            <h2 class="h6 fw-semibold text-dark mb-0">Cabin Yield Distribution</h2>
            <div class="text-secondary small">Confirmed tickets, gross sales, and average fare per cabin class.</div>
        </div>
        <span class="badge bg-light text-secondary fw-medium cabin-meta-badge">
            {{ number_format($yieldByClass->total()) }} {{ \Illuminate\Support\Str::plural('class', $yieldByClass->total()) }}
        </span>
    </div>

    @php
        $currentSort = request('sort', 'gross_sales');
        $currentDir = request('dir', 'desc');
        $columns = [
            ['key' => 'class', 'label' => 'Cabin', 'align' => 'start', 'pad' => 'ps-4'],
            ['key' => 'tickets_issued', 'label' => 'Issued', 'align' => 'end', 'pad' => ''],
            ['key' => 'gross_sales', 'label' => 'Revenue', 'align' => 'end', 'pad' => ''],
            ['key' => 'average_yield', 'label' => 'Avg. Fare', 'align' => 'end', 'pad' => 'pe-4'],
        ];
        $maxRevenue = max(1, (float) collect($yieldByClass->items())->max('gross_sales'));
    @endphp

    <div class="table-responsive">
        <table class="table table-borderless align-middle mb-0 cabin-table">
            <thead>
                <tr class="text-secondary small">
                    @foreach ($columns as $col)
                        @php
                            $isActive = $currentSort === $col['key'];
                            $nextDir = ($isActive && $currentDir === 'asc') ? 'desc' : 'asc';
                        @endphp
                        <th class="text-{{ $col['align'] }} {{ $col['pad'] }} fw-medium text-nowrap">
                            <a
                                href="{{ request()->fullUrlWithQuery(['sort' => $col['key'], 'dir' => $nextDir]) }}"
                                class="cabin-sort-link {{ $isActive ? 'is-sorted' : '' }}"
                            >
                                <span>{{ $col['label'] }}</span>
                                @if ($isActive)
                                    <i class="bi {{ $currentDir === 'asc' ? 'bi-caret-up-fill' : 'bi-caret-down-fill' }}"></i>
                                @else
                                    <i class="bi bi-arrow-down-up cabin-sort-idle"></i>
                                @endif
                            </a>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($yieldByClass as $yield)
                    @php
                        $sharePct = min(100, max(4, round(((float) $yield->gross_sales / $maxRevenue) * 100)));
                    @endphp
                    <tr class="cabin-row">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="cabin-indicator"></span>
                                <div>
                                    <div class="fw-medium text-dark">{{ ucfirst($yield->class) }}</div>
                                    <div class="text-secondary cabin-subtext">Configured cabin</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-end py-3 text-dark cabin-num">
                            {{ number_format($yield->tickets_issued) }}
                        </td>
                        <td class="text-end py-3">
                            <div class="font-monospace text-dark cabin-num">₱{{ number_format($yield->gross_sales, 0) }}</div>
                            <div class="cabin-share-track ms-auto mt-1">
                                <div class="cabin-share-fill" style="width: {{ $sharePct }}%;"></div>
                            </div>
                        </td>
                        <td class="text-end pe-4 py-3 fw-medium text-dark cabin-num">
                            ₱{{ number_format($yield->average_yield, 0) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center gap-1 text-secondary small">
                                <i class="bi bi-inbox fs-5"></i>
                                <span>No cabin yield data for the selected dates.</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($yieldByClass->hasPages())
        <div class="card-footer bg-white border-0 py-3 px-4">
            {{ $yieldByClass->links() }}
        </div>
    @endif
</div>
