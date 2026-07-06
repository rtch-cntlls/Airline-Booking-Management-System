<div class="card border-0 rounded-2 shadow-sm bg-white mb-4">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-12 col-md-5">
                <div style="height: 250px; position: relative;">
                    <canvas id="cabinDonutChart"></canvas>
                </div>
            </div>

            <div class="col-12 col-md-7">
                <h6 class="fw-bold text-dark mb-3">Yield Composition Breakdown</h6>
                <div class="d-flex flex-column gap-2">
                    @foreach(['First', 'Business', 'Economy'] as $cabin)
                        @php
                            $data = $yieldByClass->firstWhere('class', strtolower($cabin));
                            $val = $data ? $data->gross_sales : 0;
                            $color = $cabin === 'First' ? '#2fa8d0' : ($cabin === 'Business' ? '#334155' : '#94a3b8');
                        @endphp
                        <div class="p-3 rounded-3 border-0 shadow-sm d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle" style="width: 12px; height: 12px; background-color: {{ $color }};"></span>
                                <span class="fw-bold text-dark">{{ $cabin }} Class</span>
                            </div>
                            <span class="font-monospace fw-semibold text-muted">
                                ₱{{ number_format($val, 0) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const cabinCtx = document.getElementById('cabinDonutChart').getContext('2d');

    const centerTextPlugin = {
        id: 'centerText',
        beforeDraw: (chart) => {
            const { ctx, chartArea: { top, width, height } } = chart;
            ctx.save();
            ctx.fillStyle = '#64748b';
            ctx.font = 'bold 10px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('TOTAL YIELD', width / 2, height / 2 + top - 5);
            ctx.fillStyle = '#1e293b';
            ctx.font = 'bold 16px monospace';
            ctx.fillText('₱{{ number_format($cabinValues->sum(), 0) }}', width / 2, height / 2 + top + 15);
            ctx.restore();
        }
    };

    new Chart(cabinCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($cabinLabels) !!},
            datasets: [{
                data: {!! json_encode($cabinValues) !!},
                backgroundColor: ['#2fa8d0', '#334155', '#94a3b8'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (context) => ` ${context.label}: ₱${context.raw.toLocaleString()}`
                    }
                }
            }
        },
        plugins: [centerTextPlugin]
    });
</script>