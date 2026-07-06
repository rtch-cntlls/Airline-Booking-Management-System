<div class="card border-0 rounded-4 shadow-sm bg-white mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold text-dark mb-0">High-Performance Sector Audit</h6>
            <span class="badge bg-light text-muted border">Top 5 by Revenue</span>
        </div>
        <div style="height: 300px;">
            <canvas id="routeBarChart"></canvas>
        </div>
    </div>
</div>

<script>
    const barCtx = document.getElementById('routeBarChart').getContext('2d');
    new Chart(barCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($routeLabels) !!},
            datasets: [{
                label: 'Gross Revenue (PHP)',
                data: {!! json_encode($routeValues) !!},
                backgroundColor: '#2fa8d0',
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = ' Revenue: ₱' + context.raw.toLocaleString();
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: { 
                    grid: { display: false },
                    ticks: { callback: value => '₱' + (value/1000) + 'K' }
                },
                y: { grid: { display: false } }
            }
        }
    });
</script>