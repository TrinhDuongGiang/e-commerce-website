@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
        gap: 20px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: transform 0.3s ease;
        overflow: hidden;
        min-width: 0;
    }

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        min-width: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .stat-icon svg {
        width: 24px;
        height: 24px;
    }

    .icon-orders { background: #E3F2FD; color: #2196F3; }
    .icon-users { background: #E8F5E9; color: #4CAF50; }
    .icon-revenue { background: #F2F4FD; color: #526FCB; }
    .icon-products { background: #F3E5F5; color: #9C27B0; }
    .icon-refunds { background: #F1F5F9; color: #475569; }
    .icon-cost { background: #FFF3E0; color: #EF8C22; }
    .icon-commission { background: #E0F2F1; color: #00897B; }
    .icon-profit { background: #E8F5E9; color: #2E9D50; }
    .icon-fee { background: #FCE4EC; color: #D81B60; }
    .icon-coupon { background: #FFF8E1; color: #D49B00; }

    .stat-info {
        min-width: 0;
        flex: 1;
    }

    .stat-info h3 {
        font-size: clamp(17px, 2vw, 25px);
        color: #1a1a1a;
        margin-bottom: 4px;
        overflow-wrap: anywhere;
        line-height: 1.25;
        font-weight: 700;
    }

    .stat-info p {
        font-size: 13px;
        color: #888;
        font-weight: 500;
        margin: 0;
    }

    .stat-info small {
        display: block;
        color: #999;
        font-size: 11px;
        margin-top: 4px;
    }

    .section-title {
        font-size: 19px;
        font-weight: 700;
        color: #252525;
        margin: 5px 0 18px;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-top: 30px;
    }

    .chart-container {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        border: 1px solid #f0f0f0;
        min-width: 0;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .chart-header h2 {
        font-size: 18px;
        color: #1a1a1a;
        font-weight: 600;
        margin: 0;
    }

    .time-selector {
        display: flex;
        gap: 5px;
        background: #f8f9fa;
        padding: 4px;
        border-radius: 10px;
    }

    .time-btn {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #666;
        cursor: pointer;
        transition: all 0.2s;
        border: none;
        background: transparent;
    }

    .time-btn.active {
        background: white;
        color: #526FCB;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .chart-canvas-wrapper {
        position: relative;
        height: 350px;
        width: 100%;
    }

    @media (max-width: 1024px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .chart-container {
            padding: 18px;
        }

        .chart-canvas-wrapper {
            height: 280px;
        }
    }
</style>
@endsection

@section('content')

<h2 class="section-title">Store Overview</h2>

<div class="stats-grid">

    {{-- Total Orders --}}
    <div class="stat-card">
        <div class="stat-icon icon-orders">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <path d="M16 10a4 4 0 0 1-8 0"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($totalOrders) }}</h3>
            <p>Total Orders</p>
        </div>
    </div>

    {{-- Total Users --}}
    <!-- <div class="stat-card">
        <div class="stat-icon icon-users">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($totalUsers) }}</h3>
            <p>Total Users</p>
        </div>
    </div> -->

    {{-- Seller Revenue --}}
    <div class="stat-card">
        <div class="stat-icon icon-revenue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="1" x2="12" y2="23"></line>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalRevenue, 2) }}</h3>
            <p>Seller Revenue</p>
            <small>Revenue from your products</small>
        </div>
    </div>

    {{-- Seller Products --}}
    <!-- <div class="stat-card">
        <div class="stat-icon icon-products">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4a2 2 0 0 0 1-1.73z"></path>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                <line x1="12" y1="22.08" x2="12" y2="12"></line>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($totalProducts) }}</h3>
            <p>Seller Products</p>
        </div>
    </div> -->

    {{-- Seller Cost --}}
    <div class="stat-card">
        <div class="stat-icon icon-cost">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                <path d="M7 8h10M7 12h6M7 16h4"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalCost, 2) }}</h3>
            <p>Total Cost</p>
            <small>Cost of your products sold</small>
        </div>
    </div>

    {{-- Seller Commission --}}
    <div class="stat-card">
        <div class="stat-icon icon-commission">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M16 8h-5a2 2 0 1 0 0 4h2a2 2 0 1 1 0 4H8"></path>
                <path d="M12 6v2m0 8v2"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalCommission, 2) }}</h3>
            <p>Platform Commission</p>
            <small>10% of Seller net revenue</small>
        </div>
    </div>

    {{-- Seller Profit --}}
    <div class="stat-card">
        <div class="stat-icon icon-profit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3v18h18"></path>
                <path d="m19 9-5 5-4-4-5 5"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalProfit, 2) }}</h3>
            <p>Net Profit</p>
            <small>Revenue − Cost − Commission − Fee</small>
        </div>
    </div>

    {{-- Payment Fee --}}
    <!-- <div class="stat-card">
        <div class="stat-icon icon-fee">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                <path d="M2 10h20"></path>
                <path d="M6 15h4"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalPaymentFee, 2) }}</h3>
            <p>Payment Fee</p>
            <small>Allocated actual Stripe fees</small>
        </div>
    </div> -->

    {{-- Coupon --}}
    <!-- <div class="stat-card">
        <div class="stat-icon icon-coupon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M20 12V4H4v16h16v-8"></path>
                <path d="M4 12h16"></path>
                <path d="M9 8h.01M15 16h.01"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalCouponDiscount, 2) }}</h3>
            <p>Coupon Discount</p>
            <small>Recorded coupon discounts</small>
        </div>
    </div> -->

    {{-- Refunded Orders --}}
    <div class="stat-card">
        <div class="stat-icon icon-refunds">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M1 4v6h6"></path>
                <path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ number_format($totalRefunds) }}</h3>
            <p>Refunded Orders</p>
            <small>Successfully refunded orders</small>
        </div>
    </div>

    {{-- Refund Amount --}}
    <!-- <div class="stat-card">
        <div class="stat-icon icon-refunds">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 2v20"></path>
                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3>{{ currency_symbol() }}{{ number_format($totalRefundAmount, 2) }}</h3>
            <p>Refund Amount</p>
            <small>Total amount returned to customers</small>
        </div>
    </div> -->

</div>

{{-- Charts --}}
<div class="charts-grid">

    <div class="chart-container">
        <div class="chart-header">
            <h2>Revenue Trend</h2>

            <div class="time-selector">
                <button type="button" class="time-btn" data-range="1D">1D</button>
                <button type="button" class="time-btn active" data-range="5D">5D</button>
                <button type="button" class="time-btn" data-range="1M">1M</button>
                <button type="button" class="time-btn" data-range="1Y">1Y</button>
            </div>
        </div>

        <div class="chart-canvas-wrapper">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <div class="chart-container">
        <div class="chart-header">
            <h2>Top Product Sales</h2>
        </div>

        <div class="chart-canvas-wrapper">
            <canvas id="productSalesChart"></canvas>
        </div>
    </div>

</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    window.myCharts = window.myCharts || [];

    // Revenue Line Chart
    const revenueCanvas = document.getElementById('revenueChart');
    const revenueCtx = revenueCanvas.getContext('2d');

    let days = {!! json_encode($days) !!};
    let revenueData = {!! json_encode($revenueData) !!};

    const currencySymbol = @json(currency_symbol());

    let revenueChart;

    const gradient = revenueCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(134, 158, 238, 0.2)');
    gradient.addColorStop(1, 'rgba(134, 158, 238, 0)');

    function initRevenueChart(labels, data) {
        if (revenueChart) {
            revenueChart.destroy();
        }

        revenueChart = new Chart(revenueCtx, {
            type: 'line',

            data: {
                labels: labels,
                datasets: [{
                    label: 'Seller Revenue',
                    data: data,
                    borderColor: '#869EEE',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#869EEE',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },

            plugins: [{
                id: 'hoverLine',

                afterDraw: chart => {
                    if (chart.tooltip?._active?.length) {
                        const x = chart.tooltip._active[0].element.x;
                        const yAxis = chart.scales.y;
                        const ctx = chart.ctx;

                        ctx.save();
                        ctx.beginPath();
                        ctx.setLineDash([5, 5]);
                        ctx.moveTo(x, yAxis.top);
                        ctx.lineTo(x, yAxis.bottom);
                        ctx.lineWidth = 1;
                        ctx.strokeStyle = '#ddd';
                        ctx.stroke();
                        ctx.restore();
                    }
                }
            }],

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#fff',
                        titleColor: '#1a1a1a',
                        bodyColor: '#526FCB',
                        bodyFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        borderColor: '#eee',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: false,

                        callbacks: {
                            label: function(context) {
                                return currencySymbol +
                                    context.parsed.y.toLocaleString('en-US', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        grid: {
                            color: '#f0f0f0',
                            drawBorder: false
                        },

                        ticks: {
                            color: '#888',
                            font: {
                                size: 11
                            },

                            callback: function(value) {
                                if (value >= 1000) {
                                    return currencySymbol + (value / 1000) + 'k';
                                }

                                return currencySymbol + value;
                            }
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        },

                        ticks: {
                            color: '#888',
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    }

    initRevenueChart(days, revenueData);
    window.myCharts.push(revenueChart);

    // Time Range Selector
    document.querySelectorAll('.time-btn').forEach(btn => {
        btn.addEventListener('click', function() {

            document.querySelectorAll('.time-btn').forEach(button => {
                button.classList.remove('active');
            });

            this.classList.add('active');

            const range = this.dataset.range;

            fetch(`{{ route('seller.dashboard.analytics') }}?range=${encodeURIComponent(range)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Unable to fetch analytics data.');
                    }

                    return response.json();
                })
                .then(result => {
                    initRevenueChart(result.labels, result.data);
                })
                .catch(error => {
                    console.error('Error fetching analytics:', error);
                });
        });
    });

    // Product Sales Doughnut Chart
    const productCtx = document.getElementById('productSalesChart').getContext('2d');

    const productLabels = {!! json_encode($productLabels) !!};
    const productCounts = {!! json_encode($productCounts) !!};

    const productChart = new Chart(productCtx, {
        type: 'doughnut',

        data: {
            labels: productLabels,

            datasets: [{
                label: 'Units Sold',
                data: productCounts,

                backgroundColor: [
                    '#2196F3',
                    '#4CAF50',
                    '#FF9800',
                    '#9C27B0',
                    '#F44336'
                ],

                borderWidth: 2,
                borderColor: '#fff'
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',

                    labels: {
                        usePointStyle: true,
                        padding: 20,

                        font: {
                            size: 12
                        },

                        color: '#666'
                    }
                }
            },

            cutout: '70%'
        }
    });

    window.myCharts.push(productChart);

    // Responsive Chart Resize
    const resizeObserver = new ResizeObserver(() => {
        if (window.myCharts) {
            window.myCharts.forEach(chart => {
                chart.resize();
                chart.update('none');
            });
        }
    });

    document.querySelectorAll('.chart-container').forEach(container => {
        resizeObserver.observe(container);
    });

});
</script>
@endsection
