@extends('layouts.store')

@section('title', 'Shop — SOLEFIT')

@section('content')
<div class="row g-4">
    <!-- Filters Sidebar -->
    <aside class="col-lg-3">
        <div class="card-store sticky-top" style="top: 100px;">
            <h5 class="fw-bold mb-4">Filters</h5>
            <form method="GET" action="{{ route('shop.index') }}" id="shop-filters">
                <div class="mb-3">
                    <label for="search">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products..." class="form-store">
                </div>
                
                <div class="mb-3">
                    <label for="category">Category</label>
                    <select name="category" class="form-store">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="brand">Brand</label>
                    <select name="brand" class="form-store">
                        <option value="">All Brands</option>
                        @foreach($brands as $b)
                            <option value="{{ $b }}" {{ request('brand') === $b ? 'selected' : '' }}>
                                {{ $b }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label>Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="₱0" step="0.01" min="0" class="form-store">
                    </div>
                    <div class="col-6">
                        <label>Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="₱10000" step="0.01" min="0" class="form-store">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="sort">Sort By</label>
                    <select name="sort" class="form-store">
                        <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>Name: A-Z</option>
                    </select>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn-store btn-store-primary">
                        <i class="fas fa-filter"></i>
                        Apply Filters
                    </button>
                    <a href="{{ route('shop.index') }}" class="btn-store btn-store-secondary">
                        <i class="fas fa-times"></i>
                        Clear
                    </a>
                </div>
            </form>
        </div>
    </aside>
    
    <!-- Products Grid -->
    <div class="col-lg-9">
        <!-- Results Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Shop All Products</h1>
                <p class="text-muted small mb-0">
                    Showing {{ $products->count() }} of {{ $products->total() }} products
                </p>
            </div>
        </div>
        
        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="row g-4 mb-4">
                @foreach($products as $product)
                    <div class="col-6 col-md-4">
                        <div class="product-card">
                            <div class="img-wrap">
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" loading="lazy">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $product->name }}</h5>
                                <p class="card-text">{{ $product->brand }}</p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="price">₱{{ number_format($product->price, 2) }}</span>
                                </div>
                                <small class="text-muted d-block mb-3">
                                    <i class="fas fa-box"></i> {{ $product->stock }} in stock
                                </small>
                                <a href="{{ route('shop.show', $product->slug) }}" class="btn-store btn-store-primary w-100">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="card-store text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-4" style="opacity: 0.3;"></i>
                <h3 class="h5 text-muted mb-3">No products found</h3>
                <p class="text-muted mb-4">Try adjusting your filters or search terms</p>
                <a href="{{ route('shop.index') }}" class="btn-store btn-store-primary">
                    <i class="fas fa-redo"></i>
                    Reset Filters
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
