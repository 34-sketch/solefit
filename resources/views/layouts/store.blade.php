<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SOLEFIT — Premium Sneakers')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Global UI Enhancements -->
    <link rel="stylesheet" href="{{ asset('css/global-enhancements.css') }}">
    
    <style>
        /* ===== DESIGN SYSTEM ===== */
        :root {
            --bg: #0c0c0c;
            --bg-card: #141414;
            --border: rgba(255,255,255,.08);
            --text: #fafafa;
            --text-muted: #d4d4d4;
            --accent: #ff3d00;
            --accent-hover: #e63500;
            --accent-glow: rgba(255,61,0,.25);
            --radius-md: 8px;
            --radius-lg: 12px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,0.1);
            --shadow-md: 0 4px 16px rgba(0,0,0,0.2);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.3);
            --shadow-accent: 0 4px 12px var(--accent-glow);
            --font-body: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        
        /* Navigation */
        .store-nav {
            background: rgba(12,12,12,.98);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: var(--shadow-sm);
        }
        
        .store-nav .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.5rem;
        }
        
        .store-nav .brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--text);
            text-decoration: none;
            letter-spacing: -0.02em;
            transition: color 0.2s ease;
        }
        
        .store-nav .brand:hover { color: var(--accent); }
        
        .store-nav .nav-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .store-nav .nav-links a,
        .btn-logout {
            padding: 0.625rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9375rem;
            border-radius: var(--radius-md);
            transition: all 0.2s ease;
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: var(--font-body);
        }
        
        .store-nav .nav-links a:hover,
        .btn-logout:hover {
            color: var(--accent);
            background: rgba(255,61,0,.08);
        }
        
        .store-nav .nav-links a.active {
            color: var(--accent);
            background: rgba(255,61,0,.12);
            font-weight: 600;
        }
        
        .cart-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1rem;
            background: rgba(255,61,0,.12);
            color: var(--accent) !important;
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
        }
        
        .cart-link:hover {
            background: rgba(255,61,0,.2);
            transform: translateY(-1px);
        }
        
        .cart-count {
            background: var(--accent);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.125rem 0.5rem;
            border-radius: 9999px;
            min-width: 1.25rem;
            text-align: center;
        }
        
        /* Main Content */
        .store-main {
            padding: 3rem 0 4rem;
            min-height: calc(100vh - 80px);
        }
        
        /* Buttons */
        .btn-store {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.9375rem;
            border-radius: var(--radius-md);
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            font-family: var(--font-body);
        }
        
        .btn-store-primary {
            background: var(--accent);
            color: white;
            box-shadow: var(--shadow-accent);
        }
        
        .btn-store-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px var(--accent-glow);
            color: white;
        }
        
        .btn-store-secondary {
            background: var(--bg-card);
            color: var(--text);
            border: 1px solid var(--border);
        }
        
        .btn-store-secondary:hover {
            background: rgba(255,255,255,.05);
            border-color: var(--text-muted);
            color: var(--text);
        }
        
        .btn-sm { padding: 0.5rem 1rem; font-size: 0.875rem; }
        .btn-lg { padding: 1rem 2rem; font-size: 1.0625rem; }
        
        /* Product Cards */
        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(255,255,255,.12);
        }
        
        .product-card .img-wrap {
            aspect-ratio: 1;
            background: #1a1a1a;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .product-card .img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover .img-wrap img {
            transform: scale(1.05);
        }
        
        .product-card .card-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-card .card-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.25rem;
            color: var(--text);
            line-height: 1.4;
        }
        
        .product-card .card-text {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
        }
        
        .product-card .badge {
            background: rgba(255,61,0,.12);
            color: var(--accent);
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .product-card .price {
            font-weight: 700;
            color: var(--accent);
            font-size: 1.25rem;
            margin-top: auto;
        }
        
        /* Forms */
        .form-store {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: var(--radius-md);
            padding: 0.75rem 1rem;
            width: 100%;
            font-size: 0.9375rem;
            transition: all 0.2s ease;
            font-family: var(--font-body);
        }
        
        .form-store:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
            background: var(--bg);
            color: var(--text);
        }
        
        .form-store::placeholder { color: rgba(212, 212, 212, 0.5); }
        
        .form-select {
            background: var(--bg-card);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: var(--radius-md);
            padding: 0.75rem 1rem;
        }
        
        .form-select:focus {
            background: var(--bg);
            border-color: var(--accent);
            color: var(--text);
        }
        
        .form-select option {
            background: var(--bg-card);
            color: var(--text);
        }
        
        label {
            color: var(--text);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        small, .small {
            color: var(--text-muted);
        }
        
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        .text-success {
            color: #86efac !important;
        }
        
        .text-danger {
            color: #fca5a5 !important;
        }
        
        .text-warning {
            color: #ffd666 !important;
        }
        
        /* Alerts */
        .alert-store {
            padding: 1rem 1.25rem;
            border-radius: var(--radius-md);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9375rem;
        }
        
        .alert-store-success {
            background: rgba(76, 175, 80, 0.1);
            color: #86efac;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .alert-store-danger {
            background: rgba(244, 67, 54, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        .alert-store-warning {
            background: rgba(255, 193, 7, 0.1);
            color: #ffd666;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }
        
        .alert-store-info {
            background: rgba(33, 150, 243, 0.1);
            color: #91caff;
            border: 1px solid rgba(33, 150, 243, 0.3);
        }
        
        /* Card Component */
        .card-store {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
        }
        
        .card-store h1, .card-store h2, .card-store h3, 
        .card-store h4, .card-store h5, .card-store h6 {
            color: var(--text);
        }
        
        .card-store p {
            color: var(--text-muted);
        }
        
        .card-store strong {
            color: var(--text);
        }
        
        /* Ensure all headings are visible */
        h1, h2, h3, h4, h5, h6 {
            color: var(--text);
        }
        
        /* Ensure all paragraphs are visible */
        p {
            color: var(--text-muted);
        }
        
        /* Links */
        a {
            color: var(--accent);
            text-decoration: none;
        }
        
        a:hover {
            color: var(--accent-hover);
        }
        
        /* Badge styles */
        .badge {
            padding: 0.35rem 0.65rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        
        .badge.bg-success {
            background: rgba(76, 175, 80, 0.2) !important;
            color: #86efac !important;
        }
        
        .badge.bg-danger {
            background: rgba(244, 67, 54, 0.2) !important;
            color: #fca5a5 !important;
        }
        
        .badge.bg-warning {
            background: rgba(255, 193, 7, 0.2) !important;
            color: #ffd666 !important;
        }
        
        .badge.bg-info {
            background: rgba(33, 150, 243, 0.2) !important;
            color: #91caff !important;
        }
        
        .badge.bg-secondary {
            background: rgba(255, 255, 255, 0.1) !important;
            color: var(--text-muted) !important;
        }
        
        /* Form check (checkboxes and radios) */
        .form-check-input {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
        }
        
        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }
        
        .form-check-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 0.2rem var(--accent-glow);
        }
        
        .form-check-label {
            color: var(--text);
        }
        
        /* Invalid feedback */
        .is-invalid {
            border-color: #fca5a5 !important;
        }
        
        .invalid-feedback {
            color: #fca5a5;
        }
        
        /* HR separator */
        hr {
            border-color: var(--border);
            opacity: 1;
        }
        
        @media (max-width: 768px) {
            .store-nav .container {
                flex-direction: column;
                gap: 1rem;
            }
            .store-nav .nav-links {
                width: 100%;
                justify-content: center;
            }
            .store-main {
                padding: 2rem 0 3rem;
            }
        }
    </style>
    @stack('styles')
    @livewireStyles
</head>
<body>
    <nav class="store-nav">
        <div class="container">
            <a class="brand" href="{{ route('home') }}">SOLEFIT</a>
            <div class="nav-links">
                <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                <a class="{{ request()->routeIs('shop*') ? 'active' : '' }}" href="{{ route('shop.index') }}">Shop</a>
                @auth
                    <a class="{{ request()->routeIs('orders*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Orders</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}">Admin</a>
                    @elseif(auth()->user()->isStaff())
                        <a href="{{ route('admin.orders.index') }}">Staff Panel</a>
                    @endif
                    <a href="{{ route('cart.index') }}" class="cart-link">
                        <i class="fas fa-shopping-cart"></i>
                        Cart <span class="cart-count">{{ auth()->user()->cartItems()->count() }}</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="store-main">
        <div class="container">
            @if(session('success'))
                <div class="alert-store alert-store-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-store alert-store-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('warning'))
                <div class="alert-store alert-store-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    {{ session('warning') }}
                </div>
            @endif
            @if(session('info'))
                <div class="alert-store alert-store-info">
                    <i class="fas fa-info-circle"></i>
                    {{ session('info') }}
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    @livewireScripts
</body>
</html>
