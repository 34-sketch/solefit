@extends('layouts.store')

@section('title', 'SOLEFIT — Step into Style and Comfort')

@section('content')
<!-- Hero Section -->
<div class="text-center mb-5" style="padding: 3rem 0;">
    <h1 class="display-4 fw-bold mb-3" style="color: var(--text); font-size: 3.5rem; letter-spacing: -0.02em;">
        SOLEFIT
    </h1>
    <p class="mb-4" style="color: var(--text-muted); font-size: 1.25rem; max-width: 600px; margin: 0 auto;">
        Step into Style and Comfort
    </p>
    <a href="{{ route('shop.index') }}" class="btn-store btn-store-primary btn-lg">
        <i class="fas fa-shopping-bag"></i>
        Shop Now
    </a>
</div>

@if($featured->isNotEmpty())
    <!-- Featured Products Section -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h3 fw-bold mb-0" style="color: var(--text);">Featured Products</h2>
            <a href="{{ route('shop.index') }}" class="btn-store btn-store-secondary btn-sm">
                View All
            </a>
        </div>
        
        <div class="row g-4">
            @foreach($featured as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="img-wrap">
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ $product->brand }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">₱{{ number_format($product->price, 2) }}</span>
                            </div>
                            <a href="{{ route('shop.show', $product->slug) }}" class="btn-store btn-store-primary w-100 mt-3">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@else
    <div class="card-store text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-4" style="opacity: 0.3;"></i>
        <h3 class="h5 text-muted mb-3">No featured products yet</h3>
        <p class="text-muted mb-4">Check out our full collection</p>
        <a href="{{ route('shop.index') }}" class="btn-store btn-store-primary">
            <i class="fas fa-shopping-bag"></i>
            Browse Shop
        </a>
    </div>
@endif

<!-- Features Section -->
<div class="row g-4 mt-5 pt-5" style="border-top: 1px solid var(--border);">
    <div class="col-md-4">
        <div class="text-center p-4">
            <div class="mb-3">
                <i class="fas fa-shipping-fast fa-3x" style="color: var(--accent);"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">Fast Delivery</h3>
            <p class="text-muted small mb-0">Get your sneakers delivered quickly and safely</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="text-center p-4">
            <div class="mb-3">
                <i class="fas fa-shield-alt fa-3x" style="color: var(--accent);"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">Authentic Products</h3>
            <p class="text-muted small mb-0">100% genuine sneakers from trusted brands</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="text-center p-4">
            <div class="mb-3">
                <i class="fas fa-headset fa-3x" style="color: var(--accent);"></i>
            </div>
            <h3 class="h5 fw-semibold mb-2">24/7 Support</h3>
            <p class="text-muted small mb-0">We're here to help whenever you need us</p>
        </div>
    </div>
</div>
@endsection
