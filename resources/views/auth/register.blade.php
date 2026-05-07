@extends('layouts.store')

@section('title', 'Register — SOLEFIT')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card-store">
            <div class="text-center mb-4">
                <h1 class="h2 fw-bold mb-2">Create Account</h1>
                <p class="text-muted">Join SOLEFIT today</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name">Full Name</label>
                    <input 
                        id="name" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        class="form-store @error('name') is-invalid @enderror"
                    >
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input 
                        id="email" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autocomplete="username"
                        class="form-store @error('email') is-invalid @enderror"
                    >
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password">Password</label>
                    <input 
                        id="password" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="new-password"
                        class="form-store @error('password') is-invalid @enderror"
                    >
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimum 8 characters</small>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation">Confirm Password</label>
                    <input 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        class="form-store"
                    >
                </div>

                <button type="submit" class="btn-store btn-store-primary w-100 btn-lg mb-3">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>

            <hr style="border-color: var(--border); margin: 2rem 0;">

            <div class="text-center">
                <p class="text-muted mb-2">Already have an account?</p>
                <a href="{{ route('login') }}" class="btn-store btn-store-secondary w-100">
                    Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
