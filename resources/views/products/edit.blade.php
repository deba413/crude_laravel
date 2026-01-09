<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Product - Laravel 12 CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-label {
            font-weight: 500;
        }
        .product-image {
            border: 2px solid #ddd;
            padding: 5px;
            background: #f8f9fa;
        }
    </style>
</head>
<body>

<div class="bg-dark text-center text-white p-3">
    <h1>Product Management System</h1>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h3>Edit Product</h3>
                <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                    ← Back to Products
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-lg mt-3 border-0">
                <div class="card-header bg-dark text-white py-3">
                    <h4 class="mb-0">Edit Product Details</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('products.update', $product->id) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Product Name -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Product Name *</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $product->name) }}"
                                   placeholder="Enter product name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Image Display -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Current Image</label>
                            <div class="mb-3">
                                @if(empty($product->image) || $product->image === 'default.png')
                                    <img src="{{ asset('uploads/products/default.png') }}" 
                                         alt="Default Product Image" 
                                         width="180" 
                                         height="180" 
                                         class="product-image rounded">
                                    <p class="text-muted mt-2 mb-0">Default image</p>
                                @else
                                    <img src="{{ asset('uploads/products/' . $product->image) }}" 
                                         alt="Product Image" 
                                         width="180" 
                                         height="180" 
                                         class="product-image rounded">
                                @endif
                            </div>
                        </div>

                        <!-- New Image Upload -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Upload New Image (Optional)</label>
                            <input type="file"
                                   name="image"
                                   class="form-control @error('image') is-invalid @enderror"
                                   accept=".jpeg,.jpg,.png,.gif,.svg">
                            <div class="form-text">
                                Max file size: 2MB. Allowed formats: JPEG, PNG, JPG, GIF, SVG
                            </div>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">SKU (Stock Keeping Unit) *</label>
                            <input type="text"
                                   name="sku"
                                   class="form-control @error('sku') is-invalid @enderror"
                                   value="{{ old('sku', $product->sku) }}"
                                   placeholder="Enter unique SKU">
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Price *</label>
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="price"
                                       class="form-control @error('price') is-invalid @enderror"
                                       value="{{ old('price', $product->price) }}"
                                       placeholder="Enter price">
                            </div>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Status *</label>
                            <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                <option value="">-- Select Status --</option>
                                <option value="Active"
                                    {{ old('status', $product->status) == 'Active' ? 'selected' : '' }}>
                                    Active
                                </option>
                                <option value="Inactive"
                                    {{ old('status', $product->status) == 'Inactive' ? 'selected' : '' }}>
                                    Inactive
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-2"></i>Update Product
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Last Updated Info -->
            <div class="text-muted text-center mt-3">
                <small>Last updated: {{ $product->updated_at->format('M d, Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Show image preview when selecting a new image
    document.querySelector('input[name="image"]').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // You could add image preview functionality here
                console.log('Image selected:', file.name);
            }
            reader.readAsDataURL(file);
        }
    });
</script>

</body>
</html>