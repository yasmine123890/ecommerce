@extends('layouts.app')

@section('title', 'Contact Us - UrbanFlow')

@section('content')
<!-- Hero Section -->
<div class="contact-hero">
    <div class="contact-hero-bg"></div>
    <div class="container">
        <div class="row min-vh-40 align-items-center py-5">
            <div class="col-lg-8 mx-auto text-center text-white">
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up">Get in <span class="gradient-text">Touch</span></h1>
                <p class="lead fs-4" data-aos="fade-up" data-aos-delay="200">We'd love to hear from you. Let's create something amazing together.</p>
            </div>
        </div>
    </div>
</div>


<!-- Contact Form & Logo Section -->
<section class="contact-form-section py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="form-wrapper">
                    <h2 class="display-6 fw-bold mb-4">Send us a <span class="gradient-text">Message</span></h2>
                    <p class="mb-4">Have a question or feedback? Fill out the form and we'll get back to you within 24 hours.</p>
                    
                    <form action="#" method="POST" class="contact-form">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Your Name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="Your Email" required>
                            </div>
                            <div class="col-12">
                                <input type="text" class="form-control" placeholder="Subject">
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="Your Message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-submit">
                                    Send Message <i class="fas fa-paper-plane ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="logo-wrapper">
                    <div class="logo-card">
                        <div class="logo-container">
                            <img src="{{ asset('imgs/logo.png') }}" alt="UrbanFlow" class="contact-logo">
                        </div>
                        <h3 class="mt-4">UrbanFlow</h3>
                        <p class="tagline">Define Your Identity</p>
                        <div class="social-links-contact mt-4">
                            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-icon"><i class="fab fa-pinterest-p"></i></a>
                        </div>
                        <div class="contact-hours mt-4">
                            <p><i class="fas fa-clock me-2"></i> Customer Service Hours:</p>
                            <span>Monday - Friday: 9:00 AM - 6:00 PM</span>
                            <span>Saturday: 10:00 AM - 4:00 PM</span>
                            <span>Sunday: Closed</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="section-tag">FAQ</span>
            <h2 class="display-5 fw-bold" style="color: #F39F5A">Frequently Asked <span class="gradient-text">Questions</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle me-2"></i> How long does shipping take?</h4>
                    <p>Standard shipping takes 3-5 business days. Express shipping takes 1-2 business days.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle me-2"></i> What is your return policy?</h4>
                    <p>We offer 30-day returns on all unworn items with original tags and packaging.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle me-2"></i> Do you ship internationally?</h4>
                    <p>Yes, we ship worldwide. Shipping costs and delivery times vary by location.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="faq-item">
                    <h4><i class="fas fa-question-circle me-2"></i> How can I track my order?</h4>
                    <p>Once your order ships, you'll receive a tracking number via email.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Contact Hero */
.contact-hero {
    position: relative;
    min-height: 40vh;
    overflow: hidden;
}

.contact-hero-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #451952 0%, #662549 100%);
    z-index: 0;
}

.contact-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset('imgs/contact-bg.jpg') }}') center/cover;
    opacity: 0.2;
    z-index: 1;
}

.contact-hero .container {
    position: relative;
    z-index: 2;
}



/* Contact Form & Logo Section */
.contact-form-section {
    background: linear-gradient(135deg, #1f142e 0%, #2a1a3a 100%);
}

.form-wrapper, .logo-wrapper {
    height: 100%;
}

.form-wrapper {
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(10px);
    padding: 2.5rem;
    border-radius: 20px;
    border: 1px solid rgba(243, 159, 90, 0.2);
}

.form-wrapper h2 {
    color: white;
}

.form-wrapper p {
    color: rgba(255, 255, 255, 0.8);
}

.contact-form .form-control {
    padding: 0.8rem 1rem;
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 12px;
    background: rgba(0, 0, 0, 0.3);
    color: white;
    transition: all 0.3s;
}

.contact-form .form-control:focus {
    border-color: #F39F5A;
    box-shadow: 0 0 0 3px rgba(243, 159, 90, 0.1);
    outline: none;
    background: rgba(0, 0, 0, 0.5);
}

.contact-form .form-control::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.btn-submit {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    border: none;
    padding: 0.8rem 2rem;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s;
    width: 100%;
}

.btn-submit:hover {
    background: linear-gradient(135deg, #AE445A, #662549);
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(243, 159, 90, 0.3);
}

/* Logo Card - Full Width Matching Form */
.logo-card {
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(10px);
    padding: 2.5rem;
    border-radius: 20px;
    text-align: center;
    border: 1px solid rgba(243, 159, 90, 0.2);
    transition: all 0.3s;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo-card:hover {
    transform: translateY(-5px);
    border-color: rgba(243, 159, 90, 0.5);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}

.logo-container {
    width: 200px;
    height: 200px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, rgba(243, 159, 90, 0.15), rgba(174, 68, 90, 0.15));
    border-radius: 50%;
    animation: pulse 2s infinite;
}

.contact-logo {
    width: 160px;
    height: auto;
    transition: transform 0.3s;
}

.logo-card:hover .contact-logo {
    transform: scale(1.05);
}

@keyframes pulse {
    0% {
        box-shadow: 0 0 0 0 rgba(243, 159, 90, 0.4);
    }
    70% {
        box-shadow: 0 0 0 20px rgba(243, 159, 90, 0);
    }
    100% {
        box-shadow: 0 0 0 0 rgba(243, 159, 90, 0);
    }
}

.logo-card h3 {
    font-size: 2rem;
    font-weight: 800;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    margin-top: 1.5rem;
}

.tagline {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1rem;
    letter-spacing: 2px;
    margin-top: 0.5rem;
}

.social-links-contact {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin-top: 1.5rem;
}

.social-icon {
    width: 45px;
    height: 45px;
    background: rgba(243, 159, 90, 0.15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #F39F5A;
    transition: all 0.3s;
    text-decoration: none;
    font-size: 1.2rem;
}

.social-icon:hover {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    transform: translateY(-3px);
}

.contact-hours {
    padding-top: 1.5rem;
    margin-top: 1rem;
    border-top: 1px solid rgba(243, 159, 90, 0.2);
}

.contact-hours p {
    color: #F39F5A;
    font-weight: 600;
    margin-bottom: 0.75rem;
    font-size: 1rem;
}

.contact-hours span {
    display: block;
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
    line-height: 1.8;
}

/* FAQ Section */
.faq-section {
    background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
}

.faq-item {
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(10px);
    padding: 1.5rem;
    border-radius: 15px;
    transition: all 0.3s;
    border: 1px solid rgba(243, 159, 90, 0.2);
}

.faq-item:hover {
    transform: translateX(5px);
    background: rgba(69, 25, 82, 0.6);
    border-color: rgba(243, 159, 90, 0.4);
}

.faq-item h4 {
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
    color: #F39F5A;
}

.faq-item h4 i {
    color: #F39F5A;
}

.faq-item p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 0;
    padding-left: 1.8rem;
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

@media (max-width: 768px) {
    .form-wrapper, .logo-card {
        padding: 1.5rem;
    }
    
    .logo-container {
        width: 150px;
        height: 150px;
    }
    
    .contact-logo {
        width: 120px;
    }
    
    .logo-card h3 {
        font-size: 1.5rem;
    }
    
    .faq-item h4 {
        font-size: 1rem;
    }
    
    .contact-card {
        padding: 1.5rem;
    }
}
</style>
@endpush