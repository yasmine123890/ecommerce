@extends('layouts.app')

@section('title', 'Shopping Cart - UrbanFlow')

@section('content')
<div class="cart-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-5" data-aos="fade-up">
                <h1 class="display-4 fw-bold">Shopping <span class="gradient-text">Cart</span></h1>
                <p class="text-muted">Review and manage your items</p>
            </div>
        </div>
        
        @if($cart && $cart->items && $cart->items->count() > 0)
            <div class="row g-4">
                <!-- Cart Items -->
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="cart-items-card">
                        <div class="cart-header">
                            <div class="row">
                                <div class="col-md-5">Product</div>
                                <div class="col-md-2 text-center">Price</div>
                                <div class="col-md-3 text-center">Quantity</div>
                                <div class="col-md-2 text-end">Total</div>
                            </div>
                        </div>
                        
                        @foreach($cart->items as $item)
                            <div class="cart-item" data-item-id="{{ $item->id }}">
                                <div class="row align-items-center">
                                    <div class="col-md-5">
                                        <div class="product-info">
                                            <div class="product-image">
                                                @php
                                                    $imagePath = null;
                                                    if ($item->product->image) {
                                                        if (file_exists(public_path('storage/' . $item->product->image))) {
                                                            $imagePath = asset('storage/' . $item->product->image);
                                                        } elseif (file_exists(public_path('imgs/' . $item->product->image))) {
                                                            $imagePath = asset('imgs/' . $item->product->image);
                                                        } elseif (file_exists(public_path('imgs/' . $item->product->image . '.jpg'))) {
                                                            $imagePath = asset('imgs/' . $item->product->image . '.jpg');
                                                        } else {
                                                            $imagePath = 'https://via.placeholder.com/80x80?text=No+Image';
                                                        }
                                                    } else {
                                                        $imagePath = 'https://via.placeholder.com/80x80?text=No+Image';
                                                    }
                                                @endphp
                                                <img src="{{ $imagePath }}" alt="{{ $item->product->name }}">
                                            </div>
                                            <div class="product-details">
                                                <h5>{{ $item->product->name }}</h5>
                                                <p class="brand">{{ $item->product->brand ?? 'UrbanFlow' }}</p>
                                                @if($item->size)
                                                    <span class="badge-size">Size: {{ $item->size }}</span>
                                                @endif
                                                @if($item->color)
                                                    <span class="badge-color">Color: {{ $item->color }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-center">
                                        <span class="price">${{ number_format($item->product->price, 2) }}</span>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="quantity-selector">
                                            <button class="qty-btn decrease-qty" data-item-id="{{ $item->id }}">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                            <input type="number" class="quantity-input" 
                                                   value="{{ $item->quantity }}" 
                                                   min="1" 
                                                   max="{{ $item->product->stock }}"
                                                   data-item-id="{{ $item->id }}">
                                            <button class="qty-btn increase-qty" data-item-id="{{ $item->id }}">
                                                <i class="fas fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2 text-end">
                                        <div class="item-total-wrapper">
                                            <span class="item-total">${{ number_format($item->product->price * $item->quantity, 2) }}</span>
                                            <button class="remove-item" data-item-id="{{ $item->id }}" title="Remove">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="summary-card">
                        <h3>Order Summary</h3>
                        
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span id="subtotal">${{ number_format($cart->items->sum(function($item) { 
                                return $item->product->price * $item->quantity; 
                            }), 2) }}</span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        
                        <div class="summary-divider"></div>
                        
                        <div class="summary-row total">
                            <span>Total</span>
                            <span id="total" class="gradient-text">${{ number_format($cart->items->sum(function($item) { 
                                return $item->product->price * $item->quantity; 
                            }), 2) }}</span>
                        </div>
                        
                        <div class="promo-code">
                            <input type="text" placeholder="Promo code" id="promo-code">
                            <button class="apply-promo">Apply</button>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="btn-checkout">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                        
                        <a href="{{ route('products.index') }}" class="btn-continue">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-cart" data-aos="fade-up">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>Your cart is empty</h3>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="{{ route('products.index') }}" class="btn-shop">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
.cart-section {
    background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
    min-height: 100vh;
}

.cart-items-card {
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(243, 159, 90, 0.2);
    overflow: hidden;
}

.cart-header {
    padding: 1.2rem 1.5rem;
    background: rgba(243, 159, 90, 0.1);
    border-bottom: 1px solid rgba(243, 159, 90, 0.2);
    color: white;
    font-weight: 600;
}

.cart-item {
    padding: 1.5rem;
    border-bottom: 1px solid rgba(243, 159, 90, 0.1);
    transition: all 0.3s;
}

.cart-item:hover {
    background: rgba(243, 159, 90, 0.05);
}

.product-info {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.product-image {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    overflow: hidden;
    background: rgba(255,255,255,0.1);
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-details h5 {
    font-size: 1rem;
    font-weight: 600;
    color: white;
    margin-bottom: 0.25rem;
}

.product-details .brand {
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 0.25rem;
}

.badge-size, .badge-color {
    display: inline-block;
    font-size: 0.7rem;
    padding: 0.2rem 0.5rem;
    background: rgba(243, 159, 90, 0.2);
    border-radius: 20px;
    color: #F39F5A;
    margin-right: 0.5rem;
}

.price {
    font-weight: 600;
    color: #F39F5A;
}

.quantity-selector {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.qty-btn {
    width: 32px;
    height: 32px;
    background: rgba(69, 25, 82, 0.6);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 8px;
    color: white;
    cursor: pointer;
    transition: all 0.3s;
}

.qty-btn:hover {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border-color: transparent;
}

.quantity-input {
    width: 50px;
    text-align: center;
    background: rgba(69, 25, 82, 0.6);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 8px;
    color: white;
    padding: 0.3rem;
}

.item-total-wrapper {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 1rem;
}

.item-total {
    font-weight: 700;
    color: #F39F5A;
    font-size: 1.1rem;
}

.remove-item {
    background: none;
    border: none;
    color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s;
    font-size: 1rem;
}

.remove-item:hover {
    color: #dc2626;
}

/* Summary Card */
.summary-card {
    background: rgba(69, 25, 82, 0.5);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 1.5rem;
    border: 1px solid rgba(243, 159, 90, 0.2);
    position: sticky;
    top: 100px;
}

.summary-card h3 {
    color: white;
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(243, 159, 90, 0.2);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    color: rgba(255, 255, 255, 0.8);
}

.summary-row.total {
    font-size: 1.2rem;
    font-weight: 700;
    margin-top: 0.5rem;
}

.summary-row.total span:first-child {
    color: white;
}

.summary-divider {
    height: 1px;
    background: rgba(243, 159, 90, 0.2);
    margin: 1rem 0;
}

.promo-code {
    display: flex;
    gap: 0.5rem;
    margin: 1.5rem 0;
}

.promo-code input {
    flex: 1;
    padding: 0.8rem;
    background: rgba(69, 25, 82, 0.4);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 12px;
    color: white;
}

.promo-code input::placeholder {
    color: rgba(255, 255, 255, 0.5);
}

.promo-code input:focus {
    outline: none;
    border-color: #F39F5A;
}

.apply-promo {
    padding: 0.8rem 1.2rem;
    background: rgba(243, 159, 90, 0.2);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 12px;
    color: #F39F5A;
    cursor: pointer;
    transition: all 0.3s;
}

.apply-promo:hover {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
}

.btn-checkout {
    display: block;
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border: none;
    border-radius: 12px;
    color: white;
    font-weight: 600;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s;
    margin-bottom: 1rem;
}

.btn-checkout:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(243, 159, 90, 0.3);
    color: white;
}

.btn-continue {
    display: block;
    width: 100%;
    padding: 1rem;
    background: rgba(69, 25, 82, 0.4);
    border: 1px solid rgba(243, 159, 90, 0.3);
    border-radius: 12px;
    color: white;
    text-align: center;
    text-decoration: none;
    transition: all 0.3s;
}

.btn-continue:hover {
    background: rgba(69, 25, 82, 0.6);
    color: white;
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 4rem;
    background: rgba(69, 25, 82, 0.4);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(243, 159, 90, 0.2);
}

.empty-cart-icon {
    width: 100px;
    height: 100px;
    margin: 0 auto 1.5rem;
    background: rgba(243, 159, 90, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #F39F5A;
}

.empty-cart h3 {
    color: white;
    margin-bottom: 0.5rem;
}

.empty-cart p {
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 1.5rem;
}

.btn-shop {
    display: inline-block;
    padding: 0.8rem 2rem;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    border-radius: 50px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-shop:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(243, 159, 90, 0.3);
    color: white;
}

@media (max-width: 768px) {
    .product-info {
        flex-direction: column;
        text-align: center;
        margin-bottom: 1rem;
    }
    
    .cart-header {
        display: none;
    }
    
    .cart-item .row > div {
        text-align: center;
        margin-bottom: 0.5rem;
    }
    
    .quantity-selector {
        justify-content: center;
    }
    
    .item-total-wrapper {
        justify-content: center;
    }
    
    .summary-card {
        margin-top: 1rem;
        position: relative;
        top: 0;
    }
}
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Update cart totals
        function updateCartTotals() {
            let subtotal = 0;
            $('.cart-item').each(function() {
                const priceText = $(this).find('.price').text();
                const price = parseFloat(priceText.replace('$', ''));
                const quantity = parseInt($(this).find('.quantity-input').val());
                const itemTotal = price * quantity;
                $(this).find('.item-total').text('$' + itemTotal.toFixed(2));
                subtotal += itemTotal;
            });
            
            $('#subtotal').text('$' + subtotal.toFixed(2));
            $('#total').text('$' + subtotal.toFixed(2));
        }
        
        // Update quantity via AJAX
        function updateQuantity(itemId, quantity) {
            $.ajax({
                url: '/cart/update/' + itemId,
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    quantity: quantity
                },
                success: function(response) {
                    updateCartTotals();
                    $('#cart-count').text(response.cart_count);
                    
                    // Show toast notification
                    showToast('Cart updated successfully');
                },
                error: function(xhr) {
                    console.error('Error updating cart:', xhr);
                    showToast('Failed to update cart', 'error');
                }
            });
        }
        
        // Increase quantity
        $('.increase-qty').click(function() {
            const itemId = $(this).data('item-id');
            const input = $(this).closest('.quantity-selector').find('.quantity-input');
            let quantity = parseInt(input.val());
            const max = parseInt(input.attr('max'));
            
            if (quantity < max) {
                quantity++;
                input.val(quantity);
                updateQuantity(itemId, quantity);
            }
        });
        
        // Decrease quantity
        $('.decrease-qty').click(function() {
            const itemId = $(this).data('item-id');
            const input = $(this).closest('.quantity-selector').find('.quantity-input');
            let quantity = parseInt(input.val());
            
            if (quantity > 1) {
                quantity--;
                input.val(quantity);
                updateQuantity(itemId, quantity);
            }
        });
        
        // Manual quantity change
        $('.quantity-input').change(function() {
            const itemId = $(this).data('item-id');
            let quantity = parseInt($(this).val());
            const max = parseInt($(this).attr('max'));
            
            if (isNaN(quantity) || quantity < 1) {
                quantity = 1;
            }
            if (quantity > max) {
                quantity = max;
            }
            $(this).val(quantity);
            updateQuantity(itemId, quantity);
        });
        
        // Remove item
        $('.remove-item').click(function() {
            const itemId = $(this).data('item-id');
            
            if (confirm('Are you sure you want to remove this item?')) {
                $.ajax({
                    url: '/cart/remove/' + itemId,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        $('.cart-item[data-item-id="' + itemId + '"]').fadeOut(300, function() {
                            $(this).remove();
                            updateCartTotals();
                            $('#cart-count').text(response.cart_count);
                            
                            if ($('.cart-item').length === 0) {
                                location.reload();
                            }
                        });
                        showToast('Item removed from cart');
                    },
                    error: function(xhr) {
                        console.error('Error removing item:', xhr);
                        showToast('Failed to remove item', 'error');
                    }
                });
            }
        });
        
        // Promo code (placeholder functionality)
        $('.apply-promo').click(function() {
            const promoCode = $('#promo-code').val();
            if (promoCode) {
                showToast('Promo code applied! (Demo)', 'success');
                $('#promo-code').val('');
            } else {
                showToast('Please enter a promo code', 'error');
            }
        });
        
        // Toast notification function
        function showToast(message, type = 'success') {
            const toast = $('<div>').addClass('toast-notification');
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            const bgColor = type === 'success' ? 'linear-gradient(135deg, #F39F5A, #AE445A)' : '#dc2626';
            
            toast.html(`
                <div style="background: ${bgColor}; color: white; padding: 12px 24px; border-radius: 50px; display: flex; align-items: center; gap: 10px;">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                </div>
            `);
            toast.css({
                position: 'fixed',
                bottom: '20px',
                right: '20px',
                zIndex: 9999,
                animation: 'slideIn 0.3s ease'
            });
            
            $('body').append(toast);
            setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
        }
    });
</script>
@endpush