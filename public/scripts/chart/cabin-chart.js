(() => {
    const canvas = document.getElementById('cabinDonutChart');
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

    const labels = parseJsonAttr('data-labels', ['First', 'Business', 'Economy']);
    const values = parseJsonAttr('data-values', []).map((n) => Number(n) || 0);
    const totalLabel = canvas.getAttribute('data-total-label') || '₱0';
    const hasData = values.some((v) => v > 0);

    const palette = ['#1d4ed8', '#334155', '#94a3b8'];

    const centerTextPlugin = {
        id: 'cabinCenterText',
        afterDraw(chart) {
            const { ctx: c, chartArea } = chart;
            if (!chartArea) return;

            const centerX = (chartArea.left + chartArea.right) / 2;
            const centerY = (chartArea.top + chartArea.bottom) / 2;

            c.save();
            c.textAlign = 'center';
            c.textBaseline = 'middle';

            c.fillStyle = '#64748b';
            c.font = '600 10px Inter, -apple-system, sans-serif';
            c.fillText('TOTAL YIELD', centerX, centerY - 11);

            c.fillStyle = '#0f172a';
            c.font = '600 15px Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif';
            c.fillText(totalLabel, centerX, centerY + 9);
            c.restore();
        },
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [
                {
                    data: hasData ? values : [1, 1, 1],
                    backgroundColor: hasData ? palette : ['#e2e8f0', '#e2e8f0', '#e2e8f0'],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: hasData ? 6 : 0,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '76%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    enabled: hasData,
                    backgroundColor: '#0f172a',
                    titleColor: '#f8fafc',
                    bodyColor: '#e2e8f0',
                    padding: 10,
                    cornerRadius: 6,
                    displayColors: true,
                    callbacks: {
                        label: (context) => {
                            const raw = Number(context.parsed) || 0;
                            const sum = values.reduce((acc, v) => acc + v, 0);
                            const pct = sum > 0 ? ((raw / sum) * 100).toFixed(1) : '0.0';
                            return ` ${context.label}: ₱${raw.toLocaleString('en-PH', { maximumFractionDigits: 0 })} (${pct}%)`;
                        },
                    },
                },
            },
        },
        plugins: [centerTextPlugin],
    });
})();
