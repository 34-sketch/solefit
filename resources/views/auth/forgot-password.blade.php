@extends('layouts.store')

@section('title', 'Forgot Password — SOLEFIT')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card-store">
            <div class="text-center mb-4">
                <h1 class="h2 fw-bold mb-2">Forgot Password?</h1>
                <p class="text-muted">Enter your email to reset your password</p>
            </div>

            @if (session('status'))
                <div class="alert-store alert-store-success mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        class="form-store @error('email') is-invalid @enderror"
                    >
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-store btn-store-primary w-100 btn-lg mb-3">
                    <i class="fas fa-envelope"></i> Send Reset Link
                </button>
            </form>

            <hr style="border-color: var(--border); margin: 2rem 0;">

            <div class="text-center">
                <a href="{{ route('login') }}" class="btn-store btn-store-secondary w-100">
                    <i class="fas fa-arrow-left"></i> Back to Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
