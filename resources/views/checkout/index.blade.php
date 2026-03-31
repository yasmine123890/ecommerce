@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="checkout-wrapper">
    <div class="container">
        <h1 class="checkout-title mb-5">Checkout</h1>
        
        @if($cart && $cart->items->count() > 0)
            <div class="row g-4">
                
                <!-- Shipping -->
                <div class="col-lg-7" data-aos="fade-right">
                    <div class="checkout-card">
                        <h5 class="mb-3" style="color: #F39F5A" ><i class="fas fa-truck me-2"></i>Shipping Information</h5>

                        <form action="{{ route('checkout.store') }}" method="POST" id="checkout-form">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-control" name="name" 
                                       value="{{ auth()->user()->name }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" 
                                       value="{{ auth()->user()->email }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" class="form-control" name="phone" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="3" required></textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Postal Code</label>
                                    <input type="text" class="form-control" name="postal_code" required>
                                </div>
                            </div>

                            <h5 class="mt-4 mb-3" style="color: #F39F5A" >Payment Method</h5>

                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="cod" value="cod" checked>
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" 
                                       id="card" value="card">
                                <label class="form-check-label" for="card">
                                    Credit/Debit Card
                                </label>
                            </div>

                            <button type="submit" class="btn-checkout w-100 mt-3">
                                <i class="fas fa-check-circle me-2"></i>Place Order
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Summary -->
                <div class="col-lg-5" data-aos="fade-left" style="color: #F39F5A" >
                    <div class="checkout-card">
                        <h5 class="mb-3" style="color: #F39F5A" ><i class="fas fa-shopping-bag me-2" style="color: #F39F5A" ></i>Order Summary</h5>

                        @foreach($cart->items as $item)
                            <div class="order-summary-item d-flex justify-content-between" >
                                <div>
                                    <strong>{{ $item->product->name }}</strong>
                                    <br>
                                    <small>Qty: {{ $item->quantity }}</small>
                                </div>
                                <span class="price-tag">
                                    ${{ number_format($item->product->price * $item->quantity, 2) }}
                                </span>
                            </div>
                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>
                                ${{ number_format($cart->items->sum(function($item) { 
                                    return $item->product->price * $item->quantity; 
                                }), 2) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span class="text-success">Free</span>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong class="total-price">
                                ${{ number_format($cart->items->sum(function($item) { 
                                    return $item->product->price * $item->quantity; 
                                }), 2) }}
                            </strong>
                        </div>
                    </div>
                </div>

            </div>
        @else
            <div class="empty-cart text-center py-5">
                <i class="fas fa-shopping-cart fa-4x mb-3"></i>
                <h3>Your cart is empty</h3>
                <a href="{{ route('products.index') }}" class="btn-checkout mt-3 px-4 py-2">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection


@push('styles')
<style>
.checkout-wrapper {
    background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
    min-height: 100vh;
    padding: 60px 0;
}

body {
    background: #1f142e !important;
}

/* Title */
.checkout-title {
    color: white;
    font-weight: 700;
}

/* Cards */
.checkout-card {
    background: rgba(69, 25, 82, 0.45);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    border: 1px solid rgba(243, 159, 90, 0.2);
    padding: 1.5rem;
}

/* Inputs */
.form-control {
    background: rgba(69, 25, 82, 0.5);
    border: 1px solid rgba(243, 159, 90, 0.3);
    color: white;
}

.form-control::placeholder {
    color: rgba(255,255,255,0.5);
}

.form-control:focus {
    background: rgba(69, 25, 82, 0.7);
    border-color: #F39F5A;
    box-shadow: none;
    color: white;
}

.form-label {
    color: rgba(255,255,255,0.8);
}

.form-check-label {
    color: white;
}

/* Button */
.btn-checkout {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border: none;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    padding: 12px;
    transition: 0.3s;
}

.btn-checkout:hover {
    transform: translateY(-2px);
}

/* Summary */
.order-summary-item {
    background: rgba(69, 25, 82, 0.3);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 8px;
}

.price-tag {
    color: #F39F5A;
    font-weight: 600;
}

.total-price {
    color: #F39F5A;
    font-size: 1.3rem;
    font-weight: bold;
}

/* Empty */
.empty-cart {
    background: rgba(69, 25, 82, 0.4);
    border-radius: 20px;
}
</style>
@endpush


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({ once: true, offset: 100 });

    $(document).ready(function() {
        $('#checkout-form').submit(function(e) {
            var selectedPayment = $('input[name="payment_method"]:checked').val();
            
            if(selectedPayment === 'card') {
                e.preventDefault();
                alert('Card payment integration coming soon! Using Cash on Delivery for now.');
                $('input[value="cod"]').prop('checked', true);
                $(this).submit();
            }
        });
    });
</script>
@endpush