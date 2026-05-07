@extends('layouts.store')

@section('title', 'Text Visibility Test — SOLEFIT')

@section('content')
<div class="card-store mb-4">
    <h1>Text Visibility Test Page</h1>
    <p>This page tests all text elements to ensure they are visible on the dark theme.</p>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card-store">
            <h3>Headings</h3>
            <h1>Heading 1</h1>
            <h2>Heading 2</h2>
            <h3>Heading 3</h3>
            <h4>Heading 4</h4>
            <h5>Heading 5</h5>
            <h6>Heading 6</h6>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <h3>Text Colors</h3>
            <p>Normal paragraph text</p>
            <p class="text-muted">Muted text</p>
            <p class="text-success">Success text</p>
            <p class="text-danger">Danger text</p>
            <p class="text-warning">Warning text</p>
            <p><strong>Bold text</strong></p>
            <p><small>Small text</small></p>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <h3>Badges</h3>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-success">Success</span>
                <span class="badge bg-danger">Danger</span>
                <span class="badge bg-warning">Warning</span>
                <span class="badge bg-info">Info</span>
                <span class="badge bg-secondary">Secondary</span>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <h3>Buttons</h3>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn-store btn-store-primary">Primary Button</button>
                <button class="btn-store btn-store-secondary">Secondary Button</button>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <h3>Form Elements</h3>
            <div class="mb-3">
                <label>Text Input</label>
                <input type="text" class="form-store" placeholder="Enter text...">
            </div>
            <div class="mb-3">
                <label>Select Dropdown</label>
                <select class="form-store">
                    <option>Option 1</option>
                    <option>Option 2</option>
                    <option>Option 3</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Textarea</label>
                <textarea class="form-store" rows="3" placeholder="Enter text..."></textarea>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card-store">
            <h3>Alerts</h3>
            <div class="alert-store alert-store-success mb-3">
                <i class="fas fa-check-circle"></i> Success alert message
            </div>
            <div class="alert-store alert-store-danger mb-3">
                <i class="fas fa-exclamation-circle"></i> Danger alert message
            </div>
            <div class="alert-store alert-store-warning mb-3">
                <i class="fas fa-exclamation-triangle"></i> Warning alert message
            </div>
            <div class="alert-store alert-store-info">
                <i class="fas fa-info-circle"></i> Info alert message
            </div>
        </div>
    </div>
    
    <div class="col-12">
        <div class="card-store">
            <h3>Product Card Example</h3>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="product-card">
                        <div class="img-wrap">
                            <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500" alt="Test Product">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Product Name</h5>
                            <p class="card-text">Brand Name</p>
                            <span class="price">₱6,500.00</span>
                            <button class="btn-store btn-store-primary w-100 mt-3">Add to Cart</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12">
        <div class="card-store">
            <h3>Links</h3>
            <p><a href="#">This is a link</a></p>
            <p><a href="#" class="text-muted">Muted link</a></p>
        </div>
    </div>
</div>

<div class="mt-4 text-center">
    <a href="{{ route('home') }}" class="btn-store btn-store-primary">
        <i class="fas fa-home"></i> Back to Home
    </a>
</div>
@endsection
