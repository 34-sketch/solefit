@extends('layouts.store')

@section('title', 'Order Successful — SOLEFIT')

@section('content')
<div class="text-center py-5">
    <div class="mb-4">
        <i class="fas fa-check-circle fa-5x" style="color: #86efac;"></i>
    </div>
    <h1 class="h2 fw-bold mb-3">Order Placed Successfully!</h1>
    <p class="text-muted mb-4">Thank you for your purchase. Your order has been received.</p>
    
    <div class="card-store d-inline-block text-start mb-4" style="max-width: 500px;">
        <h5 class="fw-bold mb-3">Order Details</h5>
        <p class="mb-2"><strong>Order Number:</strong> {{ $order->order_number }}</p>
        <p class="mb-2"><strong>Total Amount:</strong> <span style="color: var(--accent);">₱{{ number_format($order->total, 2) }}</span></p>
        <p class="mb-2"><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p class="mb-0"><strong>Date:</strong> {{ $order->created_at->format('M d, Y h:i A') }}</p>
    </div>
    
    <div class="d-flex gap-3 justify-content-center">
        <a href="{{ route('order.show', $order) }}" class="btn-store btn-store-primary">
            <i class="fas fa-eye"></i>
            View Order Details
        </a>
        <a href="{{ route('shop.index') }}" class="btn-store btn-store-secondary">
            <i class="fas fa-shopping-bag"></i>
            Continue Shopping
        </a>
    </div>
</div>
@endsection
