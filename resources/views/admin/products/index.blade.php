@extends('layouts.admin')

@section('title', 'Products Management — SOLEFIT Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h2 fw-bold mb-0">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-admin-primary">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

<!-- Search Bar -->
<div class="card-admin mb-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3">
        <div class="col-md-10">
            <input 
                type="text" 
                name="search" 
                value="{{ request('search') }}" 
                placeholder="Search by product name, brand, category, or description..." 
                class="form-control"
            >
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-admin-primary w-100">
                <i class="fas fa-search"></i> Search
            </button>
        </div>
        @if(request('search'))
            <div class="col-12">
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times"></i> Clear Search
                </a>
                <span class="text-muted ms-2">
                    Showing results for: <strong>"{{ request('search') }}"</strong>
                </span>
            </div>
        @endif
    </form>
</div>

<div class="card-admin">
    <div class="table-responsive">
        <table class="table table-admin">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->is_featured)
                                <span class="badge bg-warning ms-2">Featured</span>
                            @endif
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->brand }}</td>
                        <td>₱{{ number_format($product->price, 2) }}</td>
                        <td>
                            <span class="badge {{ $product->stock < 10 ? 'bg-danger' : 'bg-success' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-3">
        {{ $products->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
