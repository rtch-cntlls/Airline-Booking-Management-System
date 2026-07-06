<div class="card border-0 rounded-4 shadow-sm bg-white mb-4">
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
        <div style="height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    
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
                    backgroundColor: 'rgba(47, 168, 208, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2
                },
                {
                    label: '7-Day Moving Avg',
                    data: {!! json_encode($movingAverage) !!},
                    borderColor: '#94a3b8',
                    borderDash: [5, 5],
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
                    callbacks: { label: (context) => `${context.dataset.label}: ${formatCurrency(context.raw)}` }
                }
            },
            scales: {
                y: { ticks: { callback: (val) => formatCurrency(val) }, grid: { color: '#f8fafc' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>