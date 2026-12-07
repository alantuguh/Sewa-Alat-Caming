import Chart from 'chart.js/auto';

const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const palette = () => {
    const dark = document.documentElement.classList.contains('dark');
    return {
        text: dark ? '#CFE3E6' : '#244D61',
        grid: dark ? 'rgba(255, 255, 255, .08)' : 'rgba(11, 31, 42, .08)',
        fill: dark ? 'rgba(56, 189, 248, .18)' : 'rgba(14, 165, 233, .14)',
        series: ['#1F7A4D', '#0EA5E9', '#F59E0B', '#4E8FA9', '#FB923C', '#38BDF8'],
    };
};

const instances = new Map();

function buildDatasets(type, config, colors) {
    if (type === 'doughnut' || type === 'pie' || type === 'polarArea') {
        return [{
            data: config.data ?? [],
            backgroundColor: config.colors ?? colors.series,
            borderWidth: 0,
            hoverOffset: 12,
        }];
    }

    if (type === 'line') {
        return [{
            label: config.label ?? '',
            data: config.data ?? [],
            borderColor: config.borderColor ?? '#0EA5E9',
            backgroundColor: colors.fill,
            fill: true,
            tension: .4,
            borderWidth: 3,
            pointBackgroundColor: config.borderColor ?? '#0EA5E9',
            pointBorderColor: document.documentElement.classList.contains('dark') ? '#0B1F2A' : '#FFFFFF',
            pointBorderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
        }];
    }

    return [{
        label: config.label ?? '',
        data: config.data ?? [],
        backgroundColor: config.color ?? '#1F7A4D',
        hoverBackgroundColor: '#14532D',
        borderRadius: 10,
        borderSkipped: false,
        maxBarThickness: 38,
    }];
}

function create(canvas) {
    const root = canvas.closest('[data-chart-root]');
    if (!root) return;

    const script = root.querySelector('[data-chart-config]');
    if (!script) return;

    let config;
    try {
        config = JSON.parse(script.textContent);
    } catch (_) {
        return;
    }

    const type = canvas.dataset.chart || 'bar';
    const colors = palette();
    const circular = type === 'doughnut' || type === 'pie' || type === 'polarArea';

    const chart = new Chart(canvas, {
        type,
        data: {
            labels: config.labels ?? [],
            datasets: buildDatasets(type, config, colors),
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: reducedMotion() ? false : { duration: 700, easing: 'easeOutQuart' },
            cutout: circular ? '68%' : undefined,
            plugins: {
                legend: {
                    display: circular,
                    position: 'bottom',
                    labels: {
                        color: colors.text,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        padding: 16,
                        font: { family: 'Inter, sans-serif', size: 12, weight: 600 },
                    },
                },
                tooltip: {
                    backgroundColor: '#0B1F2A',
                    titleColor: '#E8F1F2',
                    bodyColor: '#CFE3E6',
                    padding: 10,
                    cornerRadius: 10,
                    displayColors: false,
                },
            },
            scales: circular ? {} : {
                x: {
                    grid: { display: false },
                    border: { display: false },
                    ticks: { color: colors.text, font: { family: 'Inter, sans-serif', size: 11, weight: 600 } },
                },
                y: {
                    beginAtZero: true,
                    grid: { color: colors.grid },
                    border: { display: false },
                    ticks: {
                        color: colors.text,
                        precision: 0,
                        font: { family: 'Inter, sans-serif', size: 11, weight: 600 },
                        callback: config.format === 'currency'
                            ? (value) => 'Rp' + Number(value).toLocaleString('id-ID')
                            : undefined,
                    },
                },
            },
        },
    });

    instances.set(canvas, chart);
}

function destroyAll() {
    instances.forEach((chart) => chart.destroy());
    instances.clear();
}

function initAll() {
    document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
        if (!instances.has(canvas)) {
            create(canvas);
        }
    });
}

function refresh() {
    destroyAll();
    initAll();
}

document.addEventListener('DOMContentLoaded', initAll);
document.addEventListener('tendaku:theme-change', refresh);

window.TendaCharts = { initAll, refresh };
