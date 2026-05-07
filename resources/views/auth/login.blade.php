@extends('layouts.store')

@section('title', 'Login — SOLEFIT')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card-store">
            <div class="text-center mb-4">
                <h1 class="h2 fw-bold mb-2">Welcome Back</h1>
                <p class="text-muted">Login to your SOLEFIT account</p>
            </div>

            @if (session('status'))
                <div class="alert-store alert-store-success mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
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
                        autocomplete="current-password"
                        class="form-store @error('password') is-invalid @enderror"
                    >
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="font-weight: normal;">
                            Remember me
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-store btn-store-primary w-100 btn-lg mb-3">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

                <div class="text-center">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-muted small">
                            Forgot your password?
                        </a>
                    @endif
                </div>
            </form>

            <hr style="border-color: var(--border); margin: 2rem 0;">

            <div class="text-center">
                <p class="text-muted mb-2">Don't have an account?</p>
                <a href="{{ route('register') }}" class="btn-store btn-store-secondary w-100">
                    Create Account
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
