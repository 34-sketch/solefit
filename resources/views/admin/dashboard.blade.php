@extends('layouts.admin')

@section('title', 'Admin Dashboard — SOLEFIT')

@section('content')
<h1 class="h2 fw-bold mb-4">Dashboard</h1>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted mb-2">Total Orders</h6>
            <h3 class="fw-bold mb-0">{{ $stats['total_orders'] }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted mb-2">Pending Orders</h6>
            <h3 class="fw-bold mb-0" style="color: #ffd666;">{{ $stats['pending_orders'] }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted mb-2">Total Revenue</h6>
            <h3 class="fw-bold mb-0" style="color: var(--accent);">₱{{ number_format($stats['total_revenue'], 2) }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-admin">
            <h6 class="text-muted mb-2">Low Stock Products</h6>
            <h3 class="fw-bold mb-0" style="color: #fca5a5;">{{ $stats['low_stock_products'] }}</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card-admin">
            <h5 class="fw-bold mb-4">Recent Orders</h5>
            <div class="table-responsive">
                <table class="table table-admin">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}" style="color: var(--accent);">{{ $order->order_number }}</a></td>
                                <td>{{ $order->user->name }}</td>
                                <td>₱{{ number_format($order->total, 2) }}</td>
                                <td><span class="badge bg-warning">{{ ucfirst($order->status) }}</span></td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No orders yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card-admin">
            <h5 class="fw-bold mb-4">Top Products</h5>
            @forelse($topProducts as $product)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h6 class="mb-0">{{ $product->name }}</h6>
                        <small class="text-muted">{{ $product->order_items_count }} sold</small>
                    </div>
                    <span class="fw-bold" style="color: var(--accent);">₱{{ number_format($product->price, 2) }}</span>
                </div>
            @empty
                <p class="text-muted text-center">No sales data yet</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
