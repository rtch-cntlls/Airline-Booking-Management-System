(() => {
    const canvas = document.getElementById('revenueChart');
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
    const values = parseJsonAttr('data-values', []).map((n) => Number(n) || 0);
    const movingAverage = parseJsonAttr('data-moving-average', []).map((n) => Number(n) || 0);

    if (!values.length) return;

    const formatCurrency = (val) => {
        const abs = Math.abs(Number(val) || 0);
        if (abs >= 1_000_000) return `₱${(val / 1_000_000).toFixed(1)}M`;
        if (abs >= 1_000) return `₱${(val / 1_000).toFixed(1)}K`;
        return `₱${Number(val || 0).toLocaleString('en-PH', { maximumFractionDigits: 0 })}`;
    };

    const areaGradient = ctx.createLinearGradient(0, 0, 0, 300);
    areaGradient.addColorStop(0, 'rgba(29, 78, 216, 0.16)');
    areaGradient.addColorStop(1, 'rgba(29, 78, 216, 0.0)');

    const crosshairPlugin = {
        id: 'revenueCrosshair',
        afterDatasetsDraw(chart) {
            const active = chart.getActiveElements();
            if (!active || !active.length) return;

            const { ctx: c, chartArea } = chart;
            const x = active[0].element.x;

            c.save();
            c.beginPath();
            c.setLineDash([3, 3]);
            c.lineWidth = 1;
            c.strokeStyle = 'rgba(100, 116, 139, 0.45)';
            c.moveTo(x, chartArea.top);
            c.lineTo(x, chartArea.bottom);
            c.stroke();
            c.restore();
        },
    };

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Daily Revenue',
                    data: values,
                    borderColor: '#1d4ed8',
                    backgroundColor: areaGradient,
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2.25,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: '#1d4ed8',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                },
                {
                    label: '7-Day MA',
                    data: movingAverage,
                    borderColor: '#64748b',
                    borderDash: [5, 4],
                    borderWidth: 1.75,
                    fill: false,
                    tension: 0.3,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                    pointHoverBackgroundColor: '#64748b',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 1.5,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#e2e8f0',
                    padding: 10,
                    cornerRadius: 6,
                    displayColors: true,
                    boxWidth: 8,
                    boxHeight: 8,
                    usePointStyle: true,
                    callbacks: {
                        label: (context) => {
                            const current = Number(context.parsed.y) || 0;
                            const baseLine = `${context.dataset.label}: ${formatCurrency(current)}`;

                            if (context.datasetIndex === 0 && context.dataIndex > 0) {
                                const prev = values[context.dataIndex - 1] || 0;
                                if (prev > 0) {
                                    const delta = ((current - prev) / prev) * 100;
                                    const sign = delta >= 0 ? '+' : '';
                                    return `${baseLine} (${sign}${delta.toFixed(1)}% vs prev)`;
                                }
                            }
                            return baseLine;
                        },
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        maxTicksLimit: 5,
                        color: '#64748b',
                        font: { family: 'ui-monospace, SFMono-Regular, Menlo, monospace', size: 11 },
                        callback: (val) => formatCurrency(val),
                    },
                },
                x: {
                    border: { display: false },
                    grid: { display: false },
                    ticks: {
                        maxTicksLimit: 8,
                        maxRotation: 0,
                        color: '#64748b',
                        font: { size: 11 },
                    },
                },
            },
        },
        plugins: [crosshairPlugin],
    });

    const card = canvas.closest('.card');
    card?.querySelectorAll('[data-series-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = Number(btn.getAttribute('data-series-toggle'));
            const meta = chart.getDatasetMeta(idx);
            const nextHidden = !(meta.hidden ?? !chart.isDatasetVisible(idx));
            meta.hidden = nextHidden;

            const isVisible = !nextHidden;
            btn.classList.toggle('active', isVisible);
            btn.setAttribute('aria-pressed', String(isVisible));
            chart.update();
        });
    });
})();
