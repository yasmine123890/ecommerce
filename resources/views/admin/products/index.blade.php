@extends('layouts.admin')

@section('title', 'Manage Products - UrbanFlow')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Products</h1>
            <p class="text-muted mb-0">Manage your product inventory</p>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Product
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>cat-id</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                            <tr>
                                <td class="ps-4 fw-semibold">#{{ $product->id }}</td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 10px;">
                                    @else
                                        <img src="https://via.placeholder.com/50x50">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <small class="text-muted">{{ $product->brand ?? 'No brand' }}</small>
                                </td>
                                <td>
                                    @php
                                        $genderColors = [
                                            'men' => '#451952',
                                            'women' => '#AE445A',
                                            'kids' => '#F39F5A',
                                        ];
                                        $color = $genderColors[$product->gender] ?? '#6c757d';
                                    @endphp
                                    <span class="badge" style="background: {{ $color }}; color: white;">
                                        {{ ucfirst($product->gender ?? 'N/A') }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($product->category_id ?? 'N/A') }}
                                    </span>
                                </td>
                                <td class="fw-bold text-primary">${{ number_format($product->price, 2) }}</td>
                                <td>
                                    @if($product->stock <= 5)
                                        <span class="badge bg-danger">{{ $product->stock }} left</span>
                                    @elseif($product->stock <= 10)
                                        <span class="badge bg-warning text-dark">{{ $product->stock }} left</span>
                                    @else
                                        <span class="badge bg-success">{{ $product->stock }} in stock</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('admin.products.show', $product->id) }}" 
                                           class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.products.edit', $product->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="card-footer bg-white border-0 px-4 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                
                <small class="text-muted">
                    Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} 
                    of {{ $products->total() }} results
                </small>

                <div>
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        border-radius: 8px !important;
        margin: 0 3px;
        color: #AE445A;
    }

    .page-item.active .page-link {
        background-color: #AE445A;
        border-color: #AE445A;
        color: #fff;
    }

    .btn-outline-info {
        color: #0dcaf0;
        border-color: #0dcaf0;
    }
    .btn-outline-info:hover {
        background: #0dcaf0;
        color: white;
    }

    .btn-outline-primary {
        color: #AE445A;
        border-color: #AE445A;
    }
    .btn-outline-primary:hover {
        background: #AE445A;
        color: white;
    }

    .btn-outline-danger {
        color: #dc2626;
        border-color: #dc2626;
    }
    .btn-outline-danger:hover {
        background: #dc2626;
        color: white;
    }
</style>
@endpush