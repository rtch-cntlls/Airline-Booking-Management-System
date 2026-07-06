<div class="card border-0 rounded-2 shadow-sm bg-white mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h6 class="fw-bold text-dark mb-1">Revenue Velocity Trend</h6>
                <p class="text-muted small mb-0">Daily gross intake vs. 7-day moving average</p>
            </div>
            <div class="d-flex gap-3 small fw-bold">
                <span class="text-primary"><i class="bi bi-dash-lg"></i> Daily</span>
                <span class="text-secondary"><i class="bi bi-dash-lg"></i> 7-Day MA</span>
            </div>
        </div>
        
        @if(empty($dataPoints))
            <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height: 300px;">
                <i class="bi bi-graph-up fs-1 mb-2 opacity-25"></i>
                <p class="small">Insufficient data for revenue trend analysis.</p>
            </div>
        @else
            <div style="height: 300px;">
                <canvas id="revenueChart"></canvas>
            </div>
        @endif
    </div>
</div>

<script>
    const ctx = document.getElementById('revenueChart')?.getContext('2d');
    if (ctx) {
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(47, 168, 208, 0.2)');
        gradient.addColorStop(1, 'rgba(47, 168, 208, 0)');

        const formatCurrency = (val) => {
            if (val >= 1000000) return `₱${(val/1000000).toFixed(1)}M`;
            if (val >= 1000) return `₱${(val/1000).toFixed(1)}K`;
            return `₱${val.toLocaleString()}`;
        };

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!},
                datasets: [
                    {
                        label: 'Daily Revenue',
                        data: {!! json_encode($dataPoints) !!},
                        borderColor: '#2fa8d0',
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 0,
                        pointHoverRadius: 6
                    },
                    {
                        label: '7-Day MA',
                        data: {!! json_encode($movingAverage) !!},
                        borderColor: '#94a3b8',
                        borderDash: [6, 4],
                        borderWidth: 2,
                        pointRadius: 0,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: (context) => `${context.dataset.label}: ${formatCurrency(context.raw)}`
                        }
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { callback: (val) => formatCurrency(val), color: '#64748b' } 
                    },
                    x: { grid: { display: false }, ticks: { color: '#64748b' } }
                }
            }
        });
    }
</script>