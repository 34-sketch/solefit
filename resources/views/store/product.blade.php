@extends('layouts.store')

@section('title', $product->name . ' — SOLEFIT')

@section('content')
<div class="row g-4">
    <div class="col-md-6">
        <div class="card-store">
            <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-100" style="border-radius: var(--radius-md);">
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <div class="mb-2">
                <span class="badge" style="background: rgba(255,61,0,.12); color: var(--accent); padding: 0.5rem 1rem; border-radius: var(--radius-md);">
                    {{ $product->category->name }}
                </span>
            </div>
            
            <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>
            
            @if($product->brand)
                <p class="text-muted mb-3">
                    <i class="fas fa-tag"></i> {{ $product->brand }}
                </p>
            @endif
            
            <div class="mb-4">
                <span class="h3 fw-bold" style="color: var(--accent);">₱{{ number_format($product->price, 2) }}</span>
            </div>
            
            @if($product->description)
                <div class="mb-4">
                    <h5 class="fw-semibold mb-2">Description</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif
            
            <div class="mb-4">
                <h5 class="fw-semibold mb-2">Availability</h5>
                @if($product->inStock())
                    <p class="text-success mb-0">
                        <i class="fas fa-check-circle"></i> In Stock ({{ $product->stock }} available)
                    </p>
                @else
                    <p class="text-danger mb-0">
                        <i class="fas fa-times-circle"></i> Out of Stock
                    </p>
                @endif
            </div>
            
            @auth
                @if($product->inStock())
                    <form action="{{ route('cart.add', $product) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-store" style="max-width: 150px;">
                        </div>
                        <button type="submit" class="btn-store btn-store-primary btn-lg w-100">
                            <i class="fas fa-shopping-cart"></i>
                            Add to Cart
                        </button>
                    </form>
                @else
                    <button class="btn-store btn-store-secondary btn-lg w-100" disabled>
                        Out of Stock
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-store btn-store-primary btn-lg w-100">
                    <i class="fas fa-sign-in-alt"></i>
                    Login to Purchase
                </a>
            @endauth
        </div>
    </div>
</div>

@if($relatedProducts->isNotEmpty())
    <div class="mt-5">
        <h3 class="h4 fw-bold mb-4">Related Products</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="img-wrap">
                            <img src="{{ $related->image }}" alt="{{ $related->name }}" loading="lazy">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $related->name }}</h5>
                            <p class="card-text">{{ $related->brand }}</p>
                            <span class="price">₱{{ number_format($related->price, 2) }}</span>
                            <a href="{{ route('shop.show', $related->slug) }}" class="btn-store btn-store-primary w-100 mt-3">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
