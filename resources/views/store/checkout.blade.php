@extends('layouts.store')

@section('title', 'Checkout — SOLEFIT')

@section('content')
<h1 class="h2 fw-bold mb-4">Checkout</h1>

<form action="{{ route('checkout.store') }}" method="POST">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-store mb-4">
                <h5 class="fw-bold mb-4">Shipping Information</h5>
                <div class="row g-3">
                    <div class="col-12">
                        <label>Full Name *</label>
                        <input type="text" name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" required class="form-store @error('shipping_name') is-invalid @enderror">
                        @error('shipping_name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label>Email *</label>
                        <input type="email" name="shipping_email" value="{{ old('shipping_email', auth()->user()->email) }}" required class="form-store @error('shipping_email') is-invalid @enderror">
                        @error('shipping_email')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label>Phone *</label>
                        <input type="text" name="shipping_phone" value="{{ old('shipping_phone') }}" required class="form-store @error('shipping_phone') is-invalid @enderror">
                        @error('shipping_phone')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label>Address *</label>
                        <textarea name="shipping_address" rows="3" required class="form-store @error('shipping_address') is-invalid @enderror">{{ old('shipping_address') }}</textarea>
                        @error('shipping_address')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label>City *</label>
                        <input type="text" name="shipping_city" value="{{ old('shipping_city') }}" required class="form-store @error('shipping_city') is-invalid @enderror">
                        @error('shipping_city')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label>State/Province *</label>
                        <input type="text" name="shipping_state" value="{{ old('shipping_state') }}" required class="form-store @error('shipping_state') is-invalid @enderror">
                        @error('shipping_state')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label>ZIP Code *</label>
                        <input type="text" name="shipping_zip" value="{{ old('shipping_zip') }}" required class="form-store @error('shipping_zip') is-invalid @enderror">
                        @error('shipping_zip')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label>Order Notes (Optional)</label>
                        <textarea name="notes" rows="3" class="form-store" placeholder="Special instructions for delivery...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
            
            <div class="card-store">
                <h5 class="fw-bold mb-4">Payment Method</h5>
                <div class="mb-3">
                    <div class="form-check mb-3 p-3" style="background: var(--bg); border: 2px solid var(--border); border-radius: var(--radius-md);">
                        <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe" checked>
                        <label class="form-check-label fw-semibold" for="stripe">
                            <i class="fab fa-cc-stripe"></i> Credit/Debit Card (Stripe)
                        </label>
                    </div>
                    <div class="form-check mb-3 p-3" style="background: var(--bg); border: 2px solid var(--border); border-radius: var(--radius-md);">
                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                        <label class="form-check-label fw-semibold" for="paypal">
                            <i class="fab fa-paypal"></i> PayPal
                        </label>
                    </div>
                    <div class="form-check p-3" style="background: var(--bg); border: 2px solid var(--border); border-radius: var(--radius-md);">
                        <input class="form-check-input" type="radio" name="payment_method" id="cash" value="cash">
                        <label class="form-check-label fw-semibold" for="cash">
                            <i class="fas fa-money-bill-wave"></i> Cash on Delivery
                        </label>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card-store mb-4">
                <h5 class="fw-bold mb-4">Order Summary</h5>
                @foreach($cartItems as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small">{{ $item->product->name }} x{{ $item->quantity }}</span>
                        <span class="small fw-semibold">₱{{ number_format($item->product->price * $item->quantity, 2) }}</span>
                    </div>
                @endforeach
                <hr style="border-color: var(--border);">
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal</span>
                    <span class="fw-semibold">₱{{ number_format($subtotal, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Shipping</span>
                    <span class="fw-semibold">₱{{ number_format($shipping, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Tax (12%)</span>
                    <span class="fw-semibold">₱{{ number_format($tax, 2) }}</span>
                </div>
                <hr style="border-color: var(--border);">
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold h5 mb-0" style="color: var(--accent);">₱{{ number_format($total, 2) }}</span>
                </div>
                <button type="submit" class="btn-store btn-store-primary w-100 btn-lg">
                    <i class="fas fa-lock"></i>
                    Place Order
                </button>
            </div>
        </div>
    </div>
</form>
@endsection
