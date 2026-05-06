@extends('admin.layouts.app')
@section('title', 'Products')
@section('page-title', 'Product Management')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <p style="color:var(--muted);font-size:.85rem;margin:0;">{{ $products->total() }} products total</p>
    <a href="{{ route('admin.products.create') }}" class="btn-accent text-decoration-none" style="border-radius:10px;padding:.6rem 1.3rem;display:inline-flex;align-items:center;gap:.5rem;">
        <i class="bi bi-plus-lg"></i> Add Product
    </a>
</div>

{{-- Search & Filter --}}
<div class="form-card mb-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label-dark">Search</label>
            <input type="text" name="search" class="form-control-dark" placeholder="Product name..."
                   value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label-dark">Category</label>
            <select name="category" class="form-select-dark">
                <option value="">All Categories</option>
                @foreach(['Electronics','Fashion','Footwear','Home','Sports'] as $cat)
                    <option {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label-dark">Status</label>
            <select name="status" class="form-select-dark">
                <option value="">All</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn-accent w-100" style="border-radius:10px;">Filter</button>
            <a href="{{ route('admin.products.index') }}" class="btn" style="background:var(--hover);color:var(--muted);border:1px solid var(--border);border-radius:10px;padding:.55rem .8rem;text-decoration:none;white-space:nowrap;">✕</a>
        </div>
    </form>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h5><i class="bi bi-box-seam me-2" style="color:var(--accent);"></i>Products</h5>
    </div>
    <table class="table table-dark-custom">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Old Price</th>
                <th>Rating</th>
                <th>New?</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td style="color:var(--muted);">{{ $product->id }}</td>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <img src="{{ $product->image }}" class="thumb-sm" alt="{{ $product->name }}"
                             onerror="this.src='https://via.placeholder.com/52x52/1e2128/6c63ff?text=P'">
                        <div>
                            <div style="font-weight:600;font-size:.88rem;">{{ Str::limit($product->name, 30) }}</div>
                            <div style="color:var(--muted);font-size:.75rem;">{{ $product->reviews ?? 0 }} reviews</div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="background:rgba(108,99,255,.1);color:var(--accent);border-radius:6px;padding:2px 8px;font-size:.75rem;">
                        {{ $product->category }}
                    </span>
                </td>
                <td style="color:var(--green);font-weight:700;">₹{{ number_format($product->price) }}</td>
                <td style="color:var(--muted);text-decoration:line-through;font-size:.85rem;">
                    {{ $product->old_price ? '₹'.number_format($product->old_price) : '—' }}
                </td>
                <td>
                    <span style="color:var(--gold);">{{ str_repeat('★', $product->rating ?? 0) }}{{ str_repeat('☆', 5 - ($product->rating ?? 0)) }}</span>
                </td>
                <td>
                    @if($product->is_new)
                        <span class="badge-active">New</span>
                    @else
                        <span style="color:var(--muted);">—</span>
                    @endif
                </td>
                <td>
                    @if($product->is_active)
                        <span class="badge-active"><i class="bi bi-circle-fill me-1" style="font-size:.5rem;"></i>Active</span>
                    @else
                        <span class="badge-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit-soft text-decoration-none">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                              onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger-soft"><i class="bi bi-trash3"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center" style="padding:3rem;color:var(--muted);">
                    <div style="font-size:2.5rem;margin-bottom:.5rem;opacity:.3;">📦</div>
                    No products found. <a href="{{ route('admin.products.create') }}" style="color:var(--accent);">Add your first product →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($products->hasPages())
    <div class="p-4 d-flex justify-content-center">
        {{ $products->links() }}
    </div>
    @endif
</div>

@endsection
