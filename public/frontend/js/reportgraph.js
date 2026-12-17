// Get chart context
const ctx = document.getElementById('reportChart');

if (ctx && window.chartData) {
    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: window.chartData.labels,
            datasets: window.chartData.datasets.map(ds => ({
                ...ds,
                maxBarThickness: 50, // ✅ Prevents bar from being too wide
                barPercentage: 0.6,  // ✅ Adjusts bar width inside each category
                categoryPercentage: 0.5 // ✅ Adds spacing between categories
            }))
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        font: { size: 14 }
                    }
                },
                title: {
                    display: false
                }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: window.chartData.titleText,
                        font: {
                            size: 14,
                            weight: 'bold',
                            family: 'Arial, sans-serif'
                        }
                    },
                    grid: {
                        display: false
                    }
                },
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: window.chartData.textdata,
                        font: {
                            size: 14,
                            weight: 'bold',
                            family: 'Arial, sans-serif'
                        },
                        padding: { top: 10 }
                    },
                    suggestedMax: 100,
                    grid: {
                        color: '#eee'
                    }
                }
            }
        }
    });
}

// Function to toggle filters based on report type
function toggleFilters(value) {
    const filters = document.getElementById('classSubjectFilters');
    if (!filters) return;
    
    if (value === 'test_report') {
        filters.classList.add('d-none');
        filters.classList.remove('d-flex');
    } else {
        filters.classList.remove('d-none');
        filters.classList.add('d-flex');
    }
}

// Wait until DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    const reportType = document.getElementById('report_type');
    if (reportType) toggleFilters(reportType.value);
});
