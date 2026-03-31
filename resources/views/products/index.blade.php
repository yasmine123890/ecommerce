@extends('layouts.app')

@section('title', 'Shop by Gender - UrbanFlow')

@section('content')
<!-- Hero Section -->
<div class="gender-hero">
    <div class="gender-hero-bg"></div>
    <div class="container">
        <div class="row min-vh-50 align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <span class="hero-badge" data-aos="fade-up">CHOOSE YOUR STYLE</span>
                <h1 class="display-2 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">Shop by <span class="gradient-text">Gender</span></h1>
                <p class="lead fs-4" data-aos="fade-up" data-aos-delay="200">Discover collections tailored to your unique style</p>
            </div>
        </div>
    </div>
</div>

<!-- Gender Cards Section -->
<section class="gender-cards-section">
    <div class="container">
        <div class="row g-5">
            <!-- Men Card -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="gender-card men-card" onclick="location.href='{{ route('products.gender.men') }}'">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Men</h3>
                        <p>Modern fits, timeless style</p>
                        <div class="card-categories">
                            <span>Clothing</span>
                            <span>Shoes</span>
                            <span>Accessories</span>
                        </div>
                        <div class="card-arrow">
                            Explore Collection <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Women Card -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="gender-card women-card" onclick="location.href='{{ route('products.gender.women') }}'">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-female"></i>
                        </div>
                        <h3>Women</h3>
                        <p>Elegance redefined</p>
                        <div class="card-categories">
                            <span>Clothing</span>
                            <span>Shoes</span>
                            <span>Accessories</span>
                        </div>
                        <div class="card-arrow">
                            Explore Collection <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kids Card -->
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="gender-card kids-card" onclick="location.href='{{ route('products.gender.kids') }}'">
                    <div class="card-overlay"></div>
                    <div class="card-content">
                        <div class="card-icon">
                            <i class="fas fa-child"></i>
                        </div>
                        <h3>Kids</h3>
                        <p>Playful & comfortable</p>
                        <div class="card-categories">
                            <span>Clothing</span>
                            <span>Shoes</span>
                            <span>Accessories</span>
                        </div>
                        <div class="card-arrow">
                            Explore Collection <i class="fas fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Collections -->
<section class="featured-collections">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Featured</span>
            <h2 class="section-title">Trending <span class="gradient-text">Categories</span></h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="featured-card" onclick="location.href='{{ route('products.gender.men') }}?type=clothing'">
                    <div class="featured-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h4>Men's Clothing</h4>
                    <p>Premium fabrics & modern designs</p>
                    <span class="featured-link">Shop Now →</span>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="featured-card" onclick="location.href='{{ route('products.gender.women') }}?type=shoes'">
                    <div class="featured-icon">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <h4>Women's Footwear</h4>
                    <p>Style meets comfort</p>
                    <span class="featured-link">Shop Now →</span>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="featured-card" onclick="location.href='{{ route('products.gender.kids') }}?type=accessories'">
                    <div class="featured-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h4>Kids Accessories</h4>
                    <p>Complete the look</p>
                    <span class="featured-link">Shop Now →</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="container">
        <div class="newsletter-wrapper" data-aos="zoom-in">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h3>Join the UrbanFlow Community</h3>
                    <p>Get exclusive access to new drops and special offers</p>
                </div>
                <div class="col-lg-5">
                    <form class="newsletter-form">
                        <div class="input-group">
                            <input type="email" placeholder="Your email address">
                            <button type="submit">Subscribe</button>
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
/* Hero Section */
.gender-hero {
    position: relative;
    min-height: 50vh;
    overflow: hidden;
}

.gender-hero-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #1a0f2a 0%, #2a1a3a 100%);
    z-index: 0;
}

.gender-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset('imgs/gender-hero.jpg') }}') center/cover;
    opacity: 0.15;
    z-index: 1;
}

.gender-hero .container {
    position: relative;
    z-index: 2;
}

.hero-badge {
    display: inline-block;
    padding: 0.5rem 1.2rem;
    background: rgba(243, 159, 90, 0.15);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 50px;
    font-size: 0.75rem;
    letter-spacing: 2px;
    margin-bottom: 1.5rem;
}

/* Gender Cards Section */
.gender-cards-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 100%);
}

.gender-card {
    position: relative;
    height: 480px;
    border-radius: 24px;
    overflow: hidden;
    cursor: pointer;
    transition: all 0.4s ease;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
}

.gender-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
}

.card-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    transition: all 0.4s;
}

/* Men Card */
.men-card .card-overlay {
    background: linear-gradient(135deg, #451952 0%, #662549 100%);
}

.men-card:hover .card-overlay {
    background: linear-gradient(135deg, #5a2a6e 0%, #7a3a5e 100%);
}

/* Women Card */
.women-card .card-overlay {
    background: linear-gradient(135deg, #662549 0%, #AE445A 100%);
}

.women-card:hover .card-overlay {
    background: linear-gradient(135deg, #7a3a5e 0%, #c55a74 100%);
}

/* Kids Card */
.kids-card .card-overlay {
    background: linear-gradient(135deg, #AE445A 0%, #F39F5A 100%);
}

.kids-card:hover .card-overlay {
    background: linear-gradient(135deg, #c55a74 0%, #ffb57a 100%);
}

.card-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 2rem;
    z-index: 2;
    color: white;
    text-align: center;
}

.card-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: rgba(255, 255, 255, 0.9);
}

.card-content h3 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.card-content p {
    font-size: 0.9rem;
    opacity: 0.9;
    margin-bottom: 1.2rem;
}

.card-categories {
    display: flex;
    justify-content: center;
    gap: 0.75rem;
    flex-wrap: wrap;
    margin-bottom: 1.8rem;
}

.card-categories span {
    font-size: 0.75rem;
    padding: 0.35rem 1rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    backdrop-filter: blur(5px);
    font-weight: 500;
}

.card-arrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.9rem;
    font-weight: 600;
    padding: 0.6rem 1.2rem;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50px;
    transition: all 0.3s;
    width: fit-content;
    margin: 0 auto;
}

.gender-card:hover .card-arrow {
    background: rgba(255, 255, 255, 0.3);
    gap: 0.8rem;
}

.card-arrow i {
    transition: transform 0.3s;
}

.card-arrow:hover i {
    transform: translateX(5px);
}

/* Featured Collections */
.featured-collections {
    padding: 80px 0;
    background: linear-gradient(135deg, #1a1a2e 0%, #0f0f1a 100%);
}

.section-header {
    text-align: center;
    margin-bottom: 3rem;
}

.section-tag {
    display: inline-block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #F39F5A;
    margin-bottom: 1rem;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: white;
}

.featured-card {
    text-align: center;
    padding: 2rem;
    background: rgba(69, 25, 82, 0.3);
    border-radius: 20px;
    border: 1px solid rgba(243, 159, 90, 0.2);
    transition: all 0.3s;
    cursor: pointer;
    backdrop-filter: blur(10px);
}

.featured-card:hover {
    transform: translateY(-8px);
    background: rgba(69, 25, 82, 0.5);
    border-color: rgba(243, 159, 90, 0.4);
}

.featured-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 1rem;
    background: linear-gradient(135deg, rgba(243, 159, 90, 0.2), rgba(174, 68, 90, 0.2));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: #F39F5A;
}

.featured-card h4 {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: white;
}

.featured-card p {
    color: rgba(255, 255, 255, 0.6);
    font-size: 0.85rem;
    margin-bottom: 1rem;
}

.featured-link {
    color: #F39F5A;
    font-size: 0.85rem;
    font-weight: 600;
    transition: all 0.3s;
}

.featured-card:hover .featured-link {
    letter-spacing: 1px;
}

/* Newsletter Section */
.newsletter-section {
    padding: 80px 0;
    background: linear-gradient(135deg, #451952, #662549);
}

.newsletter-wrapper {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(10px);
    border-radius: 24px;
    padding: 3rem;
    border: 1px solid rgba(243, 159, 90, 0.3);
}

.newsletter-wrapper h3 {
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.newsletter-wrapper p {
    color: rgba(255, 255, 255, 0.8);
    margin-bottom: 0;
}

.newsletter-form .input-group {
    display: flex;
    gap: 0.5rem;
}

.newsletter-form input {
    flex: 1;
    padding: 0.9rem 1.2rem;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 50px;
    color: white;
    font-size: 0.9rem;
}

.newsletter-form input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.newsletter-form input:focus {
    outline: none;
    border-color: #F39F5A;
}

.newsletter-form button {
    padding: 0.9rem 2rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.newsletter-form button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(243, 159, 90, 0.3);
}

/* Responsive */
@media (max-width: 768px) {
    .gender-card {
        height: 400px;
    }
    
    .card-content h3 {
        font-size: 1.5rem;
    }
    
    .section-title {
        font-size: 1.8rem;
    }
    
    .newsletter-wrapper {
        text-align: center;
        padding: 2rem;
    }
    
    .newsletter-form .input-group {
        flex-direction: column;
        margin-top: 1rem;
    }
    
    .hero-badge {
        font-size: 0.7rem;
    }
    
    .card-categories span {
        font-size: 0.7rem;
        padding: 0.25rem 0.8rem;
    }
}
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({
        once: true,
        duration: 800,
        offset: 100,
        easing: 'ease-out-cubic'
    });
</script>
@endpush