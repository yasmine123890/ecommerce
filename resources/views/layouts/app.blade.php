<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'UrbanFlow – Modern Fashion')</title>
    
    <!-- Bootstrap 5 + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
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
            background: var(--white);
            color: var(--gray-800);
            line-height: 1.5;
        }
        
        /* Import Inter font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap');
        
        /* Navbar */
        .navbar {
            background: rgba(69, 25, 82, 0.95);
            backdrop-filter: blur(8px);
            box-shadow: 0 1px 2px rgba(0,0,0,0.04), 0 1px 3px rgba(0,0,0,0.03);
            padding: 0.75rem 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 0.5rem 0;
            background: rgba(69, 25, 82, 0.98);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        /* Navbar Brand */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--highlight) 0%, var(--accent) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            transition: transform 0.2s;
        }
        
        .navbar-brand:hover {
            transform: scale(1.02);
        }
        
        /* Navbar Links */
        .nav-link {
            font-weight: 500;
            color: var(--gray-200) !important;
            transition: all 0.2s;
            padding: 0.5rem 1rem !important;
            position: relative;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .nav-link i {
            font-size: 1rem;
            transition: transform 0.2s;
        }
        
        .nav-link:hover i {
            transform: translateY(-2px);
        }
        
        .nav-link:hover {
            color: var(--highlight) !important;
            transform: translateY(-1px);
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1rem;
            right: 1rem;
            height: 2px;
            background: var(--highlight);
            transform: scaleX(0);
            transition: transform 0.2s;
        }
        
        .nav-link:hover::after {
            transform: scaleX(1);
        }
        
        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -6px;
            right: -8px;
            background: var(--highlight);
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            padding: 0.2rem 0.45rem;
            border-radius: 50%;
            min-width: 18px;
            text-align: center;
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--secondary) 100%);
            border: none;
            padding: 0.625rem 1.5rem;
            border-radius: 2rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, var(--highlight) 0%, var(--accent) 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(174, 68, 90, 0.3);
        }
        
        .btn-outline-primary {
            border: 2px solid var(--accent);
            color: var(--accent);
            background: transparent;
            border-radius: 2rem;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--accent);
            border-color: transparent;
            color: white;
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer {
            background: var(--primary);
            color: var(--gray-300);
            padding: 4rem 0 2rem;
            margin-top: 2rem;
        }
        
        .footer h5 {
            font-weight: 600;
            margin-bottom: 1.25rem;
            color: var(--highlight);
        }
        
        .footer a {
            color: var(--gray-300);
            transition: color 0.2s;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: var(--highlight);
        }
        
        .footer .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: rgba(243, 159, 90, 0.2);
            border-radius: 50%;
            transition: all 0.2s;
            color: var(--highlight);
        }
        
        .footer .social-links a:hover {
            background: var(--highlight);
            color: var(--primary);
            transform: translateY(-2px);
        }
        
        .footer hr {
            border-color: rgba(243, 159, 90, 0.2);
            margin: 2rem 0;
        }
        
        /* Toast */
        .toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
        }
        
        /* Utility */
        .text-gradient {
            background: linear-gradient(135deg, var(--accent), var(--highlight));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.4rem;
            }
            
            .nav-link {
                padding: 0.5rem 0 !important;
            }
            
            .nav-link::after {
                left: 0;
                right: 0;
            }
            
            .footer {
                text-align: center;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                UrbanFlow
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('products.gender', 'men') }}">
                            <i class="fas fa-car-side me-1"></i>shoping
                        </a>
                    </li>
                    <a href="{{ route('orders.index') }}" class="nav-link">
    <i class="fas fa-bag-shopping"></i> Orders
</a>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">
                            <i class="fas fa-info-circle me-1"></i>About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">
                            <i class="fas fa-envelope me-1"></i>Contact
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item position-relative me-2">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                <i class="fas fa-shopping-cart"></i>
                                @php
                                    $cartCount = 0;
                                    if (auth()->user()->cart) {
                                        $cartCount = auth()->user()->cart->items->sum('quantity');
                                    }
                                @endphp
                                <span class="cart-badge" id="cart-count">{{ $cartCount }}</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-user me-2"></i> Profile</a></li>
                                @if(Auth::user()->isAdmin())
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>UrbanFlow</h5>
                    <p>Discover the latest fashion trends. Style for Men, Women, and Kids.</p>
                    <div class="social-links mt-3 d-flex gap-2">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('products.index') }}">Shop All</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                        @auth
                            <li><a href="{{ route('orders.index') }}">My Orders</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-envelope me-2"></i> hello@urbanflow.com</li>
                        <li><i class="fas fa-phone me-2"></i> +1 (800) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i> 456 Fashion Ave, NY 10001</li>
                    </ul>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p class="mb-0">&copy; {{ date('Y') }} UrbanFlow. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Toast Container -->
    <div class="toast-container">
        @if(session('success'))
            <div class="toast align-items-center text-white bg-success border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="fas fa-check-circle me-2"></i>{{ session('success') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="toast align-items-center text-white bg-danger border-0 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endif
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Toast auto-hide
        document.addEventListener('DOMContentLoaded', function() {
            var toasts = document.querySelectorAll('.toast');
            toasts.forEach(function(toast) {
                setTimeout(function() { toast.classList.remove('show'); }, 3000);
            });
        });
    </script>
    @stack('scripts')
</body>
</html>