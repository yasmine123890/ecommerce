@extends('layouts.admin')

@section('title', 'Manage Orders - UrbanFlow')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Orders</h1>
            <p class="text-muted mb-0">Manage and track customer orders</p>
        </div>
        <div class="d-flex gap-2">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-filter me-2"></i>Filter by Status
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="{{ route('admin.orders.index') }}">All Orders</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'pending']) }}">Pending</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'processing']) }}">Processing</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'shipped']) }}">Shipped</a></li>
                    <li><a class="dropdown-item" href="{{ route('admin.orders.index', ['status' => 'delivered']) }}">Delivered</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number">{{ $totalOrders ?? $orders->total() }}</div>
                        <div class="stat-label">Total Orders</div>
                    </div>
                    <div class="stat-icon-sm">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number text-warning">{{ $pendingCount ?? 0 }}</div>
                        <div class="stat-label">Pending</div>
                    </div>
                    <div class="stat-icon-sm">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number text-info">{{ $processingCount ?? 0 }}</div>
                        <div class="stat-label">Processing</div>
                    </div>
                    <div class="stat-icon-sm">
                        <i class="fas fa-spinner"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-number text-success">{{ $deliveredCount ?? 0 }}</div>
                        <div class="stat-label">Delivered</div>
                    </div>
                    <div class="stat-icon-sm">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Order ID</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Order Date</th>
                            <th>Items</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-semibold">#{{ $order->id }}</span>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    <span class="fw-semibold">{{ $order->user->name }}</span>
                                    <small class="text-muted">{{ $order->user->email }}</small>
                                </div>
                            </td>
                            <td>
                                <span class="fw-bold text-primary">${{ number_format($order->total_price, 2) }}</span>
                            </td>
                            <td>
                                <select class="form-select form-select-sm update-status w-auto" 
                                        data-order-id="{{ $order->id }}"
                                        style="min-width: 110px;">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }} class="badge-pending">
                                        ⏳ Pending
                                    </option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }} class="badge-processing">
                                        🔄 Processing
                                    </option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }} class="badge-shipped">
                                        📦 Shipped
                                    </option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }} class="badge-delivered">
                                        ✅ Delivered
                                    </option>
                                </select>
                            </td>
                            <td>
                                <small class="text-muted">{{ $order->created_at->format('M d, Y H:i') }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $order->items->count() }} items</span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary view-order" 
                                        data-order-id="{{ $order->id }}">
                                    <i class="fas fa-eye me-1"></i> View
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3 d-block"></i>
                                <h5 class="text-muted">No orders found</h5>
                                <p class="text-muted">Orders will appear here once customers place them.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($orders->hasPages())
        <div class="card-footer bg-white border-0 pt-0 pb-4">
            <div class="d-flex justify-content-center">
                {{ $orders->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pt-4 px-4" style="background: linear-gradient(135deg, #451952, #662549);">
                <h5 class="modal-title text-white">
                    <i class="fas fa-receipt me-2"></i>Order Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body px-4 py-4" id="orderDetails">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;"></div>
@endsection

@push('styles')
<style>
    .stat-card {
        background: white;
        border-radius: 16px;
        transition: all 0.3s;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(69,25,82,0.1);
    }
    .stat-number {
        font-size: 1.8rem;
        font-weight: 800;
        color: #451952;
        line-height: 1.2;
    }
    .stat-label {
        font-size: 0.8rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    .stat-icon-sm {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, rgba(243,159,90,0.15), rgba(174,68,90,0.15));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        color: #AE445A;
    }
    .text-warning {
        color: #F39F5A !important;
    }
    .text-info {
        color: #AE445A !important;
    }
    .text-success {
        color: #662549 !important;
    }
    .update-status {
        background: rgba(69,25,82,0.05);
        border: 1px solid rgba(69,25,82,0.2);
        border-radius: 20px;
        font-size: 0.8rem;
        padding: 0.3rem 0.8rem;
        cursor: pointer;
    }
    .update-status:focus {
        border-color: #AE445A;
        box-shadow: 0 0 0 2px rgba(174,68,90,0.2);
    }
    .btn-outline-primary {
        border-color: #AE445A;
        color: #AE445A;
    }
    .btn-outline-primary:hover {
        background: #AE445A;
        border-color: #AE445A;
        color: white;
    }
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
    }
    .badge-pending { background: #FEF3C7; color: #D97706; }
    .badge-processing { background: #E0E7FF; color: #4F46E5; }
    .badge-shipped { background: #DBEAFE; color: #2563EB; }
    .badge-delivered { background: #D1FAE5; color: #059669; }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Update order status
        $('.update-status').change(function() {
            var orderId = $(this).data('order-id');
            var status = $(this).val();
            var $select = $(this);
            
            $.ajax({
                url: '/admin/orders/' + orderId + '/status',
                type: 'PUT',
                data: {
                    _token: '{{ csrf_token() }}',
                    status: status
                },
                success: function(response) {
                    showToast('success', 'Order status updated successfully');
                    
                    // Update the status badge in the modal if it's open
                    if ($('#orderDetailsModal').is(':visible')) {
                        loadOrderDetails(orderId);
                    }
                },
                error: function(xhr) {
                    showToast('error', 'Failed to update order status');
                    // Revert select value
                    $select.val($select.data('original-value'));
                }
            });
        });
        
        // View order details
        $('.view-order').click(function() {
            var orderId = $(this).data('order-id');
            loadOrderDetails(orderId);
            $('#orderDetailsModal').modal('show');
        });
        
        function loadOrderDetails(orderId) {
            $('#orderDetails').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `);
            
            $.ajax({
                url: '/admin/orders/' + orderId,
                type: 'GET',
                success: function(response) {
                    var order = response.order;
                    var items = response.order.items;
                    
                    var statusColors = {
                        'pending': '#F39F5A',
                        'processing': '#AE445A',
                        'shipped': '#662549',
                        'delivered': '#451952'
                    };
                    
                    var html = `
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="card bg-light border-0 rounded-3 p-3">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-user me-2 text-primary"></i>Customer Information</h6>
                                    <p class="mb-1"><strong>Name:</strong> ${order.user.name}</p>
                                    <p class="mb-1"><strong>Email:</strong> ${order.user.email}</p>
                                    <p class="mb-0"><strong>Order Date:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card bg-light border-0 rounded-3 p-3">
                                    <h6 class="fw-bold mb-3"><i class="fas fa-truck me-2 text-primary"></i>Order Status</h6>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge" style="background: ${statusColors[order.status]}; color: white; padding: 8px 16px;">
                                            ${order.status.toUpperCase()}
                                        </span>
                                        <small class="text-muted">Last updated: ${new Date(order.updated_at).toLocaleString()}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold mt-4 mb-3"><i class="fas fa-box me-2 text-primary"></i>Order Items</h6>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Unit Price</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                    `;
                    
                    items.forEach(function(item) {
                        html += `
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="bg-light rounded-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="fas fa-tshirt text-muted"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold">${item.product.name}</div>
                                            <small class="text-muted">SKU: #${item.product.id}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>${item.quantity}</td>
                                <td>$${parseFloat(item.price).toFixed(2)}</td>
                                <td class="text-end fw-semibold">$${(item.price * item.quantity).toFixed(2)}</td>
                            </tr>
                        `;
                    });
                    
                    html += `
                                </tbody>
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                        <td class="text-end fw-bold">$${parseFloat(order.total_price).toFixed(2)}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Shipping:</td>
                                        <td class="text-end">Free</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td colspan="3" class="text-end fw-bold fs-5">Total:</td>
                                        <td class="text-end fw-bold fs-5 text-primary">$${parseFloat(order.total_price).toFixed(2)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    `;
                    
                    $('#orderDetails').html(html);
                },
                error: function() {
                    $('#orderDetails').html(`
                        <div class="text-center py-4">
                            <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3 d-block"></i>
                            <h5 class="text-danger">Error loading order details</h5>
                            <p class="text-muted">Please try again later.</p>
                        </div>
                    `);
                }
            });
        }
        
        function showToast(type, message) {
            var bgClass = type === 'success' ? 'bg-success' : 'bg-danger';
            var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            var toast = `
                <div class="toast align-items-center text-white ${bgClass} border-0 show" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas ${icon} me-2"></i>${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            `;
            
            $('.toast-container').append(toast);
            
            setTimeout(function() {
                $('.toast-container .toast').last().remove();
            }, 3000);
        }
    });
</script>
@endpush