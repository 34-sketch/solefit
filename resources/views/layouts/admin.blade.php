<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard — SOLEFIT')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Global UI Enhancements -->
    <link rel="stylesheet" href="{{ asset('css/global-enhancements.css') }}">
    
    <style>
        :root {
            --bg: #0c0c0c;
            --bg-card: #141414;
            --border: rgba(255,255,255,.08);
            --text: #fafafa;
            --text-muted: #d4d4d4;
            --accent: #ff3d00;
            --accent-hover: #e63500;
            --radius-md: 8px;
            --radius-lg: 12px;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        
        .admin-nav {
            background: rgba(12,12,12,.98);
            border-bottom: 1px solid var(--border);
            padding: 1rem 0;
        }
        
        .admin-nav .brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--text);
            text-decoration: none;
        }
        
        .admin-sidebar {
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            min-height: calc(100vh - 70px);
            padding: 2rem 0;
        }
        
        .admin-sidebar .nav-link {
            color: var(--text-muted);
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.2s;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: var(--accent);
            background: rgba(255,61,0,.08);
        }
        
        .admin-main {
            padding: 2rem;
        }
        
        .card-admin {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
        }
        
        .btn-admin-primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all 0.2s;
        }
        
        .btn-admin-primary:hover {
            background: var(--accent-hover);
            color: white;
        }
        
        .table-admin {
            color: var(--text);
            background: var(--bg-card);
        }
        
        .table-admin thead {
            border-bottom: 2px solid var(--border);
            background: var(--bg);
        }
        
        .table-admin thead th {
            color: var(--text) !important;
            font-weight: 600;
        }
        
        .table-admin td, .table-admin th {
            border-color: var(--border);
            padding: 1rem;
            color: var(--text) !important;
            background: transparent;
        }
        
        .table-admin tbody tr {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
        }
        
        .table-admin tbody tr:hover {
            background: rgba(255, 255, 255, 0.02);
        }
        
        .table-admin a {
            color: var(--accent);
        }
        
        .table-admin small {
            color: var(--text-muted) !important;
        }
        
        .table-admin strong {
            color: var(--text) !important;
        }
        
        /* Table wrapper */
        .table-responsive {
            background: var(--bg-card);
        }
        
        /* Form controls */
        .form-control, .form-select, textarea.form-control {
            background: var(--bg-card) !important;
            border: 1px solid var(--border) !important;
            color: var(--text) !important;
        }
        
        .form-control:focus, .form-select:focus, textarea.form-control:focus {
            background: var(--bg) !important;
            border-color: var(--accent) !important;
            color: var(--text) !important;
            box-shadow: 0 0 0 0.2rem var(--accent-glow) !important;
        }
        
        .form-control::placeholder {
            color: rgba(212, 212, 212, 0.5) !important;
        }
        
        .form-label {
            color: var(--text) !important;
            font-weight: 500;
        }
        
        .form-select option {
            background: var(--bg-card);
            color: var(--text);
        }
        
        .form-check-input {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
        }
        
        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
        }
        
        .form-check-label {
            color: var(--text) !important;
        }
        
        /* Text colors */
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        h1, h2, h3, h4, h5, h6 {
            color: var(--text);
        }
        
        p {
            color: var(--text-muted);
        }
        
        strong {
            color: var(--text);
        }
        
        /* Badges */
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
        
        /* Alerts */
        .alert {
            border-radius: var(--radius-md);
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.1);
            color: #86efac;
            border: 1px solid rgba(76, 175, 80, 0.3);
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.1);
            color: #fca5a5;
            border: 1px solid rgba(244, 67, 54, 0.3);
        }
        
        /* Button styles */
        .btn {
            font-weight: 500;
        }
        
        .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent);
        }
        
        .btn-outline-primary:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }
        
        .btn-outline-danger {
            color: #fca5a5;
            border-color: #fca5a5;
        }
        
        .btn-outline-danger:hover {
            background: #fca5a5;
            border-color: #fca5a5;
            color: var(--bg);
        }
        
        .btn-outline-secondary {
            color: var(--text-muted);
            border-color: var(--border);
        }
        
        .btn-outline-secondary:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--text-muted);
            color: var(--text);
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        
        /* Pagination */
        .pagination {
            --bs-pagination-color: var(--text);
            --bs-pagination-bg: var(--bg-card);
            --bs-pagination-border-color: var(--border);
            --bs-pagination-hover-color: white;
            --bs-pagination-hover-bg: var(--accent);
            --bs-pagination-hover-border-color: var(--accent);
            --bs-pagination-active-color: white;
            --bs-pagination-active-bg: var(--accent);
            --bs-pagination-active-border-color: var(--accent);
        }
        
        .page-link {
            color: var(--text) !important;
            background: var(--bg-card) !important;
            border-color: var(--border) !important;
        }
        
        .page-link:hover {
            color: white !important;
            background: var(--accent) !important;
            border-color: var(--accent) !important;
        }
        
        .page-item.active .page-link {
            color: white !important;
            background: var(--accent) !important;
            border-color: var(--accent) !important;
        }
        
        .page-item.disabled .page-link {
            color: var(--text-muted) !important;
            background: var(--bg-card) !important;
            opacity: 0.5;
        }
        
        /* Invalid feedback */
        .invalid-feedback {
            color: #fca5a5 !important;
        }
        
        .is-invalid {
            border-color: #fca5a5 !important;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="admin-nav">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.dashboard') }}" class="brand">SOLEFIT Admin</a>
                <div>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-light me-2">
                        <i class="fas fa-store"></i> View Store
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 admin-sidebar">
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            <i class="fas fa-box me-2"></i> Products
                        </a>
                    @endif
                    <a class="nav-link {{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart me-2"></i> Orders
                    </a>
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}">
                            <i class="fas fa-chart-line me-2"></i> Reports
                        </a>
                    @endif
                </nav>
            </div>
            
            <div class="col-md-10 admin-main">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
