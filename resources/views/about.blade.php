@extends('layouts.app')

@section('title', 'About Us - UrbanFlow')

@section('content')




<!-- Story Section -->
<section class="story-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="section-tag">Our Journey</span>
                <h2 class="display-5 fw-bold mb-4">Born in <span class="gradient-text">2024</span></h2>
                <p class="lead mb-4">UrbanFlow started with a simple idea: fashion should be accessible, authentic, and expressive.</p>
                <p>What began as a small boutique has grown into a global community of trendsetters who refuse to follow the ordinary. We curate collections that speak to the soul of the modern individual—bold, confident, and unapologetically unique.</p>
                <div class="mt-4">
                    <div class="stat-number-inline">
                        <span class="number">500+</span>
                        <span class="label">Products</span>
                    </div>
                    <div class="stat-number-inline">
                        <span class="number">50K+</span>
                        <span class="label">Customers</span>
                    </div>
                    <div class="stat-number-inline">
                        <span class="number">30+</span>
                        <span class="label">Brands</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="story-image">
                    <img src="{{ asset('imgs/logo-designed.png') }}" alt="Our Story" class="img-fluid rounded-4 shadow-lg">
                    <div class="image-overlay"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Mission & Vision -->
<section class="mission-section py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6" data-aos="fade-right">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To empower individuals to express their unique identity through exceptional fashion that blends luxury with streetwear culture.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
                <div class="mission-card">
                    <div class="mission-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become the most sought-after fashion destination for the modern generation, redefining style standards globally.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Founder Section -->
<section class="founder-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="founder-image">
                    <img src="{{ asset('imgs/logo.png') }}" alt="Yasmin Mahmoud" class="img-fluid rounded-4 shadow-lg">
                </div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <span class="section-tag">Meet the Founder</span>
                <h2 class="display-5 fw-bold mb-4">Yasmin <span class="gradient-text">Mahmoud</span></h2>
                <p class="lead mb-4">"Fashion is not just what you wear, it's how you feel."</p>
                <p>Yasmin Mahmoud, the creative force behind UrbanFlow, started her journey with a passion for style and a vision to create a brand that celebrates individuality. With years of experience in the fashion industry, she curates collections that blend contemporary trends with timeless elegance.</p>
                <p>Her mission is to make high-quality fashion accessible to everyone while promoting sustainability and ethical practices. Under her leadership, UrbanFlow has become a destination for those who want to express their unique personality through what they wear.</p>
                <div class="founder-contact mt-4">
                    <a href="mailto:yasmimemahmoud890@gmail.com" class="founder-email">
                        <i class="fas fa-envelope me-2"></i> yasmimemahmoud890@gmail.com
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="values-section py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag">What We Believe</span>
            <h2 class="display-5 fw-bold" style="color: #F39F5A">Our Core <span >Values</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-gem"></i>
                    </div>
                    <h4>Authenticity</h4>
                    <p>We stay true to our roots and celebrate individuality in every piece we curate.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h4>Sustainability</h4>
                    <p>Committed to ethical practices and reducing our environmental footprint.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Community</h4>
                    <p>Building a family of like-minded individuals who inspire each other.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* About Hero */
.about-hero {
    position: relative;
    min-height: 50vh;
    overflow: hidden;
}

.about-hero-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #451952 0%, #662549 100%);
    z-index: 0;
}

.about-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset('imgs/about-bg.jpg') }}') center/cover;
    opacity: 0.2;
    z-index: 1;
}

.about-hero .container {
    position: relative;
    z-index: 2;
}

/* Mission Cards */
.mission-section {
    background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
}

.mission-card {
    text-align: center;
    padding: 3rem;
    background: rgba(69, 25, 82, 0.4);
    border-radius: 20px;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(243, 159, 90, 0.2);
}

.mission-card:hover {
    transform: translateY(-5px);
    background: rgba(69, 25, 82, 0.6);
    border-color: rgba(243, 159, 90, 0.4);
}

.mission-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto 1.5rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
}

.mission-card h3 {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
    color: #F39F5A;
}

.mission-card p {
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
}

/* Story Section */
.story-section {
    background: linear-gradient(135deg, #1f142e 0%, #2a1a3a 100%);
}

.story-section h2 {
    color: white;
}

.story-section p {
    color: rgba(255, 255, 255, 0.8);
}

.story-section .lead {
    color: #F39F5A;
}

.stat-number-inline {
    display: inline-block;
    margin-right: 2rem;
    text-align: center;
}

.stat-number-inline .number {
    display: block;
    font-size: 2rem;
    font-weight: 800;
    color: #F39F5A;
}

.stat-number-inline .label {
    font-size: 0.8rem;
    color: rgba(255, 255, 255, 0.6);
    text-transform: uppercase;
}

.story-image {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
}

.story-image img {
    transition: transform 0.5s;
}

.story-image:hover img {
    transform: scale(1.05);
}

/* Founder Section */
.founder-section {
    background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
}

.founder-image {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.founder-section h2 {
    color: white;
}

.founder-section p {
    color: rgba(255, 255, 255, 0.8);
}

.founder-section .lead {
    color: #F39F5A;
    font-style: italic;
}

.founder-contact {
    margin-top: 1.5rem;
}

.founder-email {
    display: inline-flex;
    align-items: center;
    padding: 0.8rem 1.5rem;
    background: rgba(243, 159, 90, 0.15);
    border-radius: 50px;
    color: #F39F5A;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    border: 1px solid rgba(243, 159, 90, 0.3);
}

.founder-email:hover {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    transform: translateY(-2px);
}

/* Values Section */
.values-section {
    background: linear-gradient(135deg, #1f142e 0%, #2a1a3a 100%);
}

.value-card {
    text-align: center;
    padding: 2rem;
    background: rgba(69, 25, 82, 0.4);
    border-radius: 20px;
    transition: all 0.3s;
    backdrop-filter: blur(10px);
    border: 1px solid rgba(243, 159, 90, 0.2);
}

.value-card:hover {
    transform: translateY(-5px);
    background: rgba(69, 25, 82, 0.6);
    border-color: rgba(243, 159, 90, 0.4);
}

.value-icon {
    width: 70px;
    height: 70px;
    margin: 0 auto 1rem;
    background: linear-gradient(135deg, #F39F5A20, #AE445A20);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: #F39F5A;
}

.value-card h4 {
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: white;
}

.value-card p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

/* Section Tag */
.section-tag {
    display: inline-block;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #F39F5A;
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .stat-number-inline {
        margin-right: 1rem;
    }
    .stat-number-inline .number {
        font-size: 1.5rem;
    }
    
    .founder-section {
        text-align: center;
    }
    
    .founder-image {
        margin-bottom: 2rem;
    }
}
</style>
@endpush