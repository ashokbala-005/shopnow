@extends('admin.layouts.app')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')
@section('page-title', isset($product) ? 'Edit Product' : 'Add New Product')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" style="color:var(--muted);text-decoration:none;font-size:.88rem;">
        <i class="bi bi-arrow-left me-1"></i>Back to Products
    </a>
</div>

<form action="{{ isset($product) ? route('admin.products.update', $product->id) : route('admin.products.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Main Details --}}
        <div class="col-lg-8">
            <div class="form-card mb-4">
                <h6 style="font-family:'Syne',sans-serif;color:#fff;margin-bottom:1.3rem;">
                    <i class="bi bi-info-circle me-2" style="color:var(--accent);"></i>Basic Information
                </h6>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-dark">Product Name *</label>
                        <input type="text" name="name" class="form-control-dark"
                               value="{{ old('name', $product->name ?? '') }}"
                               placeholder="e.g. Wireless Noise-Cancelling Headphones" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Description</label>
                        <textarea name="description" class="form-control-dark" rows="4"
                                  placeholder="Describe the product features, specs...">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-dark">Category *</label>
                        <select name="category" class="form-select-dark" required>
                            <option value="">Select Category</option>
                            @foreach(['Electronics','Fashion','Footwear','Home','Sports','Beauty','Books','Toys'] as $cat)
                                <option {{ old('category', $product->category ?? '') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-dark">Rating (1–5)</label>
                        <select name="rating" class="form-select-dark">
                            @for($i = 1; $i <= 5; $i++)
                                <option {{ old('rating', $product->rating ?? 5) == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
            </div>

            {{-- Pricing --}}
            <div class="form-card mb-4">
                <h6 style="font-family:'Syne',sans-serif;color:#fff;margin-bottom:1.3rem;">
                    <i class="bi bi-currency-rupee me-2" style="color:var(--green);"></i>Pricing
                </h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label-dark">Selling Price (₹) *</label>
                        <input type="number" name="price" class="form-control-dark"
                               value="{{ old('price', $product->price ?? '') }}"
                               placeholder="2999" min="0" step="0.01" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label-dark">Original Price (₹) <small style="text-transform:none;letter-spacing:0;">(optional, for strikethrough)</small></label>
                        <input type="number" name="old_price" class="form-control-dark"
                               value="{{ old('old_price', $product->old_price ?? '') }}"
                               placeholder="4999" min="0" step="0.01">
                    </div>
                </div>
            </div>

            {{-- Image --}}
            <div class="form-card">
                <h6 style="font-family:'Syne',sans-serif;color:#fff;margin-bottom:1.3rem;">
                    <i class="bi bi-image me-2" style="color:var(--accent2);"></i>Product Image
                </h6>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-dark">Upload Image File</label>
                        <input type="file" name="image" class="form-control-dark" accept="image/*"
                               onchange="previewImage(this)">
                        <small style="color:var(--muted);font-size:.75rem;">JPG/PNG/WebP, max 2MB. Recommended: 600×600px square</small>
                    </div>

                    <div id="uploadPreview" style="display:none;" class="col-12">
                        <img src="" style="max-width:200px;border-radius:10px;border:1px solid var(--border);" alt="Preview">
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">— OR — Image URL</label>
                        <input type="text" name="image_url" class="form-control-dark"
                               value="{{ old('image_url', $product->image ?? '') }}"
                               placeholder="https://images.unsplash.com/photo-...?w=600&q=80"
                               onchange="previewUrl(this)">
                    </div>

                    @if(isset($product) && $product->image)
                    <div class="col-12">
                        <label class="form-label-dark">Current Image</label><br>
                        <img src="{{ $product->image }}" style="max-width:120px;border-radius:10px;border:1px solid var(--border);" alt="Current"
                             onerror="this.src='https://via.placeholder.com/120x120/1e2128/6c63ff?text=IMG'">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Sidebar Options --}}
        <div class="col-lg-4">
            <div class="form-card mb-4">
                <h6 style="font-family:'Syne',sans-serif;color:#fff;margin-bottom:1.3rem;">
                    <i class="bi bi-toggles me-2" style="color:var(--gold);"></i>Options
                </h6>
                <div class="d-flex flex-column gap-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive"
                               {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isActive" style="color:var(--text);">Active (visible on store)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_new" value="1" id="isNew"
                               {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="isNew" style="color:var(--text);">Show "New" badge</label>
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label-dark">Review Count</label>
                    <input type="number" name="reviews" class="form-control-dark"
                           value="{{ old('reviews', $product->reviews ?? 0) }}" min="0">
                </div>
            </div>

            <div class="form-card" style="background:rgba(108,99,255,.06);border-color:rgba(108,99,255,.2);">
                <h6 style="font-family:'Syne',sans-serif;color:var(--accent);margin-bottom:.8rem;">Image Tips</h6>
                <ul style="color:var(--muted);font-size:.82rem;padding-left:1.2rem;line-height:2;">
                    <li>Square images look best in grid</li>
                    <li>Use Unsplash for free stock photos</li>
                    <li>White/neutral backgrounds work best</li>
                    <li>Add <code style="color:var(--accent);">?w=600&q=80</code> to Unsplash URLs</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn-accent" style="border-radius:10px;padding:.75rem 2.5rem;font-size:1rem;">
            <i class="bi bi-{{ isset($product) ? 'check2-circle' : 'plus-circle' }} me-2"></i>
            {{ isset($product) ? 'Update Product' : 'Add Product' }}
        </button>
        <a href="{{ route('admin.products.index') }}" class="btn" style="background:var(--hover);color:var(--muted);border:1px solid var(--border);border-radius:10px;padding:.75rem 1.5rem;text-decoration:none;">Cancel</a>

        @if(isset($product))
        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
              onsubmit="return confirm('Permanently delete this product?')" class="ms-auto">
            @csrf @method('DELETE')
            <button type="submit" style="background:rgba(255,101,132,.1);color:var(--accent2);border:1px solid rgba(255,101,132,.25);border-radius:10px;padding:.75rem 1.3rem;">
                <i class="bi bi-trash3 me-1"></i>Delete
            </button>
        </form>
        @endif
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewImage(input) {
    const div = document.getElementById('uploadPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            div.style.display = 'block';
            div.querySelector('img').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrl(input) {
    if (input.value) {
        const div = document.getElementById('uploadPreview');
        div.style.display = 'block';
        div.querySelector('img').src = input.value;
    }
}
</script>
@endpush
