@extends('admin.layouts.app')
@section('title', isset($slider) ? 'Edit Slider' : 'Add Slider')
@section('page-title', isset($slider) ? 'Edit Slider' : 'Add New Slider')

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.sliders.index') }}" style="color:var(--muted);text-decoration:none;font-size:.88rem;">
        <i class="bi bi-arrow-left me-1"></i>Back to Sliders
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="form-card">
            <form action="{{ isset($slider) ? route('admin.sliders.update', $slider->id) : route('admin.sliders.store') }}"
                  method="POST" enctype="multipart/form-data">
                @csrf
                @if(isset($slider)) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label-dark">Slide Title *</label>
                        <input type="text" name="title" class="form-control-dark"
                               value="{{ old('title', $slider->title ?? '') }}"
                               placeholder="e.g. Summer Sale Collection" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Subtitle / Description</label>
                        <textarea name="subtitle" class="form-control-dark" rows="2"
                                  placeholder="Short tagline shown below the title">{{ old('subtitle', $slider->subtitle ?? '') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-dark">Button Text</label>
                        <input type="text" name="button_text" class="form-control-dark"
                               value="{{ old('button_text', $slider->button_text ?? '') }}"
                               placeholder="e.g. Shop Now">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label-dark">Button Link (URL)</label>
                        <input type="text" name="button_link" class="form-control-dark"
                               value="{{ old('button_link', $slider->button_link ?? '') }}"
                               placeholder="e.g. /shop">
                    </div>

                    <div class="col-12">
                        <label class="form-label-dark">Slide Image *</label>
                        <input type="file" name="image" class="form-control-dark" accept="image/*"
                               onchange="previewImage(this, 'sliderPreview')"
                               {{ isset($slider) ? '' : 'required' }}>
                        <small style="color:var(--muted);font-size:.75rem;">Recommended: 1400×500px, JPG/PNG/WebP, max 2MB</small>

                        <div id="sliderPreview" class="mt-3" style="{{ isset($slider) ? '' : 'display:none;' }}">
                            <img src="{{ isset($slider) ? $slider->image : '' }}"
                                 style="max-width:100%;border-radius:10px;border:1px solid var(--border);max-height:200px;object-fit:cover;" alt="Preview">
                        </div>
                    </div>

                    {{-- OR use Image URL --}}
                    <div class="col-12">
                        <label class="form-label-dark">— OR — Image URL (instead of upload)</label>
                        <input type="text" name="image_url" class="form-control-dark"
                               value="{{ old('image_url', $slider->image ?? '') }}"
                               placeholder="https://images.unsplash.com/..."
                               onchange="previewUrl(this, 'sliderPreview2')">
                        <div id="sliderPreview2" class="mt-2" style="display:none;">
                            <img src="" style="max-width:100%;border-radius:10px;border:1px solid var(--border);max-height:150px;object-fit:cover;" alt="Preview">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label-dark">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control-dark"
                               value="{{ old('sort_order', $slider->sort_order ?? 0) }}" min="0">
                    </div>

                    <div class="col-md-4 d-flex align-items-end pb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="sliderActive"
                                   {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="sliderActive" style="color:var(--text);font-size:.9rem;">Active</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-3 mt-4">
                    <button type="submit" class="btn-accent" style="border-radius:10px;padding:.7rem 2rem;">
                        <i class="bi bi-{{ isset($slider) ? 'check2' : 'plus-circle' }} me-2"></i>
                        {{ isset($slider) ? 'Update Slider' : 'Create Slider' }}
                    </button>
                    <a href="{{ route('admin.sliders.index') }}" class="btn" style="background:var(--hover);color:var(--muted);border:1px solid var(--border);border-radius:10px;padding:.7rem 1.5rem;text-decoration:none;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="form-card">
            <h6 style="font-family:'Syne',sans-serif;color:#fff;margin-bottom:1rem;"><i class="bi bi-info-circle me-2" style="color:var(--accent);"></i>Tips</h6>
            <ul style="color:var(--muted);font-size:.85rem;padding-left:1.2rem;line-height:2;">
                <li>Use high-quality landscape images</li>
                <li>Keep titles short (3–6 words)</li>
                <li>Lower sort order = shown first</li>
                <li>You can use Unsplash URLs directly</li>
                <li>Disable a slider without deleting it</li>
            </ul>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImage(input, previewId) {
    const div = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            div.style.display = 'block';
            div.querySelector('img').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
function previewUrl(input, previewId) {
    const div = document.getElementById(previewId);
    if (input.value) {
        div.style.display = 'block';
        div.querySelector('img').src = input.value;
    }
}
</script>
@endpush
