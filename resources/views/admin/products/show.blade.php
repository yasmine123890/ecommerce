@extends('layouts.admin')

@section('title', 'View Product - UrbanFlow')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 pb-0">
            <h5 class="fw-bold mb-0">Product Details</h5>
            <p class="text-muted small">Complete information about {{ $product->name }}</p>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 text-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" 
                             class="img-fluid rounded-3 shadow-sm" 
                             style="max-height: 300px; object-fit: cover;"
                             alt="{{ $product->name }}">
                    @else
                        <div class="bg-light p-5 rounded-3">
                            <i class="fas fa-image fa-5x text-muted"></i>
                            <p class="mt-2 text-muted">No image available</p>
                        </div>
                    @endif
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Product ID</label>
                            <p class="fw-bold mb-0">#{{ $product->id }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Name</label>
                            <p class="fw-bold mb-0">{{ $product->name }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Category</label>
                            <p class="mb-0">{{ $product->category->name ?? 'Uncategorized' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Gender</label>
                            <p class="mb-0">
                                <span class="badge" style="background: {{ $product->gender == 'men' ? '#451952' : ($product->gender == 'women' ? '#AE445A' : '#F39F5A') }}; color: white;">
                                    {{ ucfirst($product->gender ?? 'N/A') }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Category Type</label>
                            <p class="mb-0">
                                <span class="badge bg-secondary">{{ ucfirst($product->category_type ?? 'N/A') }}</span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Brand</label>
                            <p class="mb-0">{{ $product->brand ?? 'Not specified' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Price</label>
                            <p class="h4 text-primary mb-0">${{ number_format($product->price, 2) }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Stock</label>
                            <p class="mb-0">
                                @if($product->stock <= 5)
                                    <span class="badge bg-danger">{{ $product->stock }} units left</span>
                                @elseif($product->stock <= 10)
                                    <span class="badge bg-warning text-dark">{{ $product->stock }} units left</span>
                                @else
                                    <span class="badge bg-success">{{ $product->stock }} units</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Size Type</label>
                            <p class="mb-0">{{ ucfirst($product->size_type ?? 'Standard') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Material</label>
                            <p class="mb-0">{{ $product->material ?? 'Not specified' }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small text-uppercase">Sizes</label>
                            <p class="mb-0">{{ $product->sizes ? implode(', ', json_decode($product->sizes, true)) : 'Standard size' }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small text-uppercase">Colors</label>
                            <p class="mb-0">{{ $product->colors ? implode(', ', json_decode($product->colors, true)) : 'Not specified' }}</p>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="text-muted small text-uppercase">Description</label>
                            <p class="mb-0">{{ $product->description ?: 'No description provided.' }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Created At</label>
                            <p class="mb-0">{{ $product->created_at->format('F d, Y H:i:s') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small text-uppercase">Last Updated</label>
                            <p class="mb-0">{{ $product->updated_at->format('F d, Y H:i:s') }}</p>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="fas fa-arrow-left me-2"></i>Back
                        </a>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary px-4">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger px-4" onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="fas fa-trash me-2"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection