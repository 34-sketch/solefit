@extends('layouts.store')

@section('title', 'My Orders — SOLEFIT')

@section('content')
<h1 class="h2 fw-bold mb-4">My Orders</h1>

@if($orders->isEmpty())
    <div class="card-store text-center py-5">
        <i class="fas fa-shopping-bag fa-4x text-muted mb-4" style="opacity: 0.3;"></i>
        <h3 class="h5 text-muted mb-3">No orders yet</h3>
        <p class="text-muted mb-4">Start shopping to see your orders here</p>
        <a href="{{ route('shop.index') }}" class="btn-store btn-store-primary">
            <i class="fas fa-shopping-bag"></i>
            Browse Shop
        </a>
    </div>
@else
    @foreach($orders as $order)
        <div class="card-store mb-3">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="fw-bold mb-2">Order #{{ $order->order_number }}</h5>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-calendar"></i> {{ $order->created_at->format('M d, Y h:i A') }}
                    </p>
                    <p class="mb-2">
                        <span class="badge px-3 py-2" style="
                            background: {{ $order->status === 'completed' ? 'rgba(76, 175, 80, 0.2)' : ($order->status === 'cancelled' ? 'rgba(244, 67, 54, 0.2)' : 'rgba(255, 193, 7, 0.2)') }};
                            color: {{ $order->status === 'completed' ? '#86efac' : ($order->status === 'cancelled' ? '#fca5a5' : '#ffd666') }};
                            border-radius: var(--radius-md);
                        ">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p class="mb-0">
                        <span class="fw-semibold">{{ $order->items->count() }} items</span>
                        <span class="text-muted mx-2">•</span>
                        <span class="fw-bold" style="color: var(--accent);">₱{{ number_format($order->total, 2) }}</span>
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('order.show', $order) }}" class="btn-store btn-store-primary">
                        View Details
                    </a>
                </div>
            </div>
        </div>
    @endforeach
    
    <div class="mt-4">
        {{ $orders->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
