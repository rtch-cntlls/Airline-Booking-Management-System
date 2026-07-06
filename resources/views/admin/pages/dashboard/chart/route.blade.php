<div class="card border-0 rounded-2 shadow-sm bg-white mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h6 class="fw-bold text-dark mb-0">High-Performance Sector Audit</h6>
                <p class="text-muted small mb-0">Comparative revenue & yield efficiency index</p>
            </div>
            <span class="badge bg-primary-subtle text-primary border rounded-pill">Top 5 Corridors</span>
        </div>

        @if($routeLabels->isEmpty())
            <div class="d-flex flex-column align-items-center justify-content-center text-muted" style="height: 230px;">
                <i class="bi bi-bar-chart-line fs-1 mb-2 opacity-50"></i>
                <p class="small">No active route telemetry available for visualization.</p>
            </div>
        @else
            <div style="height: 300px;">
                <canvas id="routeBarChart"></canvas>
            </div>
        @endif
    </div>
</div>

<script>
    const barCtx = document.getElementById('routeBarChart')?.getContext('2d');
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($routeLabels) !!},
                datasets: [{
                    label: 'Revenue',
                    data: {!! json_encode($routeValues) !!},
                    backgroundColor: '#2fa8d0',
                    borderRadius: 6,
                    barThickness: 24
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 1500, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label: (ctx) => ` Revenue: ₱${Number(ctx.raw).toLocaleString()}`
                        }
                    }
                },
                scales: {
                    x: { 
                        grid: { color: '#f1f5f9', drawBorder: false },
                        ticks: { callback: v => '₱' + (v/1000) + 'K', color: '#64748b' }
                    },
                    y: { 
                        grid: { display: false },
                        ticks: { color: '#475569', font: { weight: '600' } }
                    }
                }
            }
        });
    }
</script>