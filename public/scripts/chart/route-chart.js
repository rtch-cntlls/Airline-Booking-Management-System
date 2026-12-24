(() => {
    const canvas = document.getElementById('routeBarChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const ctx = canvas.getContext('2d');
    if (!ctx) return;

    const parseJsonAttr = (attr, fallback) => {
        try {
            const raw = canvas.getAttribute(attr);
            return raw ? JSON.parse(raw) : fallback;
        } catch {
            return fallback;
        }
    };

    const labels = parseJsonAttr('data-labels', []);
    const revenueData = parseJsonAttr('data-revenue', []).map((n) => Number(n) || 0);
    const yieldData = parseJsonAttr('data-yield', []).map((n) => Number(n) || 0);

    if (!labels.length) return;

    const formatPeso = (val, decimals = 0) => {
        const num = Number(val) || 0;
        const abs = Math.abs(num);
        if (decimals === 0 && abs >= 1_000_000) return `₱${(num / 1_000_000).toFixed(1)}M`;
        if (decimals === 0 && abs >= 1_000) return `₱${(num / 1_000).toFixed(1)}K`;
        return `₱${num.toLocaleString('en-PH', {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        })}`;
    };

    let activeMetric = 'revenue';

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Revenue',
                    data: revenueData,
                    backgroundColor: '#1d4ed8',
                    hoverBackgroundColor: '#1e40af',
                    borderRadius: 4,
                    maxBarThickness: 22,
                },
            ],
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 450, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#e2e8f0',
                    padding: 10,
                    cornerRadius: 6,
                    displayColors: false,
                    callbacks: {
                        label: (context) => {
                            const raw = Number(context.parsed.x) || 0;
                            return activeMetric === 'yield'
                                ? `Yield / nm: ${formatPeso(raw, 2)}`
                                : `Revenue: ${formatPeso(raw, 0)}`;
                        },
                    },
                },
            },
            scales: {
                x: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        maxTicksLimit: 5,
                        color: '#64748b',
                        font: { size: 11 },
                        callback: (val) => (activeMetric === 'yield' ? formatPeso(val, 1) : formatPeso(val, 0)),
                    },
                },
                y: {
                    border: { display: false },
                    grid: { display: false },
                    ticks: {
                        color: '#0f172a',
                        font: { weight: '600', size: 11.5 },
                    },
                },
            },
        },
    });

    const card = canvas.closest('.card');
    card?.querySelectorAll('[data-route-metric]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const metric = btn.getAttribute('data-route-metric');
            if (!metric || metric === activeMetric) return;

            activeMetric = metric;
            const isYield = metric === 'yield';

            chart.data.datasets[0].label = isYield ? 'Yield / nm' : 'Revenue';
            chart.data.datasets[0].data = isYield ? yieldData : revenueData;
            chart.data.datasets[0].backgroundColor = isYield ? '#334155' : '#1d4ed8';
            chart.data.datasets[0].hoverBackgroundColor = isYield ? '#1e293b' : '#1e40af';
            chart.update();

            card.querySelectorAll('[data-route-metric]').forEach((el) => {
                const selected = el === btn;
                el.classList.toggle('active', selected);
                el.setAttribute('aria-pressed', String(selected));
            });
        });
    });
})();
