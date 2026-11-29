import Chart from 'chart.js/auto';

export default (data) => ({
    chart: null,
    observer: null,

    init() {
        const labels = data.map((item) => item.label);
        const created = data.map((item) => item.created);
        const closed = data.map((item) => item.closed);
        const isDark = () => document.documentElement.classList.contains('dark');
        const tickColor = () => (isDark() ? '#94a3b8' : '#64748b');
        const gridColor = () => (isDark() ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.7)');

        this.chart = new Chart(this.$refs.canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Tickets Created',
                        data: created,
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false,
                        pointBackgroundColor: '#f59e0b',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                    {
                        label: 'Tickets Closed',
                        data: closed,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 2.5,
                        tension: 0.35,
                        fill: false,
                        pointBackgroundColor: '#10b981',
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor() },
                        ticks: { precision: 0, color: tickColor() },
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: tickColor() },
                    },
                },
            },
        });

        this.observer = new MutationObserver(() => {
            if (!this.chart) return;
            this.chart.options.scales.y.grid.color = gridColor();
            this.chart.options.scales.y.ticks.color = tickColor();
            this.chart.options.scales.x.ticks.color = tickColor();
            this.chart.update('none');
        });

        this.observer.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class'],
        });
    },

    destroy() {
        if (this.observer) this.observer.disconnect();
        if (this.chart) this.chart.destroy();
    },
});
