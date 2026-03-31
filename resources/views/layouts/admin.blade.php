<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UrbanFlow Admin')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root {
            --sidebar-width: 280px;
            --primary: #451952;
            --secondary: #662549;
            --accent: #AE445A;
            --highlight: #F39F5A;
            --white: #ffffff;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-800: #1f2937;
        }
        
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, var(--gray-100) 0%, var(--gray-50) 100%);
        }
        
        /* Import Inter font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');
        
        .wrapper {
            display: flex;
            width: 100%;
        }
        
        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 999;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            transition: all 0.3s;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        #sidebar .sidebar-header {
            padding: 1.8rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid rgba(243, 159, 90, 0.2);
            margin-bottom: 1rem;
        }
        
        #sidebar .sidebar-header h3 {
            font-weight: 800;
            font-size: 1.5rem;
            margin: 0;
            background: linear-gradient(135deg, var(--highlight) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        #sidebar .sidebar-header i {
            background: linear-gradient(135deg, var(--highlight), var(--accent));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        #sidebar ul.components {
            padding: 0;
        }
        
        #sidebar ul li {
            margin: 0.25rem 1rem;
        }
        
        #sidebar ul li a {
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            font-weight: 500;
            border-radius: 12px;
        }
        
        #sidebar ul li a:hover {
            background: rgba(243, 159, 90, 0.2);
            color: var(--highlight);
            transform: translateX(5px);
        }
        
        #sidebar ul li.active > a {
            background: linear-gradient(135deg, rgba(243, 159, 90, 0.25), rgba(174, 68, 90, 0.25));
            color: var(--highlight);
            border-left: 3px solid var(--highlight);
        }
        
        #sidebar ul li a i {
            width: 24px;
            font-size: 1.1rem;
        }
        
        /* Content */
        #content {
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
        }
        
        /* Navbar */
        .navbar {
            padding: 1rem 1.5rem;
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-bottom: 1px solid var(--gray-200);
        }
        
        .btn-sidebar {
            background: linear-gradient(135deg, var(--highlight), var(--accent));
            border: none;
            color: white;
            transition: all 0.3s;
            border-radius: 10px;
            padding: 0.5rem 1rem;
        }
        
        .btn-sidebar:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(243, 159, 90, 0.3);
        }
        
        /* Cards */
        .stat-card {
            border: none;
            border-radius: 20px;
            background: var(--white);
            transition: all 0.3s;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(69, 25, 82, 0.1);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, rgba(243, 159, 90, 0.15), rgba(174, 68, 90, 0.15));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--accent);
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: var(--gray-600);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--secondary));
            border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--highlight), var(--accent));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(174, 68, 90, 0.3);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--accent);
            color: var(--accent);
            border-radius: 10px;
            transition: all 0.3s;
        }
        
        .btn-outline-primary:hover {
            background: linear-gradient(135deg, var(--accent), var(--secondary));
            color: white;
            border-color: transparent;
        }
        
        /* Badges */
        .badge-status {
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .badge-pending {
            background: rgba(243, 159, 90, 0.2);
            color: var(--highlight);
        }
        
        .badge-processing {
            background: rgba(174, 68, 90, 0.2);
            color: var(--accent);
        }
        
        .badge-shipped {
            background: rgba(102, 37, 73, 0.2);
            color: var(--secondary);
        }
        
        .badge-delivered {
            background: rgba(69, 25, 82, 0.2);
            color: var(--primary);
        }
        
        /* Tables */
        .table {
            vertical-align: middle;
        }
        
        .table thead th {
            background: var(--gray-50);
            color: var(--gray-800);
            font-weight: 600;
            border-bottom: 2px solid var(--gray-200);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }
            #sidebar.active {
                margin-left: 0;
            }
            #content {
                width: 100%;
                margin-left: 0;
            }
            #content.active {
                margin-left: 280px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-store me-2"></i>UrbanFlow</h3>
                <p class="small text-white-50 mb-0 mt-2">Admin Dashboard</p>
            </div>
            <ul class="list-unstyled components">
                <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.products.index') }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.categories.index') }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                </li>
                <li class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}" target="_blank">
                        <i class="fas fa-eye"></i> View Store
                    </a>
                </li>
                @auth
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link w-100 text-start" style="text-decoration: none; padding: 0.75rem 1rem; color: rgba(255,255,255,0.8); border-radius: 12px;">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                @endauth
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapse" class="btn btn-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="ms-auto">
                        @auth
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-end">
                                    <div class="fw-semibold text-dark">{{ Auth::user()->name }}</div>
                                    <small class="text-muted">Administrator</small>
                                </div>
                                <div class="rounded-circle bg-gradient d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--highlight), var(--accent));">
                                    <i class="fas fa-user text-white"></i>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary">Login</a>
                        @endauth
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('active');
                $('#content').toggleClass('active');
            });
        });
    </script>
    @stack('scripts')
</body>
</html>