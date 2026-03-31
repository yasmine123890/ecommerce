@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="orders-wrapper">
    <div class="container">
        <h1 class="orders-title mb-5">My Orders</h1>
        
        @if($orders->count() > 0)
            @foreach($orders as $order)
                <div class="order-card mb-4" data-aos="fade-up">

                    <!-- Header -->
                    <div class="order-header">
                        <div>
                            <span class="order-id">Order #{{ $order->id }}</span>
                            <span class="order-date">{{ $order->created_at->format('M d, Y') }}</span>
                        </div>

                        @php
                            $statusColor = match($order->status) {
                                'delivered' => '#10b981',
                                'shipped' => '#3b82f6',
                                'processing' => '#F39F5A',
                                default => '#f59e0b'
                            };
                        @endphp

                        <span class="status-badge" style="background: {{ $statusColor }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>

                    <!-- Items -->
                    <div class="order-body">
                        @foreach($order->items as $item)

                            @php
                                $imagePath = $item->product->image 
                                    ? asset('storage/'.$item->product->image)
                                    : 'https://via.placeholder.com/80x80?text=No+Image';
                            @endphp

                            <div class="order-item">
                                <img src="{{ $imagePath }}" alt="{{ $item->product->name }}">

                                <div class="item-info">
                                    <h6>{{ $item->product->name }}</h6>
                                    <span>Qty: {{ $item->quantity }}</span>
                                </div>

                                <div class="item-price">
                                    ${{ number_format($item->price * $item->quantity, 2) }}
                                </div>
                            </div>

                        @endforeach
                    </div>

                    <!-- Footer -->
                    <div class="order-footer">
                        <span class="total">
                            Total: ${{ number_format($order->total_price, 2) }}
                        </span>

                        <a href="{{ route('orders.show', $order->id) }}" class="btn-view">
                            View Details
                        </a>
                    </div>

                </div>
            @endforeach

            <div class="mt-4 text-center">
                {{ $orders->links() }}
            </div>

        @else
            <div class="empty-orders text-center">
                <i class="fas fa-bag-shopping"></i>
                <h3>No Orders Yet</h3>
                <p>Start shopping and create your first order</p>
                <a href="{{ route('products.index') }}" class="btn-shop">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>
</div>
@endsection


@push('styles')
<style>
.orders-wrapper {
    background: linear-gradient(135deg, #2a1a3a, #1f142e);
    min-height: 100vh;
    padding: 60px 0;
    color: white;
}

.orders-title {
    font-weight: 700;
    color: white;
}

/* Card */
.order-card {
    background: rgba(69, 25, 82, 0.45);
    border-radius: 20px;
    padding: 20px;
    backdrop-filter: blur(12px);
    border: 1px solid rgba(243, 159, 90, 0.2);
}

/* Header */
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.order-id {
    font-weight: bold;
}

.order-date {
    margin-left: 10px;
    opacity: 0.7;
}

/* Status */
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    color: white;
    font-size: 12px;
}

/* Items */
.order-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

.order-item img {
    width: 70px;
    height: 70px;
    border-radius: 12px;
    object-fit: cover;
}

.item-info h6 {
    margin: 0;
}

.item-info span {
    opacity: 0.7;
    font-size: 14px;
}

.item-price {
    margin-left: auto;
    color: #F39F5A;
    font-weight: 600;
}

/* Footer */
.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

.total {
    font-weight: bold;
    color: #F39F5A;
}

/* Button */
.btn-view {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    padding: 8px 18px;
    border-radius: 30px;
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.btn-view:hover {
    transform: translateY(-2px);
}

/* Empty */
.empty-orders {
    padding: 60px;
    background: rgba(69, 25, 82, 0.4);
    border-radius: 20px;
}

.empty-orders i {
    font-size: 60px;
    margin-bottom: 15px;
    color: #F39F5A;
}

.btn-shop {
    background: linear-gradient(135deg, #F39F5A, #AE445A);
    padding: 10px 25px;
    border-radius: 50px;
    color: white;
    text-decoration: none;
}
</style>
@endpush


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({ once: true });
</script>
@endpush