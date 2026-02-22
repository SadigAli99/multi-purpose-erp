/**
 * Charts.js - Dashboard Charts (Chart.js)
 */

function initCharts() {
    initLineChart();
    initPieChart();
}

/* =========================
   LINE CHART
========================= */
function initLineChart() {
    const ctx = document.getElementById('lineChart');
    if (!ctx || typeof Chart === 'undefined') return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Yan', 'Fev', 'Mar', 'Apr', 'May', 'İyn', 'İyl', 'Avq', 'Sen', 'Okt', 'Noy', 'Dek'],
            datasets: [{
                label: 'Sifarişlər',
                data: [12, 19, 8, 15, 22, 18, 25, 20, 30, 28, 35, 40],
                borderColor: '#6b4eff',
                backgroundColor: 'rgba(107, 78, 255, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#6b4eff',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    align: 'end',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#2e2e3a',
                    titleFont: { size: 13 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { size: 11 },
                        color: '#7a7a9d'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#e6e6ef'
                    },
                    ticks: {
                        font: { size: 11 },
                        color: '#7a7a9d'
                    }
                }
            }
        }
    });
}

/* =========================
   PIE CHART
========================= */
function initPieChart() {
    const ctx = document.getElementById('pieChart');
    if (!ctx || typeof Chart === 'undefined') return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Elektronika', 'Geyim', 'Digər'],
            datasets: [{
                data: [45, 30, 25],
                backgroundColor: [
                    '#6b4eff',
                    '#8f7bff',
                    '#e6e6ef'
                ],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    display: true,
                    position: 'right',
                    labels: {
                        usePointStyle: true,
                        padding: 16,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: '#2e2e3a',
                    titleFont: { size: 13 },
                    bodyFont: { size: 12 },
                    padding: 12,
                    cornerRadius: 8
                }
            }
        }
    });
}

// Export
window.initCharts = initCharts;
