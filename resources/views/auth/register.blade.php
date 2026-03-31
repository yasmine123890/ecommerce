@extends('layouts.app')

@section('title', 'Create Account - UrbanFlow')

@section('content')
<div class="auth-container">
    <div class="auth-bg"></div>
    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center py-5">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card" data-aos="fade-up">
                    <div class="auth-header">
                        <div class="auth-logo">
                            <img src="{{ asset('imgs/logo.png') }}" alt="UrbanFlow" height="50">
                        </div>
                        <h4 class="mt-3">Create New Account</h4>
                        <p class="text-muted">Join UrbanFlow and start your fashion journey</p>
                    </div>
                    
                    <div class="auth-body">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input id="name" type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" value="{{ old('name') }}" 
                                           placeholder="Enter your full name" required autofocus>
                                </div>
                                @error('name')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input id="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" value="{{ old('email') }}" 
                                           placeholder="Enter your email" required>
                                </div>
                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="password" type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" 
                                           placeholder="Create a password" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input id="password_confirmation" type="password" 
                                           class="form-control" 
                                           name="password_confirmation" 
                                           placeholder="Confirm your password" required>
                                    <button class="btn btn-outline-secondary toggle-password" type="button" data-target="password_confirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn-auth">
                                    <i class="fas fa-user-plus me-2"></i>Create Account
                                </button>
                            </div>
                            
                            <div class="auth-footer">
                                <p>Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.auth-container {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
}

.auth-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #1a0f2a 0%, #2a1a3a 100%);
    z-index: 0;
}

.auth-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('{{ asset('imgs/auth-bg.jpg') }}') center/cover;
    opacity: 0.1;
    z-index: 1;
}

.auth-container .container {
    position: relative;
    z-index: 2;
}

.auth-card {
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(15px);
    border-radius: 24px;
    border: 1px solid rgba(243, 159, 90, 0.3);
    overflow: hidden;
    box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
}

.auth-header {
    text-align: center;
    padding: 2rem 2rem 1rem;
    background: linear-gradient(135deg, rgba(69, 25, 82, 0.6), rgba(102, 37, 73, 0.6));
}

.auth-logo {
    width: 70px;
    height: 70px;
    margin: 0 auto;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.auth-logo img {
    width: 40px;
    height: auto;
}

.auth-header h4 {
    color: white;
    font-weight: 700;
    margin-bottom: 0.25rem;
}

.auth-header p {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.85rem;
}

.auth-body {
    padding: 2rem;
}

.form-label {
    color: white;
    font-weight: 500;
    margin-bottom: 0.5rem;
}

.input-group-text {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-right: none;
    color: #F39F5A;
}

.form-control {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-left: none;
    color: white;
    padding: 0.75rem;
}

.form-control:focus {
    background: rgba(255, 255, 255, 0.15);
    border-color: #F39F5A;
    box-shadow: none;
    color: white;
}

.form-control::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.toggle-password {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-left: none;
    color: #F39F5A;
}

.toggle-password:hover {
    background: rgba(243, 159, 90, 0.2);
    color: #F39F5A;
}

.btn-auth {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border: none;
    padding: 0.9rem;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s;
    width: 100%;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(243, 159, 90, 0.3);
}

.auth-footer {
    text-align: center;
    margin-top: 1.5rem;
    padding-top: 1rem;
    border-top: 1px solid rgba(243, 159, 90, 0.2);
}

.auth-footer p {
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 0;
}

.auth-footer a {
    color: #F39F5A;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s;
}

.auth-footer a:hover {
    color: #AE445A;
}

.invalid-feedback {
    color: #ff6b6b;
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

@media (max-width: 768px) {
    .auth-card {
        margin: 1rem;
    }
    
    .auth-header {
        padding: 1.5rem;
    }
    
    .auth-body {
        padding: 1.5rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.dataset.target || 'password';
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
</script>
@endpush