@extends('layouts.store')

@section('title', 'Payment — SOLEFIT')

@section('content')
<div class="text-center py-5">
    <h1 class="h2 fw-bold mb-4">Complete Your Payment</h1>
    <p class="text-muted mb-4">Order #{{ $order->order_number }} - ₱{{ number_format($order->total, 2) }}</p>
    
    <div class="card-store d-inline-block mb-4" style="max-width: 400px;">
        <p class="mb-3">PayPal integration is ready for implementation.</p>
        <p class="text-muted small mb-3">For testing purposes, you can simulate a successful payment:</p>
        <a href="{{ route('payment.paypal.success', ['order' => $order, 'paymentId' => 'TEST-' . uniqid()]) }}" class="btn-store btn-store-primary w-100 btn-lg">
            <i class="fab fa-paypal"></i>
            Simulate PayPal Payment
        </a>
    </div>
</div>
@endsection
