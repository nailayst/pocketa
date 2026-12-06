
import Chart from 'chart.js/auto';

const rupiah = (value) => {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(value);
};

const compactNumber = (value) => {
    return new Intl.NumberFormat('id-ID', {
        notation: 'compact',
        maximumFractionDigits: 1,
    }).format(value);
};

export function initializeDashboardCharts() {
    const dataElement = document.getElementById('dashboard-chart-data');

    if (!dataElement) {
        return;
    }

    let data;

    try {
        data = JSON.parse(dataElement.textContent);
    } catch (error) {
        console.error('Unable to read dashboard chart data.', error);
        return;
    }

    Chart.defaults.font.family =
        'Inter, ui-sans-serif, system-ui, sans-serif';

    Chart.defaults.color = '#64748B';

    // Cash Flow Chart
    const cashFlowCanvas = document.getElementById('cashFlowChart');

    if (cashFlowCanvas) {
        Chart.getChart(cashFlowCanvas)?.destroy();

        new Chart(cashFlowCanvas, {
            type: 'bar',

            data: {
                labels: data.cashFlow.labels,

                datasets: [
                    {
                        label: 'Income',
                        data: data.cashFlow.income,
                        backgroundColor: '#16A34A',
                        borderRadius: 6,
                        maxBarThickness: 32,
                        borderSkipped: false,
                    },
                    {
                        label: 'Expense',
                        data: data.cashFlow.expense,
                        backgroundColor: '#DC2626',
                        borderRadius: 6,
                        maxBarThickness: 32,
                        borderSkipped: false,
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
                    legend: {
                        position: 'top',
                        align: 'start',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            padding: 20,
                            boxWidth: 10,
                        },
                    },

                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 12,
                        cornerRadius: 10,

                        callbacks: {
                            label: (context) => {
                                return `${context.dataset.label}: ${rupiah(
                                    context.parsed.y
                                )}`;
                            },
                        },
                    },
                },

                scales: {
                    x: {
                        grid: {
                            display: false,
                        },

                        border: {
                            display: false,
                        },

                        ticks: {
                            maxRotation: 0,
                            autoSkip: true,
                        },
                    },

                    y: {
                        beginAtZero: true,

                        border: {
                            display: false,
                        },

                        grid: {
                            color: '#F1F5F9',
                        },

                        ticks: {
                            precision: 0,

                            callback: (value) => {
                                return compactNumber(value);
                            },
                        },
                    },
                },
            },
        });
    }

    // Expense Breakdown Chart
    const expenseCanvas = document.getElementById(
        'expenseBreakdownChart'
    );

    if (
        expenseCanvas &&
        data.expenseBreakdown.amounts.length > 0
    ) {
        Chart.getChart(expenseCanvas)?.destroy();

        const totalExpense = data.expenseBreakdown.amounts.reduce(
            (total, amount) => total + Number(amount),
            0
        );

        new Chart(expenseCanvas, {
            type: 'doughnut',

            data: {
                labels: data.expenseBreakdown.labels,

                datasets: [
                    {
                        data: data.expenseBreakdown.amounts,

                        backgroundColor:
                            data.expenseBreakdown.colors,

                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                        hoverOffset: 6,
                    },
                ],
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '76%',

                layout: {
                    padding: 8,
                },

                plugins: {
                    legend: {
                        display: false,
                    },

                    tooltip: {
                        backgroundColor: '#1E293B',
                        padding: 12,
                        cornerRadius: 10,

                        callbacks: {
                            label: (context) => {
                                const amount = Number(context.raw);

                                const percentage = totalExpense > 0
                                    ? (amount / totalExpense) * 100
                                    : 0;

                                return [
                                    rupiah(amount),
                                    `${percentage.toFixed(1)}% of expenses`,
                                ];
                            },
                        },
                    },
                },
            },
        });
    }
}
