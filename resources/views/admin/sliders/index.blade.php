@extends('admin.layouts.app')
@section('title', 'Sliders')
@section('page-title', 'Slider Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p style="color:var(--muted);font-size:.85rem;margin:0;">Manage homepage hero sliders</p>
    </div>
    <a href="{{ route('admin.sliders.create') }}" class="btn-accent text-decoration-none" style="border-radius:10px;padding:.6rem 1.3rem;display:inline-flex;align-items:center;gap:.5rem;">
        <i class="bi bi-plus-lg"></i> Add Slider
    </a>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h5><i class="bi bi-images me-2" style="color:var(--accent2);"></i>All Sliders ({{ $sliders->count() }})</h5>
    </div>
    <table class="table table-dark-custom">
        <thead>
            <tr>
                <th>#</th>
                <th>Preview</th>
                <th>Title</th>
                <th>Subtitle</th>
                <th>Button Text</th>
                <th>Order</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sliders as $slider)
            <tr>
                <td style="color:var(--muted);">{{ $slider->id }}</td>
                <td>
                    <img src="{{ $slider->image }}" class="thumb-slider" alt="{{ $slider->title }}"
                         onerror="this.src='https://via.placeholder.com/90x50/1e2128/6c63ff?text=IMG'">
                </td>
                <td style="font-weight:600;">{{ $slider->title }}</td>
                <td style="color:var(--muted);font-size:.85rem;">{{ Str::limit($slider->subtitle, 35) }}</td>
                <td>
                    @if($slider->button_text)
                        <span style="background:rgba(108,99,255,.12);color:var(--accent);border-radius:6px;padding:2px 8px;font-size:.78rem;">{{ $slider->button_text }}</span>
                    @else
                        <span style="color:var(--muted);">—</span>
                    @endif
                </td>
                <td style="color:var(--muted);">{{ $slider->sort_order }}</td>
                <td>
                    @if($slider->is_active)
                        <span class="badge-active"><i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Active</span>
                    @else
                        <span class="badge-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.sliders.edit', $slider->id) }}" class="btn-edit-soft text-decoration-none">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.sliders.destroy', $slider->id) }}" method="POST"
                              onsubmit="return confirm('Delete this slider?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger-soft">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:3rem;color:var(--muted);">
                    <div style="font-size:2.5rem;margin-bottom:.5rem;opacity:.3;">🖼️</div>
                    No sliders found. <a href="{{ route('admin.sliders.create') }}" style="color:var(--accent);">Add your first slider →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
