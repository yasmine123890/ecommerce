@extends('layouts.app')

@section('title', 'UrbanFlow – Luxury Fashion Destination')

@section('content')
<!-- Hero Section - Full Screen with 3D Effect -->
<div class="hero-section">
    <div class="hero-bg"></div>
    
    <div class="hero-content-wrapper">
        <div class="container">
            <div class="row min-vh-100 align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <!-- Large Logo with Animation -->
                    <div class="hero-logo-wrapper mb-5" data-aos="zoom-in-down" data-aos-duration="1200">
                        <img src="{{ asset('imgs/logo.png') }}" alt="UrbanFlow" class="hero-logo">
                    </div>
                    
                    <h1 class="hero-main-title" data-aos="fade-up" data-aos-delay="300">
                        Define Your 
                        <span class="gradient-text">Identity</span>
                    </h1>
                    
                    <p class="hero-description" data-aos="fade-up" data-aos-delay="500">
                        Where luxury meets streetwear. Curated collections for the modern individual.
                    </p>
                    
                    <div class="hero-buttons" data-aos="fade-up" data-aos-delay="700">
                        <a href="{{ route('products.index') }}" class="btn-primary-luxury">
                            Explore Collection <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    </div>
                    
                    <div class="hero-stats mt-5 pt-4" data-aos="fade-up" data-aos-delay="900">
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <div class="stat-number">500+</div>
                                    <div class="stat-label">Premium Styles</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <div class="stat-number">50K+</div>
                                    <div class="stat-label">Happy Customers</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-item">
                                    <div class="stat-number">24/7</div>
                                    <div class="stat-label">Expert Support</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section - Modern Gradient Cards -->
<section class="categories-modern">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Collections</span>
            <h2 class="section-title-light">Shop by <span class="gradient-text">Category</span></h2>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="category-card-modern men-card">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Men's Collection</h3>
                        <p>Discover the latest in men's fashion</p>
                        <a href="{{ route('products.gender', 'men') }}" class="card-link">
                            Explore <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="category-card-modern women-card">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-female"></i>
                        </div>
                        <h3>Women's Collection</h3>
                        <p>Elegance meets contemporary style</p>
                        <a href="{{ route('products.gender', 'women') }}" class="card-link">
                            Explore <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="category-card-modern kids-card">
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-child"></i>
                        </div>
                        <h3>Kids' Collection</h3>
                        <p>Playful styles for little trendsetters</p>
                        <a href="{{ route('products.gender', 'kids') }}" class="card-link">
                            Explore <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-modern">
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

<!-- Trending Products -->
<section class="trending-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Trending Now</span>
            <h2 class="section-title-light">Most <span class="gradient-text">Wanted</span></h2>
        </div>
        
        <div class="row g-4">
            @php
                $featuredProducts = App\Models\Product::inRandomOrder()->limit(4)->get();
            @endphp
            @forelse($featuredProducts as $product)
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="product-card-modern">
                        <div class="product-image-modern">
                            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                            <div class="product-actions">
                                <button class="action-btn quick-view" data-id="{{ $product->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="action-btn add-to-cart" data-id="{{ $product->id }}">
                                    <i class="fas fa-shopping-bag"></i>
                                </button>
                            </div>
                        </div>
                        <div class="product-info-modern">
                            <h5>{{ $product->name }}</h5>
                            <p class="product-brand">{{ $product->brand ?? 'UrbanFlow' }}</p>
                            <div class="product-price">
                                <span class="current-price">${{ number_format($product->price, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>Products coming soon...</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('products.index') }}" class="btn-view-all">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-modern">
    <div class="container">
        <div class="newsletter-wrapper" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h3>Join the UrbanFlow Community</h3>
                    <p>Get exclusive access to new drops, special offers, and style inspiration.</p>
                </div>
                <div class="col-lg-6">
                    <form class="newsletter-form-modern">
                        <div class="input-group-modern">
                            <input type="email" placeholder="Enter your email address">
                            <button type="submit">Subscribe <i class="fas fa-paper-plane ms-2"></i></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Hero Section - Modern */
.hero-section {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    background: #0a0a0a;
}

.hero-bg {
    position: absolute;
    inset: 0;
    background: url('{{ asset('imgs/welcome-bg.jpeg') }}') no-repeat center center;
    background-size: cover;
    opacity: 0.4;
    transform: scale(1.1);
    animation: slowZoom 20s ease-in-out infinite alternate;
}

@keyframes slowZoom {
    0% { transform: scale(1); }
    100% { transform: scale(1.1); }
}

.hero-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.85) 0%, rgba(69,25,82,0.8) 100%);
    z-index: 1;
}

.hero-content-wrapper {
    position: relative;
    z-index: 2;
    min-height: 100vh;
    display: flex;
    align-items: center;
}

.hero-logo-wrapper {
    position: relative;
}

.hero-logo {
    max-height: 180px;
    width: auto;
    filter: drop-shadow(0 10px 30px rgba(0,0,0,0.5));
    transition: all 0.3s ease;
}

.hero-logo:hover {
    transform: scale(1.05);
}

.hero-main-title {
    font-size: 5.5rem;
    font-weight: 800;
    color: white;
    margin-bottom: 1.5rem;
    letter-spacing: -0.02em;
    line-height: 1.1;
}

.gradient-text {
    background: linear-gradient(135deg, #F39F5A 0%, #AE445A 50%, #662549 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}

.hero-description {
    font-size: 1.2rem;
    color: rgba(255,255,255,0.8);
    max-width: 600px;
    margin: 0 auto 2rem;
    line-height: 1.6;
}

.hero-buttons {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-primary-luxury {
    display: inline-flex;
    align-items: center;
    padding: 1rem 2.5rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s;
    border: none;
    position: relative;
    overflow: hidden;
}

.btn-primary-luxury::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
    transition: left 0.5s;
}

.btn-primary-luxury:hover::before {
    left: 100%;
}

.btn-primary-luxury:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(174,68,90,0.4);
}

/* Hero Stats */
.hero-stats {
    border-top: 1px solid rgba(255,255,255,0.1);
}

.stat-item {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 700;
    color: #F39F5A;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.6);
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* Section Header */
.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-tag {
    display: inline-block;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #F39F5A;
    margin-bottom: 1rem;
}

.section-title-light {
    font-size: 2.8rem;
    font-weight: 700;
    color: #1a1a2e;
}

/* Category Cards - Brand Matching Colors */
.categories-modern {
    padding: 80px 0;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.category-card-modern {
    position: relative;
    height: 450px;
    border-radius: 20px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.5s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

/* Men Card - Dark Purple to Burgundy */
.men-card {
    background: linear-gradient(135deg, #451952 0%, #662549 100%);
}

/* Women Card - Burgundy to Rose */
.women-card {
    background: linear-gradient(135deg, #662549 0%, #AE445A 100%);
}

/* Kids Card - Rose to Orange */
.kids-card {
    background: linear-gradient(135deg, #AE445A 0%, #F39F5A 100%);
}

.card-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 2rem;
    z-index: 2;
    color: white;
    transform: translateY(20px);
    transition: all 0.3s;
}

.category-card-modern:hover .card-content {
    transform: translateY(0);
}

.card-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    color: rgba(255,255,255,0.9);
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

.card-content h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.card-content p {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 1rem;
}

.card-link {
    color: white;
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
    background: rgba(255,255,255,0.2);
    padding: 0.5rem 1rem;
    border-radius: 50px;
}

.card-link:hover {
    gap: 12px;
    background: rgba(243,159,90,0.9);
    color: #451952;
    transform: translateX(5px);
}

/* Features Section */
.features-modern {
    padding: 60px 0;
    background: white;
}

.feature-card {
    text-align: center;
    padding: 2rem;
    transition: all 0.3s;
    background: #f8f9fa;
    border-radius: 20px;
}

.feature-card:hover {
    transform: translateY(-5px);
    background: linear-gradient(135deg, #45195210, #AE445A10);
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.feature-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #F39F5A20, #AE445A20);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #AE445A;
    transition: all 0.3s;
}

.feature-card:hover .feature-icon {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    transform: scale(1.1);
}

.feature-card h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #1a1a2e;
}

.feature-card p {
    color: #6c757d;
    font-size: 0.9rem;
}

/* Trending Products */
.trending-section {
    padding: 80px 0;
    background: #f8f9fa;
}

.product-card-modern {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.4s;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.product-card-modern:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
}

.product-image-modern {
    position: relative;
    overflow: hidden;
    height: 300px;
}

.product-image-modern img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.product-card-modern:hover .product-image-modern img {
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

.product-card-modern:hover .product-actions {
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
    background: #F39F5A;
    color: white;
    transform: scale(1.1);
}

.product-info-modern {
    padding: 1.5rem;
    text-align: center;
}

.product-info-modern h5 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: #1a1a2e;
}

.product-brand {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0.5rem;
}

.current-price {
    font-size: 1.2rem;
    font-weight: 700;
    color: #AE445A;
}

.btn-view-all {
    display: inline-flex;
    align-items: center;
    padding: 0.8rem 2rem;
    background: transparent;
    color: #451952;
    text-decoration: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s;
    border: 2px solid #451952;
}

.btn-view-all:hover {
    background: #451952;
    color: white;
    transform: translateY(-2px);
}

/* Newsletter Section */
.newsletter-modern {
    padding: 80px 0;
    background: linear-gradient(135deg, #451952, #662549);
    margin-bottom: 0;
}

.newsletter-wrapper {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 3rem;
    border: 1px solid rgba(255,255,255,0.2);
}

.newsletter-wrapper h3 {
    color: white;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.newsletter-wrapper p {
    color: rgba(255,255,255,0.8);
    margin-bottom: 0;
}

.input-group-modern {
    display: flex;
    gap: 1rem;
}

.input-group-modern input {
    flex: 1;
    padding: 1rem 1.5rem;
    border: none;
    border-radius: 50px;
    background: white;
    font-size: 1rem;
}

.input-group-modern button {
    padding: 1rem 2rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.input-group-modern button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-main-title {
        font-size: 2.5rem;
    }
    
    .hero-logo {
        max-height: 100px;
    }
    
    .section-title-light {
        font-size: 2rem;
    }
    
    .category-card-modern {
        height: 350px;
    }
    
    .newsletter-wrapper {
        text-align: center;
        padding: 2rem;
    }
    
    .input-group-modern {
        flex-direction: column;
        margin-top: 1rem;
    }
    
    .hero-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .hero-buttons a {
        width: 80%;
        justify-content: center;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 1000,
        offset: 100,
        easing: 'ease-out-cubic'
    });
</script>
@endpush