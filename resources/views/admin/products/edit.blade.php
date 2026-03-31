@extends('layouts.admin')

@section('title', 'Edit Product - UrbanFlow')

@section('content')
<div class="container-fluid py-4">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-0 pt-4 pb-0">
            <h5 class="fw-bold mb-0">Edit Product: {{ $product->name }}</h5>
            <p class="text-muted small">Update product information</p>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               name="name" value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <select class="form-select @error('category_id') is-invalid @enderror" name="category_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Gender *</label>
                        <select class="form-select @error('gender') is-invalid @enderror" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="men" {{ old('gender', $product->gender) == 'men' ? 'selected' : '' }}>Men</option>
                            <option value="women" {{ old('gender', $product->gender) == 'women' ? 'selected' : '' }}>Women</option>
                            <option value="kids" {{ old('gender', $product->gender) == 'kids' ? 'selected' : '' }}>Kids</option>
                            <option value="unisex" {{ old('gender', $product->gender) == 'unisex' ? 'selected' : '' }}>Unisex</option>
                        </select>
                        @error('gender')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Category Type *</label>
                        <select class="form-select @error('category_type') is-invalid @enderror" name="category_type" required>
                            <option value="">Select Type</option>
                            <option value="clothing" {{ old('category_type', $product->category_type) == 'clothing' ? 'selected' : '' }}>Clothing</option>
                            <option value="shoes" {{ old('category_type', $product->category_type) == 'shoes' ? 'selected' : '' }}>Shoes</option>
                            <option value="accessories" {{ old('category_type', $product->category_type) == 'accessories' ? 'selected' : '' }}>Accessories</option>
                        </select>
                        @error('category_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              name="description" rows="4">{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Price *</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                   name="price" value="{{ old('price', $product->price) }}" required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Stock Quantity *</label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
                               name="stock" value="{{ old('stock', $product->stock) }}" required>
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Brand</label>
                        <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                               name="brand" value="{{ old('brand', $product->brand) }}" placeholder="Brand name">
                        @error('brand')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Size Type</label>
                        <select class="form-select @error('size_type') is-invalid @enderror" name="size_type">
                            <option value="standard" {{ old('size_type', $product->size_type) == 'standard' ? 'selected' : '' }}>Standard (One Size)</option>
                            <option value="clothing" {{ old('size_type', $product->size_type) == 'clothing' ? 'selected' : '' }}>Clothing (S, M, L, XL)</option>
                            <option value="shoes" {{ old('size_type', $product->size_type) == 'shoes' ? 'selected' : '' }}>Shoes (36-44)</option>
                        </select>
                        @error('size_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Material</label>
                        <input type="text" class="form-control @error('material') is-invalid @enderror" 
                               name="material" value="{{ old('material', $product->material) }}" placeholder="e.g., Cotton, Leather">
                        @error('material')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Sizes (JSON format)</label>
                        <input type="text" class="form-control @error('sizes') is-invalid @enderror" 
                               name="sizes" value="{{ old('sizes', json_encode($product->sizes)) }}" placeholder='["S","M","L","XL"]'>
                        @error('sizes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Current: {{ json_encode($product->sizes) }}</small>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Colors (JSON format)</label>
                        <input type="text" class="form-control @error('colors') is-invalid @enderror" 
                               name="colors" value="{{ old('colors', json_encode($product->colors)) }}" placeholder='["Black","White"]'>
                        @error('colors')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Current: {{ json_encode($product->colors) }}</small>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-semibold">Current Image</label>
                    @if($product->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 style="max-width: 150px; max-height: 150px; border-radius: 8px;">
                        </div>
                    @endif
                    <input type="file" class="form-control @error('image') is-invalid @enderror" 
                           name="image" accept="image/*" id="imageInput">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Leave empty to keep current image. Max size: 2MB</small>
                    <div class="mt-2" id="imagePreview"></div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary px-4">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '200px';
                img.style.maxHeight = '200px';
                img.style.borderRadius = '8px';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush