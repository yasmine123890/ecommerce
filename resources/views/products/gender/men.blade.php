@extends('layouts.app')

@section('title', 'Men Collection - UrbanFlow')

@section('content')
    <!-- Hero Section -->
    <div class="gender-hero men-hero">
        <div class="gender-hero-bg"></div>
        <div class="container">
            <div class="row min-vh-40 align-items-center py-5">
                <div class="col-lg-8 mx-auto text-center text-white">
                    <span class="hero-badge">MEN'S COLLECTION</span>
                    <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">Men's <span class="gradient-text">Style</span>
                    </h1>
                    <p class="lead fs-4" data-aos="fade-up" data-aos-delay="200">Elevate your style with our curated
                        menswear</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section -->
    <section class="filter-section py-4">
        <div class="container">
            <div class="filter-wrapper">
                <div class="row align-items-center g-3">
                    <div class="col-lg-4">
                        <div class="search-box">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" id="search-input" class="form-control search-input"
                                    placeholder="Search products...">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="category-filters">
                            <button class="filter-btn active" data-filter="all">All</button>
                            <button class="filter-btn" data-filter="clothing">Clothing</button>
                            <button class="filter-btn" data-filter="shoes">Shoes</button>
                            <button class="filter-btn" data-filter="accessories">Accessories</button>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="sort-options">
                            <select class="sort-select" id="sort-products">
                                <option value="newest">Newest First</option>
                                <option value="price_asc">Price: Low to High</option>
                                <option value="price_desc">Price: High to Low</option>
                                <option value="name_asc">Name: A to Z</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section class="products-section py-5">
        <div class="container">
            <div class="row g-4" id="products-container">
                @php
                    $menProducts = App\Models\Product::where('gender', 'men')->get();
                @endphp

                @forelse($menProducts as $product)
                    <div class="col-lg-3 col-md-6 product-item" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}"
                        data-category="{{ $product->category_type }}" data-price="{{ $product->price }}"
                        data-name="{{ strtolower($product->name) }}" data-description="{{ strtolower($product->description) }}">
                        <div class="product-card" onclick="window.location.href='{{ route('products.show', $product->id) }}'">
                            <div class="product-image">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                                <div class="product-actions">
                                    <button class="action-btn quick-view" data-id="{{ $product->id }}"
                                        onclick="window.location.href='{{ route('products.show', $product->id) }}'">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="action-btn add-to-cart" data-id="{{ $product->id }}"
                                        onclick="event.stopPropagation()">
                                        <i class="fas fa-shopping-bag"></i>
                                    </button>
                                </div>
                                @if($loop->index < 2)
                                    <span class="product-badge">New</span>
                                @endif
                            </div>
                            <div class="product-info">
                                <h5>{{ $product->name }}</h5>
                                <p class="product-brand">{{ $product->brand ?? 'UrbanFlow' }}</p>
                                <div class="product-price">
                                    <span class="current-price">${{ number_format($product->price, 2) }}</span>
                                </div>
                                <div class="product-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half-alt"></i>
                                    <span>(24)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="fas fa-tshirt fa-4x mb-3" style="color: #F39F5A;"></i>
                            <h3>No Products Yet</h3>
                            <p>Check back soon for new arrivals!</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- No Results Message -->
            <div id="no-results" class="text-center py-5" style="display: none;">
                <div class="empty-state">
                    <i class="fas fa-search fa-4x mb-3" style="color: #F39F5A;"></i>
                    <h3>No Products Found</h3>
                    <p>Try searching with different keywords or browse other categories.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-truck-fast"></i>
                        </div>
                        <h4>Free Shipping</h4>
                        <p>On orders over $100</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-undo-alt"></i>
                        </div>
                        <h4>Easy Returns</h4>
                        <p>30-day return policy</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Secure Payment</h4>
                        <p>100% secure transactions</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h4>Premium Quality</h4>
                        <p>Luxury materials</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('styles')
    <style>
        /* Hero Section */
        .gender-hero {
            position: relative;
            min-height: 40vh;
            overflow: hidden;
        }

        .gender-hero-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #451952 0%, #662549 100%);
            z-index: 0;
        }

        .men-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url('{{ asset('imgs/men-hero.jpg') }}') center/cover;
            opacity: 0.3;
            z-index: 1;
        }

        .gender-hero .container {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            padding: 0.5rem 1.2rem;
            background: rgba(243, 159, 90, 0.2);
            border: 1px solid rgba(243, 159, 90, 0.5);
            border-radius: 50px;
            font-size: 0.75rem;
            letter-spacing: 2px;
            margin-bottom: 1rem;
        }

        /* Filter Section */
        .filter-section {
            background: linear-gradient(135deg, #1f142e 0%, #2a1a3a 100%);
            border-bottom: 1px solid rgba(243, 159, 90, 0.2);
            position: sticky;
            top: 70px;
            z-index: 99;
        }

        .filter-wrapper {
            padding: 1rem 0;
        }

        .search-input {
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            color: white;
            padding: 0.6rem 1rem;
        }

        .search-input:focus {
            background: rgba(69, 25, 82, 0.6);
            border-color: #F39F5A;
            box-shadow: none;
            color: white;
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .category-filters {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1.5rem;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 50px;
            color: rgba(255, 255, 255, 0.8);
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: linear-gradient(135deg, #F39F5A, #AE445A);
            border-color: transparent;
            color: white;
        }

        .sort-select {
            padding: 0.5rem 1rem;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 50px;
            color: white;
            cursor: pointer;
            width: 100%;
        }

        .sort-select option {
            background: #2a1a3a;
        }

        /* Products Section */
        .products-section {
            background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
            min-height: 60vh;
        }

        .product-card {
            background: rgba(69, 25, 82, 0.4);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s;
            border: 1px solid rgba(243, 159, 90, 0.2);
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-10px);
            background: rgba(69, 25, 82, 0.6);
            border-color: rgba(243, 159, 90, 0.4);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .product-image {
            position: relative;
            overflow: hidden;
            height: 280px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image img {
            transform: scale(1.1);
        }

        .product-actions {
            position: absolute;
            bottom: -50px;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            gap: 1rem;
            padding: 1rem;
            transition: bottom 0.3s;
        }

        .product-card:hover .product-actions {
            bottom: 0;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: #451952;
        }

        .action-btn:hover {
            background: linear-gradient(135deg, #F39F5A, #AE445A);
            color: white;
            transform: scale(1.1);
        }

        .product-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: linear-gradient(135deg, #F39F5A, #AE445A);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .product-info {
            padding: 1.2rem;
            text-align: center;
        }

        .product-info h5 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: white;
        }

        .product-brand {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 0.5rem;
        }

        .current-price {
            font-size: 1.1rem;
            font-weight: 700;
            color: #F39F5A;
        }

        .product-rating {
            font-size: 0.8rem;
            color: #F39F5A;
            margin-top: 0.5rem;
        }

        .product-rating span {
            color: rgba(255, 255, 255, 0.5);
            margin-left: 0.25rem;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background: rgba(69, 25, 82, 0.4);
            border-radius: 20px;
            border: 1px solid rgba(243, 159, 90, 0.2);
        }

        .empty-state h3 {
            color: white;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: rgba(255, 255, 255, 0.7);
        }

        /* Features Section */
        .features-section {
            background: linear-gradient(135deg, #1f142e 0%, #2a1a3a 100%);
            border-top: 1px solid rgba(243, 159, 90, 0.2);
        }

        .feature-card {
            text-align: center;
            padding: 1.5rem;
            background: rgba(69, 25, 82, 0.3);
            border-radius: 15px;
            transition: all 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(69, 25, 82, 0.5);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, #F39F5A20, #AE445A20);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #F39F5A;
        }

        .feature-card h4 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: white;
        }

        .feature-card p {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .category-filters {
                justify-content: center;
                margin-bottom: 1rem;
            }

            .filter-btn {
                padding: 0.4rem 1rem;
                font-size: 0.85rem;
            }

            .product-image {
                height: 220px;
            }

            .filter-section {
                top: 60px;
            }

            .search-box {
                margin-bottom: 0.5rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const products = document.querySelectorAll('.product-item');
            const searchInput = document.getElementById('search-input');
            const sortSelect = document.getElementById('sort-products');
            const productsContainer = document.getElementById('products-container');
            const noResultsDiv = document.getElementById('no-results');

            let currentFilter = 'all';
            let currentSearch = '';

            // Function to filter and search products
            function filterProducts() {
                let visibleCount = 0;

                products.forEach(product => {
                    const category = product.dataset.category;
                    const name = product.dataset.name;
                    const description = product.dataset.description;

                    // Check filter
                    const matchesFilter = currentFilter === 'all' || category === currentFilter;

                    // Check search
                    const searchTerm = currentSearch.toLowerCase();
                    const matchesSearch = searchTerm === '' ||
                        name.includes(searchTerm) ||
                        (description && description.includes(searchTerm));

                    if (matchesFilter && matchesSearch) {
                        product.style.display = 'block';
                        visibleCount++;
                    } else {
                        product.style.display = 'none';
                    }
                });

                // Show/hide no results message
                if (visibleCount === 0) {
                    noResultsDiv.style.display = 'block';
                } else {
                    noResultsDiv.style.display = 'none';
                }
            }

            // Filter button click handlers
            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    filterBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    currentFilter = btn.dataset.filter;
                    filterProducts();
                });
            });

            // Search input handler
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    currentSearch = e.target.value;
                    filterProducts();
                });
            }

            // Sort functionality
            if (sortSelect) {
                sortSelect.addEventListener('change', () => {
                    const productsArray = Array.from(products);
                    const sortValue = sortSelect.value;

                    productsArray.sort((a, b) => {
                        if (sortValue === 'price_asc') {
                            return parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
                        } else if (sortValue === 'price_desc') {
                            return parseFloat(b.dataset.price) - parseFloat(a.dataset.price);
                        } else if (sortValue === 'name_asc') {
                            return a.dataset.name.localeCompare(b.dataset.name);
                        }
                        return 0;
                    });

                    productsArray.forEach(product => {
                        productsContainer.appendChild(product);
                    });
                });
            }

            // Add to cart functionality
            document.querySelectorAll('.add-to-cart').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const productId = this.dataset.id;
                    console.log('Added product:', productId);
                    showToast('Product added to cart!');
                });
            });

            // Quick view functionality
            document.querySelectorAll('.quick-view').forEach(button => {
                button.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const productId = this.dataset.id;
                    console.log('Quick view:', productId);
                });
            });

            function showToast(message) {
                const toast = document.createElement('div');
                toast.className = 'toast-notification';
                toast.innerHTML = `
                    <div class="toast-content">
                        <i class="fas fa-check-circle"></i>
                        <span>${message}</span>
                    </div>
                `;
                toast.style.cssText = `
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    background: linear-gradient(135deg, #F39F5A, #AE445A);
                    color: white;
                    padding: 12px 24px;
                    border-radius: 50px;
                    z-index: 9999;
                    animation: slideIn 0.3s ease;
                    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
                `;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 3000);
            }

            // Add animation style
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
@endpush