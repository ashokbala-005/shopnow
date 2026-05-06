@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card purple">
            <div class="stat-icon purple"><i class="bi bi-box-seam"></i></div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <div class="stat-label">Total Products</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card pink">
            <div class="stat-icon pink"><i class="bi bi-images"></i></div>
            <div class="stat-value">{{ $totalSliders }}</div>
            <div class="stat-label">Active Sliders</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card green">
            <div class="stat-icon green"><i class="bi bi-people"></i></div>
            <div class="stat-value">{{ $totalUsers }}</div>
            <div class="stat-label">Customers</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card gold">
            <div class="stat-icon gold"><i class="bi bi-bag-check"></i></div>
            <div class="stat-value">0</div>
            <div class="stat-label">Orders Today</div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="bi bi-lightning me-2" style="color:var(--gold);"></i>Quick Actions</h5>
            </div>
            <div class="p-4 d-flex flex-wrap gap-3">
                <a href="{{ route('admin.products.create') }}" class="btn-accent" style="border-radius:10px;padding:.65rem 1.4rem;text-decoration:none;display:flex;align-items:center;gap:.5rem;">
                    <i class="bi bi-plus-circle"></i> Add Product
                </a>
                <a href="{{ route('admin.sliders.create') }}" class="btn" style="background:rgba(255,101,132,.12);color:var(--accent2);border:1px solid rgba(255,101,132,.25);border-radius:10px;padding:.65rem 1.4rem;text-decoration:none;display:flex;align-items:center;gap:.5rem;">
                    <i class="bi bi-plus-circle"></i> Add Slider
                </a>
                <a href="{{ url('/') }}" target="_blank" class="btn" style="background:rgba(34,211,165,.1);color:var(--green);border:1px solid rgba(34,211,165,.25);border-radius:10px;padding:.65rem 1.4rem;text-decoration:none;display:flex;align-items:center;gap:.5rem;">
                    <i class="bi bi-eye"></i> View Store
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Recent Products & Sliders --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="bi bi-box-seam me-2" style="color:var(--accent);"></i>Recent Products</h5>
                <a href="{{ route('admin.products.index') }}" style="color:var(--accent);font-size:.82rem;text-decoration:none;">View all →</a>
            </div>
            <table class="table table-dark-custom">
                <thead>
                    <tr><th>Product</th><th>Price</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($recentProducts as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $product->image }}" class="thumb-sm" alt="{{ $product->name }}"
                                     onerror="this.src='https://via.placeholder.com/52x52/1e2128/6c63ff?text=P'">
                                <span style="font-weight:500;font-size:.88rem;">{{ Str::limit($product->name, 28) }}</span>
                            </div>
                        </td>
                        <td style="color:var(--green);font-weight:600;">₹{{ number_format($product->price) }}</td>
                        <td>
                            @if($product->is_active)
                                <span class="badge-active">Active</span>
                            @else
                                <span class="badge-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit-soft">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center" style="color:var(--muted);padding:2rem;">No products yet. <a href="{{ route('admin.products.create') }}" style="color:var(--accent);">Add one →</a></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="data-card">
            <div class="data-card-header">
                <h5><i class="bi bi-images me-2" style="color:var(--accent2);"></i>Active Sliders</h5>
                <a href="{{ route('admin.sliders.index') }}" style="color:var(--accent);font-size:.82rem;text-decoration:none;">View all →</a>
            </div>
            <table class="table table-dark-custom">
                <thead>
                    <tr><th>Preview</th><th>Title</th><th>Order</th></tr>
                </thead>
                <tbody>
                    @forelse($recentSliders as $slider)
                    <tr>
                        <td>
                            <img src="{{ $slider->image }}" class="thumb-slider" alt="{{ $slider->title }}"
                                 onerror="this.src='https://via.placeholder.com/90x50/1e2128/ff6584?text=S'">
                        </td>
                        <td style="font-size:.88rem;font-weight:500;">{{ Str::limit($slider->title, 22) }}</td>
                        <td><span style="color:var(--muted);">{{ $slider->sort_order }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center" style="color:var(--muted);padding:2rem;">No sliders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
