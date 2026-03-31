@extends('layouts.admin')

@section('title', 'Dashboard - UrbanFlow Admin')

@section('content')
<div class="container-fluid py-4">
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">${{ number_format($totalRevenue, 2) }}</div>
                        <div class="stat-label">Total Revenue</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +12.5%</small>
                    <small class="text-muted ms-2">from last month</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalOrders }}</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +8.2%</small>
                    <small class="text-muted ms-2">from last month</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalProducts }}</div>
                        <div class="stat-label">Total Products</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-box"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +5 new</small>
                    <small class="text-muted ms-2">this week</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number">{{ $totalUsers }}</div>
                        <div class="stat-label">Total Users</div>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <small class="text-success"><i class="fas fa-arrow-up"></i> +15 new</small>
                    <small class="text-muted ms-2">this month</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Revenue Overview</h5>
                    <p class="text-muted small">Monthly revenue for the current year</p>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Recent Orders</h5>
                    <p class="text-muted small">Latest transactions</p>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentOrders as $order)
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="list-group-item list-group-item-action border-0 px-4 py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1 fw-bold">Order #{{ $order->id }}</h6>
                                        <small class="text-muted">{{ $order->user->name }}</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="fw-bold text-primary">${{ number_format($order->total_price, 2) }}</span>
                                        <div>
                                            <span class="badge-status badge-{{ $order->status }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="fw-bold mb-0">Low Stock Products</h5>
                    <p class="text-muted small">Products that need restocking</p>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Current Stock</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lowStockProducts as $product)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if($product->image)
                                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="40" height="40" style="object-fit: cover; border-radius: 8px;">
                                                @else
                                                    <div class="bg-light rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                        <i class="fas fa-box text-muted"></i>
                                                    </div>
                                                @endif
                                                <span class="fw-semibold">{{ $product->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                                        <td>
                                            <span class="badge-status badge-pending">{{ $product->stock }} left</span>
                                        </td>
                                        <td class="fw-bold text-primary">${{ number_format($product->price, 2) }}</td>
                                        <td>
                                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit me-1"></i> Update
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                                            <p class="text-muted mb-0">All products have sufficient stock!</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    var ctx = document.getElementById("revenueChart").getContext('2d');
    var myLineChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: "Revenue",
                tension: 0.4,
                backgroundColor: "rgba(174, 68, 90, 0.05)",
                borderColor: "#AE445A",
                pointRadius: 4,
                pointBackgroundColor: "#F39F5A",
                pointBorderColor: "#AE445A",
                pointHoverRadius: 6,
                pointHoverBackgroundColor: "#F39F5A",
                pointHoverBorderColor: "#662549",
                borderWidth: 2,
                fill: true,
                data: {!! json_encode($chartData) !!},
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `Revenue: $${context.raw.toFixed(2)}`;
                        }
                    }
                },
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return '$' + value;
                        }
                    },
                    grid: {
                        color: "#e5e7eb"
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush