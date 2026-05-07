@extends('layouts.store')

@section('title', 'Shopping Cart — SOLEFIT')

@section('content')
<h1 class="h2 fw-bold mb-4">Shopping Cart</h1>

@if($cartItems->isEmpty())
    <div class="card-store text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-4" style="opacity: 0.3;"></i>
        <h3 class="h5 text-muted mb-3">Your cart is empty</h3>
        <p class="text-muted mb-4">Add some products to get started</p>
        <a href="{{ route('shop.index') }}" class="btn-store btn-store-primary">
            <i class="fas fa-shopping-bag"></i>
            Continue Shopping
        </a>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            @foreach($cartItems as $item)
                <div class="card-store mb-3">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <img src="{{ $item->product->image }}" alt="{{ $item->product->name }}" class="w-100" style="border-radius: var(--radius-md);">
                        </div>
                        <div class="col-md-9">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h5 class="fw-bold mb-1">{{ $item->product->name }}</h5>
                                    <p class="text-muted small mb-2">{{ $item->product->brand }}</p>
                                    <p class="fw-bold mb-3" style="color: var(--accent);">₱{{ number_format($item->product->price, 2) }}</p>
                                </div>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link text-danger p-0">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="form-store" style="width: 80px;">
                                    <button type="submit" class="btn-store btn-store-secondary btn-sm">Update</button>
                                </form>
                                <span class="text-muted small">Max: {{ $item->product->stock }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
            
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-store btn-store-secondary">
                    <i class="fas fa-trash"></i>
                    Clear Cart
                </button>
            </form>
        </div>
        
        <div class="col-lg-4">
            <div class="card-store">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span class="fw-semibold">₱{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <span class="fw-semibold">₱150.00</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Tax (12%)</span>
                    <span class="fw-semibold">₱{{ number_format($subtotal * 0.12, 2) }}</span>
                </div>
                <hr style="border-color: var(--border);">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold h5 mb-0" style="color: var(--accent);">₱{{ number_format($subtotal + 150 + ($subtotal * 0.12), 2) }}</span>
                </div>
                <a href="{{ route('checkout.index') }}" class="btn-store btn-store-primary w-100 btn-lg">
                    <i class="fas fa-lock"></i>
                    Proceed to Checkout
                </a>
                <a href="{{ route('shop.index') }}" class="btn-store btn-store-secondary w-100 mt-2">
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
