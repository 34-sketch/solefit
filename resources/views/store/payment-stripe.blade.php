@extends('layouts.store')

@section('title', 'Payment — SOLEFIT')

@section('content')
<div class="text-center py-5">
    <h1 class="h2 fw-bold mb-4">Complete Your Payment</h1>
    <p class="text-muted mb-4">Order #{{ $order->order_number }} - ₱{{ number_format($order->total, 2) }}</p>
    
    <div class="card-store d-inline-block mb-4" style="max-width: 400px;">
        <p class="mb-3">You will be redirected to Stripe to complete your payment securely.</p>
        <button id="checkout-button" class="btn-store btn-store-primary w-100 btn-lg">
            <i class="fas fa-lock"></i>
            Pay with Stripe
        </button>
    </div>
</div>

@push('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
    const stripe = Stripe('{{ config('services.stripe.key') }}');
    const checkoutButton = document.getElementById('checkout-button');
    
    checkoutButton.addEventListener('click', function() {
        stripe.redirectToCheckout({
            sessionId: '{{ $session->id }}'
        }).then(function (result) {
            if (result.error) {
                alert(result.error.message);
            }
        });
    });
</script>
@endpush
@endsection
