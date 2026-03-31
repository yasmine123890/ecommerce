@extends('layouts.app')

@section('title', $product->name . ' - UrbanFlow')

@section('content')
    <div class="product-detail-section py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Product Image -->
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="product-gallery">
                        <div class="main-image">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                id="mainProductImage">
                        </div>
                        @if($product->images)
                            <div class="thumbnail-images mt-3">
                                <div class="row g-2">
                                    @foreach(json_decode($product->images, true) as $image)
                                        <div class="col-3">
                                            <img src="{{ asset('storage/' . $image) }}" class="thumbnail-img"
                                                onclick="changeImage(this.src)">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="product-info-detail">
                        <div class="product-badge">
                            @if($product->category_type == 'clothing')
                                <span class="badge-category"><i class="fas fa-tshirt"></i> Clothing</span>
                            @elseif($product->category_type == 'shoes')
                                <span class="badge-category"><i class="fas fa-shoe-prints"></i> Shoes</span>
                            @else
                                <span class="badge-category"><i class="fas fa-gem"></i> Accessories</span>
                            @endif
                            <span class="badge-gender">{{ ucfirst($product->gender) }}</span>
                        </div>

                        <h1 class="product-title">{{ $product->name }}</h1>

                        <div class="product-rating mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-count">(24 reviews)</span>
                        </div>

                        <div class="product-price">
                            <span class="current-price">${{ number_format($product->price, 2) }}</span>
                            @if($product->old_price)
                                <span class="old-price">${{ number_format($product->old_price, 2) }}</span>
                            @endif
                        </div>

                        <div class="product-description">
                            <h5>Description</h5>
                            <p>{{ $product->description ?: 'No description available for this product.' }}</p>
                        </div>

                        @if($product->brand)
                            <div class="product-brand-info">
                                <h5>Brand</h5>
                                <p>{{ $product->brand }}</p>
                            </div>
                        @endif

                        @if($product->material)
                            <div class="product-material">
                                <h5>Material</h5>
                                <p>{{ $product->material }}</p>
                            </div>
                        @endif

                        @if($product->sizes)
                            <div class="product-sizes">
                                <h5>Select Size</h5>
                                <div class="size-options">
                                    @foreach(json_decode($product->sizes, true) as $size)
                                        <button class="size-btn">{{ $size }}</button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($product->colors)
                            <div class="product-colors">
                                <h5>Select Color</h5>
                                <div class="color-options">
                                    @foreach(json_decode($product->colors, true) as $color)
                                        <button class="color-btn" style="background: {{ $color }};"></button>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="product-quantity">
                            <h5>Quantity</h5>
                            <div class="quantity-selector">
                                <button class="qty-btn minus">-</button>
                                <input type="number" class="qty-input" value="1" min="1" max="{{ $product->stock }}">
                                <button class="qty-btn plus">+</button>
                            </div>
                        </div>

                        <div class="product-actions-detail">
                            <button class="btn-add-to-cart" data-id="{{ $product->id }}">
                                <i class="fas fa-shopping-bag me-2"></i>Add to Cart
                            </button>
                            <button class="btn-wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>

                        <div class="product-meta">
                            <div class="meta-item">
                                <i class="fas fa-truck-fast"></i>
                                <span>Free shipping on orders over $100</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-undo-alt"></i>
                                <span>30-day easy returns</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure payment</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </div>
@endsection

@push('styles')
    <style>
        .product-detail-section {
            background: linear-gradient(135deg, #2a1a3a 0%, #1f142e 100%);
            min-height: 100vh;
        }

        .product-gallery {
            background: rgba(69, 25, 82, 0.3);
            border-radius: 20px;
            padding: 1rem;
        }

        .main-image {
            border-radius: 15px;
            overflow: hidden;
        }

        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .thumbnail-img {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
        }

        .thumbnail-img:hover {
            transform: scale(1.05);
            border-color: #F39F5A;
        }

        .product-info-detail {
            padding: 1rem;
        }

        .product-badge {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .badge-category,
        .badge-gender {
            padding: 0.25rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-category {
            background: rgba(243, 159, 90, 0.2);
            color: #F39F5A;
        }

        .badge-gender {
            background: rgba(174, 68, 90, 0.2);
            color: #AE445A;
        }

        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
        }

        .product-rating {
            color: #F39F5A;
        }

        .rating-count {
            color: rgba(255, 255, 255, 0.6);
            margin-left: 0.5rem;
        }

        .product-price {
            margin-bottom: 1.5rem;
        }

        .current-price {
            font-size: 1.8rem;
            font-weight: 700;
            color: #F39F5A;
        }

        .old-price {
            font-size: 1.2rem;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: line-through;
            margin-left: 0.5rem;
        }

        .product-description h5,
        .product-brand-info h5,
        .product-material h5,
        .product-sizes h5,
        .product-colors h5,
        .product-quantity h5 {
            color: white;
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        .product-description p,
        .product-brand-info p,
        .product-material p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.6;
        }

        .size-options {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .size-btn {
            padding: 0.5rem 1rem;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .size-btn:hover,
        .size-btn.active {
            background: linear-gradient(135deg, #F39F5A, #AE445A);
            border-color: transparent;
        }

        .color-options {
            display: flex;
            gap: 0.5rem;
        }

        .color-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.3s;
        }

        .color-btn:hover,
        .color-btn.active {
            transform: scale(1.1);
            border-color: #F39F5A;
        }

        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .qty-btn {
            width: 35px;
            height: 35px;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 8px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .qty-btn:hover {
            background: linear-gradient(135deg, #F39F5A, #AE445A);
        }

        .qty-input {
            width: 60px;
            height: 35px;
            text-align: center;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 8px;
            color: white;
        }

        .product-actions-detail {
            display: flex;
            gap: 1rem;
            margin: 2rem 0;
        }

        .btn-add-to-cart {
            flex: 1;
            padding: 1rem;
            background: linear-gradient(135deg, #F39F5A, #AE445A);
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-add-to-cart:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(243, 159, 90, 0.3);
        }

        .btn-wishlist {
            width: 50px;
            padding: 1rem;
            background: rgba(69, 25, 82, 0.4);
            border: 1px solid rgba(243, 159, 90, 0.3);
            border-radius: 50px;
            color: white;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-wishlist:hover {
            background: rgba(243, 159, 90, 0.2);
            color: #F39F5A;
        }

        .product-meta {
            border-top: 1px solid rgba(243, 159, 90, 0.2);
            padding-top: 1.5rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0.75rem;
        }

        .meta-item i {
            color: #F39F5A;
            width: 20px;
        }

        .related-products h3 {
            color: white;
            font-weight: 700;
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
            transform: translateY(-5px);
            background: rgba(69, 25, 82, 0.6);
            border-color: rgba(243, 159, 90, 0.4);
        }

        @media (max-width: 768px) {
            .product-title {
                font-size: 1.5rem;
            }

            .current-price {
                font-size: 1.5rem;
            }

            .product-actions-detail {
                flex-direction: column;
            }

            .btn-wishlist {
                width: 100%;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Quantity selector
        const minusBtn = document.querySelector('.minus');
        const plusBtn = document.querySelector('.plus');
        const qtyInput = document.querySelector('.qty-input');

        if (minusBtn && plusBtn && qtyInput) {
            minusBtn.addEventListener('click', () => {
                let value = parseInt(qtyInput.value);
                if (value > 1) {
                    qtyInput.value = value - 1;
                }
            });

            plusBtn.addEventListener('click', () => {
                let value = parseInt(qtyInput.value);
                let max = parseInt(qtyInput.getAttribute('max'));
                if (value < max) {
                    qtyInput.value = value + 1;
                }
            });
        }

        // Size selection
        document.querySelectorAll('.size-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Color selection
        document.querySelectorAll('.color-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Add to cart
        document.querySelector('.btn-add-to-cart')?.addEventListener('click', function () {
            const productId = this.dataset.id;
            const quantity = document.querySelector('.qty-input')?.value || 1;
            const size = document.querySelector('.size-btn.active')?.innerText || null;
            const color = document.querySelector('.color-btn.active')?.style.background || null;

            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    size: size,
                    color: color
                })
            })
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        showToast(data.error, 'error');
                    } else {
                        showToast('Product added to cart!');

                        if (document.getElementById('cart-count')) {
                            document.getElementById('cart-count').innerText = data.cart_count;
                        }
                    }
                })
                .catch(err => console.error(err));
        });

        function changeImage(src) {
            document.getElementById('mainProductImage').src = src;
        }

        function showToast(message) {
            const toast = document.createElement('div');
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

        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(100%); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
        `;
        document.head.appendChild(style);
    </script>
@endpush