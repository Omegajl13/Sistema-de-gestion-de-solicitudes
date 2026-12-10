import {
    Chart, BarController, BarElement, DoughnutController, ArcElement,
    CategoryScale, LinearScale, Tooltip, Legend,
} from 'chart.js';

Chart.register(
    BarController, BarElement, DoughnutController, ArcElement,
    CategoryScale, LinearScale, Tooltip, Legend,
);

// Los datos llegan en atributos data-* (ya escapados por Blade), sin scripts en línea
const read = (el) => ({
    labels: JSON.parse(el.dataset.labels),
    values: JSON.parse(el.dataset.values),
});

const base = { responsive: true, maintainAspectRatio: false };
const intAxis = { beginAtZero: true, ticks: { precision: 0 } };

const statusEl = document.getElementById('chart-status');
if (statusEl) {
    const d = read(statusEl);
    new Chart(statusEl, {
        type: 'doughnut',
        data: {
            labels: d.labels,
            datasets: [{ data: d.values, backgroundColor: ['#3b82f6', '#f59e0b', '#22c55e', '#ef4444'] }],
        },
        options: { ...base, plugins: { legend: { position: 'bottom' } } },
    });
}

const categoryEl = document.getElementById('chart-category');
if (categoryEl) {
    const d = read(categoryEl);
    new Chart(categoryEl, {
        type: 'bar',
        data: { labels: d.labels, datasets: [{ label: 'Solicitudes', data: d.values, backgroundColor: '#6366f1' }] },
        options: { ...base, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: intAxis } },
    });
}

const monthEl = document.getElementById('chart-month');
if (monthEl) {
    const d = read(monthEl);
    new Chart(monthEl, {
        type: 'bar',
        data: { labels: d.labels, datasets: [{ label: 'Solicitudes', data: d.values, backgroundColor: '#6366f1' }] },
        options: { ...base, plugins: { legend: { display: false } }, scales: { y: intAxis } },
    });
}