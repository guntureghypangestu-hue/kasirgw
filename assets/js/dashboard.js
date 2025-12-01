document.addEventListener('DOMContentLoaded', () => {
    const todaySalesEl = document.getElementById('today-sales');
    const monthTransactionsEl = document.getElementById('month-transactions');
    const bestSellerEl = document.getElementById('best-seller');
    const ctx = document.getElementById('salesChart').getContext('2d');

    async function loadDashboardData() {
        try {
            const response = await fetch('../api/get_dashboard_data.php');
            const result = await response.json();

            if (result.success) {
                const data = result.data;

                // Update KPI Cards dengan animasi fade-in
                todaySalesEl.style.opacity = '0';
                monthTransactionsEl.style.opacity = '0';
                bestSellerEl.style.opacity = '0';

                setTimeout(() => {
                    todaySalesEl.textContent = `Rp ${parseInt(data.today_sales).toLocaleString('id-ID')}`;
                    monthTransactionsEl.textContent = data.month_transactions;
                    bestSellerEl.textContent = data.best_seller;
                    
                    todaySalesEl.style.transition = 'opacity 0.5s';
                    monthTransactionsEl.style.transition = 'opacity 0.5s';
                    bestSellerEl.style.transition = 'opacity 0.5s';
                    
                    todaySalesEl.style.opacity = '1';
                    monthTransactionsEl.style.opacity = '1';
                    bestSellerEl.style.opacity = '1';
                }, 300);

                // Siapkan data untuk Chart.js
                const chartLabels = data.chart_data.map(item => {
                    const date = new Date(item.month + '-01');
                    return date.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
                });
                const chartValues = data.chart_data.map(item => item.total);

              // ... (kode sebelumnya tetap sama) ...

// Render Grafik dengan Tipe BAR dan Gaya Baru
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: chartValues,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 2,
            borderRadius: 5,
            borderSkipped: false,
            hoverBackgroundColor: 'rgba(54, 162, 235, 0.8)',
            hoverBorderColor: 'rgba(54, 162, 235, 1)',
            
            // TAMBAHKAN INI: Beri jeda untuk setiap batang
            // Ini akan membuat animasi muncul satu per satu
            barPercentage: 0.6, // Mulai dari 60% tinggi
            animation: {
                duration: 1500, // Durasi animasi per batang
                easing: 'easeOutBounce', // Efek memantul
                delay: (context) => {
                    // Jeda berdasarkan index data (urutan batang)
                    let delay = 0;
                    if (context.type === 'data') {
                        delay = context.dataIndex * 150; // Jeda 150ms per batang
                    }
                    return delay;
                },
            }
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false,
                },
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    },
                    font: {
                        size: 12
                    },
                    padding: 10
                }
            },
            x: {
                grid: {
                    display: false,
                },
                ticks: {
                    font: {
                        size: 12
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleFont: { size: 14 },
                bodyFont: { size: 13 },
                padding: 12,
                cornerRadius: 6,
                displayColors: false,
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        if (context.parsed.y !== null) {
                            label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                        return label;
                    }
                }
            }
        }
    }
});

// ... (kode setelahnya tetap sama) ...

            } else {
                console.error('Gagal memuat data dashboard:', result.message);
            }
        } catch (error) {
            console.error('Error fetching dashboard data:', error);
        }
    }

    loadDashboardData();
});