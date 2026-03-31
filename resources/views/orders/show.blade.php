@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - UrbanFlow')

@section('content')
<div class="order-detail-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up">

                <!-- Breadcrumb -->
                <div class="mb-4">
                    <a href="{{ route('home') }}" class="breadcrumb-link">Home</a>
                    <span class="mx-2">/</span>
                    <a href="{{ route('orders.index') }}" class="breadcrumb-link">My Orders</a>
                    <span class="mx-2">/</span>
                    <span class="text-light">Order #{{ $order->id }}</span>
                </div>

                <!-- Order Header -->
                <div class="order-card mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="text-white fw-bold mb-0">Order Details</h4>

                        @php
                            $statusClass = match($order->status) {
                                'delivered' => 'success',
                                'shipped' => 'info',
                                'processing' => 'primary',
                                default => 'warning'
                            };
                        @endphp

                        <span class="badge bg-{{ $statusClass }} px-3 py-2 rounded-pill">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <div class="row text-light">
                        <div class="col-md-6 mb-3">
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Date:</strong> {{ $order->created_at->format('F d, Y') }}</p>
                            <p><strong>Payment:</strong> Cash on Delivery</p>
                        </div>

                        <div class="col-md-6">
                            <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="order-card">
                    <h5 class="text-white mb-4">Items</h5>

                    @foreach($order->items as $item)
                        <div class="order-item d-flex justify-content-between align-items-center">
                            
                            <div class="d-flex align-items-center gap-3">

                                @php
                                    $imagePath = $item->product->image 
                                        ? asset('storage/' . $item->product->image) 
                                        : 'https://via.placeholder.com/80';
                                @endphp

                                <img src="{{ $imagePath }}" class="item-img">

                                <div>
                                    <h6 class="text-white mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">Qty: {{ $item->quantity }}</small>
                                </div>
                            </div>

                            <div class="text-end">
                                <div class="text-accent fw-bold">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>

                        </div>
                    @endforeach

                    <!-- Total -->
                    <div class="order-total mt-4 d-flex justify-content-between">
                        <h5 class="text-white">Total</h5>
                        <h5 class="text-accent fw-bold">
                            ${{ number_format($order->total_price, 2) }}
                        </h5>
                    </div>

                    <!-- Actions -->
                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ route('orders.index') }}" class="btn-back">
                            ← Back to Orders
                        </a>

                        <a href="{{ route('products.index') }}" class="btn-shop">
                            Shop Again
                        </a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.order-detail-section {
    background: linear-gradient(135deg, #2a1a3a, #1f142e);
    min-height: 100vh;
}

.breadcrumb-link {
    color: #aaa;
    text-decoration: none;
}
.breadcrumb-link:hover {
    color: #F39F5A;
}

.order-card {
    background: rgba(69, 25, 82, 0.4);
    padding: 20px;
    border-radius: 20px;
    border: 1px solid rgba(243,159,90,0.2);
}

.order-item {
    padding: 15px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.item-img {
    width: 70px;
    height: 70px;
    border-radius: 10px;
    object-fit: cover;
}

.text-accent {
    color: #F39F5A;
}

.order-total {
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 15px;
}

.btn-back {
    padding: 10px 20px;
    border-radius: 50px;
    background: rgba(255,255,255,0.1);
    color: white;
    text-decoration: none;
}

.btn-back:hover {
    background: rgba(255,255,255,0.2);
}

.btn-shop {
    padding: 10px 20px;
    border-radius: 50px;
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    color: white;
    text-decoration: none;
}

.btn-shop:hover {
    transform: translateY(-2px);
}
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({ once: true });
</script>
@endpush