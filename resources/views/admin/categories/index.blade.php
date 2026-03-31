@extends('layouts.admin')

@section('title', 'Manage Categories - UrbanFlow')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Categories</h1>
            <p class="text-muted mb-0">Manage your product categories</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fas fa-plus me-2"></i>Add New Category
        </button>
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
                            <th>Products</th>
                            <th>Created At</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td class="ps-4 fw-semibold">#{{ $category->id }}</td>
                            <td>
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" 
                                         style="width: 45px; height: 45px; object-fit: cover; border-radius: 10px;"
                                         alt="{{ $category->name }}">
                                @else
                                    <div class="bg-light rounded-2 d-flex align-items-center justify-content-center" 
                                         style="width: 45px; height: 45px;">
                                        <i class="fas fa-tag text-muted"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $category->name }}</div>
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-box me-1"></i> {{ $category->products_count ?? 0 }} products
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</small>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-flex gap-2 justify-content-end">
                                    <button class="btn btn-sm btn-outline-info edit-category" 
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}"
                                            data-image="{{ $category->image }}"
                                            data-url="{{ route('admin.categories.update', $category->id) }}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" 
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                onclick="return confirm('Are you sure? This will affect products in this category.')">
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
        @if($categories->hasPages())
        <div class="card-footer bg-white border-0 pt-0 pb-4">
            <div class="d-flex justify-content-center">
                {{ $categories->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-tag text-primary"></i>
                            </span>
                            <input type="text" class="form-control" name="name" placeholder="Enter category name" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Image (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-image text-primary"></i>
                            </span>
                            <input type="file" class="form-control" name="image" accept="image/*" id="modalImageInput">
                        </div>
                        <small class="text-muted">Recommended size: 100x100px</small>
                        <div class="mt-2" id="modalImagePreview"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <form id="editCategoryForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body px-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-tag text-primary"></i>
                            </span>
                            <input type="text" class="form-control" name="name" id="editCategoryName" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Current Image</label>
                        <div id="currentImageContainer" class="mb-2"></div>
                        <label class="form-label fw-semibold">Change Image (Optional)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-image text-primary"></i>
                            </span>
                            <input type="file" class="form-control" name="image" accept="image/*" id="editImageInput">
                        </div>
                        <small class="text-muted">Leave empty to keep current image</small>
                        <div class="mt-2" id="editImagePreview"></div>
                    </div>
                </div>
                <div class="modal-footer border-0 pb-4 px-4">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table > :not(caption) > * > * {
        padding: 1rem 0.5rem;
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
    .badge.bg-primary {
        background-color: rgba(174, 68, 90, 0.15) !important;
        color: #AE445A !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Add modal image preview
    document.getElementById('modalImageInput')?.addEventListener('change', function(e) {
        const preview = document.getElementById('modalImagePreview');
        preview.innerHTML = '';
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '150px';
                img.style.maxHeight = '150px';
                img.style.borderRadius = '10px';
                img.style.objectFit = 'cover';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });
    
    // Edit modal handlers
    document.querySelectorAll('.edit-category').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const image = this.dataset.image;
            const url = this.dataset.url;
            
            document.getElementById('editCategoryName').value = name;
            document.getElementById('editCategoryForm').action = url;
            
            // Show current image
            const currentImageContainer = document.getElementById('currentImageContainer');
            if (image) {
                currentImageContainer.innerHTML = `
                    <img src="/storage/${image}" 
                         style="max-width: 100px; max-height: 100px; border-radius: 10px; object-fit: cover;">
                `;
            } else {
                currentImageContainer.innerHTML = '<p class="text-muted">No image</p>';
            }
            
            // Clear previews
            document.getElementById('editImagePreview').innerHTML = '';
            document.getElementById('editImageInput').value = '';
            
            $('#editCategoryModal').modal('show');
        });
    });
    
    // Edit modal image preview
    document.getElementById('editImageInput')?.addEventListener('change', function(e) {
        const preview = document.getElementById('editImagePreview');
        preview.innerHTML = '';
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.maxWidth = '150px';
                img.style.maxHeight = '150px';
                img.style.borderRadius = '10px';
                img.style.objectFit = 'cover';
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush