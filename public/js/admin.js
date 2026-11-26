/* CarRent — graphiques du tableau de bord administrateur */
(() => {
    'use strict';

    const dataNode = document.getElementById('dashboard-data');
    if (!dataNode || typeof window.Chart === 'undefined') {
        return;
    }

    const data = JSON.parse(dataNode.textContent);
    const orange = '#ef5b0c';
    const orangeSoft = 'rgba(239, 91, 12, 0.16)';
    const navy = '#0b1220';
    const palette = ['#ef5b0c', '#1d4ed8', '#0e7490', '#7c3aed', '#0f9d58', '#f2b705'];

    Chart.defaults.font.family = '"Segoe UI", system-ui, sans-serif';
    Chart.defaults.color = '#64748b';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.plugins.legend.labels.boxWidth = 8;

    const gridOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: navy,
                padding: 12,
                cornerRadius: 10,
                displayColors: false,
            },
        },
        scales: {
            x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(226, 232, 240, 0.7)', drawBorder: false },
                ticks: { padding: 8 },
            },
        },
    };

    const revenueCanvas = document.getElementById('revenueChart');
    if (revenueCanvas) {
        const context = revenueCanvas.getContext('2d');
        const gradient = context.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(239, 91, 12, 0.32)');
        gradient.addColorStop(1, 'rgba(239, 91, 12, 0.01)');

        new Chart(context, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Revenus',
                    data: data.revenue,
                    borderColor: orange,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.38,
                    borderWidth: 2.5,
                    pointRadius: 0,
                    pointHoverRadius: 5,
                    pointHoverBackgroundColor: orange,
                }],
            },
            options: {
                ...gridOptions,
                plugins: {
                    ...gridOptions.plugins,
                    tooltip: {
                        ...gridOptions.plugins.tooltip,
                        callbacks: {
                            label: (context) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'TND', minimumFractionDigits: 3 }).format(context.parsed.y),
                        },
                    },
                },
                scales: {
                    ...gridOptions.scales,
                    y: {
                        ...gridOptions.scales.y,
                        ticks: {
                            callback: (value) => new Intl.NumberFormat('fr-FR', { notation: 'compact' }).format(value) + ' TND',
                        },
                    },
                },
            },
        });
    }

    const bookingsCanvas = document.getElementById('bookingsChart');
    if (bookingsCanvas) {
        new Chart(bookingsCanvas, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Réservations',
                    data: data.bookings,
                    backgroundColor: 'rgba(29, 78, 216, 0.75)',
                    hoverBackgroundColor: '#1d4ed8',
                    borderRadius: 7,
                    maxBarThickness: 26,
                }],
            },
            options: {
                ...gridOptions,
                plugins: { ...gridOptions.plugins, tooltip: { ...gridOptions.plugins.tooltip } },
            },
        });
    }

    const categoriesCanvas = document.getElementById('categoriesChart');
    if (categoriesCanvas) {
        new Chart(categoriesCanvas, {
            type: 'doughnut',
            data: {
                labels: data.categoryLabels,
                datasets: [{
                    data: data.categoryValues,
                    backgroundColor: palette,
                    borderWidth: 0,
                    hoverOffset: 8,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 14, font: { size: 11 } } },
                    tooltip: { backgroundColor: navy, padding: 12, cornerRadius: 10 },
                },
            },
        });
    }

    const statusesCanvas = document.getElementById('statusesChart');
    if (statusesCanvas) {
        new Chart(statusesCanvas, {
            type: 'polarArea',
            data: {
                labels: data.statusLabels,
                datasets: [{
                    data: data.statusValues,
                    backgroundColor: ['#f2b705', '#1d4ed8', '#0e7490', '#0f9d58', '#b42318'],
                    borderWidth: 0,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { padding: 12, font: { size: 11 } } },
                    tooltip: { backgroundColor: navy, padding: 12, cornerRadius: 10 },
                },
                scales: { r: { grid: { color: 'rgba(226, 232, 240, 0.7)' }, ticks: { display: false } } },
            },
        });
    }
})();
