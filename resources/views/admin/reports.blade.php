@extends('layouts.admin')

@section('title', 'Reports Dashboard — SOLEFIT Admin')

@section('content')
<div class="mb-4">
    <h1 class="mb-2">Reports Dashboard</h1>
    <p class="text-muted">Visual analytics and insights for sales, orders, and inventory</p>
</div>

<!-- Summary Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card-admin">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Total Sales</p>
                    <h3 class="mb-0">${{ number_format($stats['total_sales'], 2) }}</h3>
                </div>
                <div class="text-success">
                    <i class="fas fa-dollar-sign fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-admin">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Monthly Sales</p>
                    <h3 class="mb-0">${{ number_format($stats['monthly_sales'], 2) }}</h3>
                </div>
                <div class="text-info">
                    <i class="fas fa-calendar-alt fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-admin">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Total Orders</p>
                    <h3 class="mb-0">{{ number_format($stats['total_orders']) }}</h3>
                    <small class="text-warning">{{ $stats['pending_orders'] }} pending</small>
                </div>
                <div class="text-primary">
                    <i class="fas fa-shopping-cart fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card-admin">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <p class="text-muted mb-1">Low Stock Items</p>
                    <h3 class="mb-0">{{ $stats['low_stock_count'] }}</h3>
                    <small class="text-muted">of {{ $stats['total_products'] }} products</small>
                </div>
                <div class="text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 1: Sales Overview -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card-admin">
            <h4 class="mb-3">
                <i class="fas fa-chart-line me-2 text-success"></i>
                Sales Overview (Last 30 Days)
            </h4>
            <div style="position: relative; height: 300px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row 2: Orders and Inventory -->
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card-admin">
            <h4 class="mb-3">
                <i class="fas fa-chart-bar me-2 text-primary"></i>
                Order Status Distribution
            </h4>
            <div style="position: relative; height: 300px;">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-4">
        <div class="card-admin">
            <h4 class="mb-3">
                <i class="fas fa-boxes me-2 text-warning"></i>
                Inventory Levels (Top 15 Products)
            </h4>
            <div style="position: relative; height: 300px;">
                <canvas id="inventoryChart"></canvas>
            </div>
            <div class="mt-3">
                <small class="text-muted">
                    <span class="badge bg-danger me-2">Low Stock (&lt; 10)</span>
                    <span class="badge bg-warning me-2">Medium Stock (&lt; 20)</span>
                    <span class="badge bg-success">Good Stock</span>
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Additional Info -->
<div class="row">
    <div class="col-12">
        <div class="card-admin">
            <h5 class="mb-3">Report Information</h5>
            <ul class="text-muted mb-0">
                <li><strong>Sales Overview:</strong> Shows daily sales totals for the last 30 days. Only includes paid, processing, shipped, and completed orders.</li>
                <li><strong>Order Status Distribution:</strong> Displays the count of orders grouped by their current status.</li>
                <li><strong>Inventory Levels:</strong> Shows stock quantities for the 15 products with lowest stock levels. Color-coded to highlight items needing attention.</li>
                <li><strong>Data Updates:</strong> All data is real-time and reflects the current state of your database.</li>
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Chart.js Global Configuration
Chart.defaults.color = '#d4d4d4';
Chart.defaults.borderColor = 'rgba(255,255,255,.08)';
Chart.defaults.font.family = 'Inter, sans-serif';

// 1. Sales Overview Chart (Line Chart)
const salesCtx = document.getElementById('salesChart').getContext('2d');
const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: @json($salesData['labels']),
        datasets: [{
            label: 'Daily Sales ($)',
            data: @json($salesData['data']),
            borderColor: '#ff3d00',
            backgroundColor: 'rgba(255, 61, 0, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointHoverRadius: 5,
            pointBackgroundColor: '#ff3d00',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    color: '#fafafa',
                    font: {
                        size: 12,
                        weight: '500'
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(12, 12, 12, 0.95)',
                titleColor: '#fafafa',
                bodyColor: '#d4d4d4',
                borderColor: 'rgba(255, 61, 0, 0.5)',
                borderWidth: 1,
                padding: 12,
                displayColors: true,
                callbacks: {
                    label: function(context) {
                        return 'Sales: $' + context.parsed.y.toFixed(2);
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#d4d4d4',
                    callback: function(value) {
                        return '$' + value.toFixed(0);
                    }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: '#d4d4d4',
                    maxRotation: 45,
                    minRotation: 45
                },
                grid: {
                    display: false
                }
            }
        }
    }
});

// 2. Orders Status Chart (Bar Chart)
const ordersCtx = document.getElementById('ordersChart').getContext('2d');
const ordersChart = new Chart(ordersCtx, {
    type: 'bar',
    data: {
        labels: @json($ordersData['labels']),
        datasets: [{
            label: 'Number of Orders',
            data: @json($ordersData['data']),
            backgroundColor: [
                'rgba(255, 193, 7, 0.7)',   // Pending - Yellow
                'rgba(76, 175, 80, 0.7)',   // Paid - Green
                'rgba(33, 150, 243, 0.7)',  // Processing - Blue
                'rgba(156, 39, 176, 0.7)',  // Shipped - Purple
                'rgba(76, 175, 80, 0.9)',   // Completed - Dark Green
                'rgba(244, 67, 54, 0.7)',   // Cancelled - Red
            ],
            borderColor: [
                'rgba(255, 193, 7, 1)',
                'rgba(76, 175, 80, 1)',
                'rgba(33, 150, 243, 1)',
                'rgba(156, 39, 176, 1)',
                'rgba(76, 175, 80, 1)',
                'rgba(244, 67, 54, 1)',
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(12, 12, 12, 0.95)',
                titleColor: '#fafafa',
                bodyColor: '#d4d4d4',
                borderColor: 'rgba(255, 255, 255, 0.2)',
                borderWidth: 1,
                padding: 12,
                callbacks: {
                    label: function(context) {
                        return 'Orders: ' + context.parsed.y;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#d4d4d4',
                    stepSize: 1
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            x: {
                ticks: {
                    color: '#d4d4d4'
                },
                grid: {
                    display: false
                }
            }
        }
    }
});

// 3. Inventory Chart (Horizontal Bar Chart)
const inventoryCtx = document.getElementById('inventoryChart').getContext('2d');
const inventoryChart = new Chart(inventoryCtx, {
    type: 'bar',
    data: {
        labels: @json($inventoryData['labels']),
        datasets: [{
            label: 'Stock Quantity',
            data: @json($inventoryData['data']),
            backgroundColor: @json($inventoryData['colors']),
            borderColor: 'rgba(255, 255, 255, 0.2)',
            borderWidth: 1
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(12, 12, 12, 0.95)',
                titleColor: '#fafafa',
                bodyColor: '#d4d4d4',
                borderColor: 'rgba(255, 255, 255, 0.2)',
                borderWidth: 1,
                padding: 12,
                callbacks: {
                    label: function(context) {
                        return 'Stock: ' + context.parsed.x + ' units';
                    }
                }
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    color: '#d4d4d4',
                    stepSize: 5
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.05)',
                    drawBorder: false
                }
            },
            y: {
                ticks: {
                    color: '#d4d4d4',
                    font: {
                        size: 11
                    }
                },
                grid: {
                    display: false
                }
            }
        }
    }
});
</script>
@endpush
