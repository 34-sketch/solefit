@extends('layouts.store')

@section('title', 'Order #' . $order->order_number . ' — SOLEFIT')

@section('content')
<div class="mb-4">
    <a href="{{ route('orders.index') }}" class="btn-store btn-store-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<h1 class="h2 fw-bold mb-4">Order #{{ $order->order_number }}</h1>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card-store mb-4">
            <h5 class="fw-bold mb-4">Order Items</h5>
            @foreach($order->items as $item)
                <div class="d-flex gap-3 mb-3 pb-3" style="border-bottom: 1px solid var(--border);">
                    <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: var(--radius-md);">
                    <div class="flex-grow-1">
                        <h6 class="fw-semibold mb-1">{{ $item->product->name }}</h6>
                        <p class="text-muted small mb-2">{{ $item->product->brand }}</p>
                        <p class="mb-0">
                            <span class="fw-semibold">₱{{ number_format($item->price, 2) }}</span>
                            <span class="text-muted mx-2">×</span>
                            <span>{{ $item->quantity }}</span>
                            <span class="text-muted mx-2">=</span>
                            <span class="fw-bold" style="color: var(--accent);">₱{{ number_format($item->subtotal, 2) }}</span>
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="card-store">
            <h5 class="fw-bold mb-4">Shipping Information</h5>
            <p class="mb-2"><strong>Name:</strong> {{ $order->shipping_name }}</p>
            <p class="mb-2"><strong>Email:</strong> {{ $order->shipping_email }}</p>
            <p class="mb-2"><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
            <p class="mb-2"><strong>Address:</strong><br>
                {{ $order->shipping_address }}<br>
                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}
            </p>
            @if($order->notes)
                <p class="mb-0"><strong>Notes:</strong> {{ $order->notes }}</p>
            @endif
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card-store mb-4">
            <h5 class="fw-bold mb-4">Order Status</h5>
            <div class="text-center mb-4">
                <span class="badge px-4 py-3" style="
                    font-size: 1.1rem;
                    background: {{ $order->status === 'completed' ? 'rgba(76, 175, 80, 0.2)' : ($order->status === 'cancelled' ? 'rgba(244, 67, 54, 0.2)' : 'rgba(255, 193, 7, 0.2)') }};
                    color: {{ $order->status === 'completed' ? '#86efac' : ($order->status === 'cancelled' ? '#fca5a5' : '#ffd666') }};
                    border-radius: var(--radius-md);
                ">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <p class="text-muted small text-center mb-0">
                <i class="fas fa-calendar"></i> {{ $order->created_at->format('M d, Y h:i A') }}
            </p>
        </div>
        
        <div class="card-store mb-4">
            <h5 class="fw-bold mb-4">Order Summary</h5>
            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <span class="fw-semibold">₱{{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span>Shipping</span>
                <span class="fw-semibold">₱{{ number_format($order->shipping, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-3">
                <span>Tax</span>
                <span class="fw-semibold">₱{{ number_format($order->tax, 2) }}</span>
            </div>
            <hr style="border-color: var(--border);">
            <div class="d-flex justify-content-between mb-0">
                <span class="fw-bold">Total</span>
                <span class="fw-bold h5 mb-0" style="color: var(--accent);">₱{{ number_format($order->total, 2) }}</span>
            </div>
        </div>
        
        @if($order->payment)
            <div class="card-store">
                <h5 class="fw-bold mb-4">Payment Information</h5>
                <p class="mb-2"><strong>Method:</strong> {{ ucfirst($order->payment->payment_method) }}</p>
                <p class="mb-2"><strong>Status:</strong> 
                    <span class="badge" style="
                        background: {{ $order->payment->status === 'completed' ? 'rgba(76, 175, 80, 0.2)' : 'rgba(255, 193, 7, 0.2)' }};
                        color: {{ $order->payment->status === 'completed' ? '#86efac' : '#ffd666' }};
                    ">
                        {{ ucfirst($order->payment->status) }}
                    </span>
                </p>
                @if($order->payment->transaction_id)
                    <p class="mb-0"><strong>Transaction ID:</strong><br>
                        <small class="text-muted">{{ $order->payment->transaction_id }}</small>
                    </p>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
