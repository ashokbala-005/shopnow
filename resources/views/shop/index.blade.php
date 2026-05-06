{{-- resources/views/shop/index.blade.php --}}
{{-- Updated with dynamic DB slider + dynamic products --}}

@extends('layouts.app')
@section('title', 'ShopNow - Home')

@section('content')

{{-- ── Dynamic Hero Slider ── --}}
@if($sliders->count() > 0)
<div id="heroSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">

    {{-- Indicators --}}
    @if($sliders->count() > 1)
    <div class="carousel-indicators">
        @foreach($sliders as $i => $slide)
            <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="{{ $i }}"
                    class="{{ $i === 0 ? 'active' : '' }}" style="border-radius:50%;width:8px;height:8px;"></button>
        @endforeach
    </div>
    @endif

    <div class="carousel-inner">
        @foreach($sliders as $i => $slider)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
            <div style="
                background: {{ $slider->image ? "url('{$slider->image}') center/cover no-repeat" : 'linear-gradient(135deg,#1a1a2e,#0f3460)' }};
                min-height: 420px;
                position: relative;
                display: flex; align-items: center;
            ">
                {{-- Overlay --}}
                <div style="position:absolute;inset:0;background:linear-gradient(90deg,rgba(0,0,0,.65) 0%,rgba(0,0,0,.2) 60%,transparent 100%);"></div>

                <div class="container position-relative py-5">
                    <div class="col-lg-6">
                        @if($slider->subtitle)
                            <p style="color:rgba(255,255,255,.7);font-size:.85rem;letter-spacing:2px;text-transform:uppercase;margin-bottom:.5rem;">{{ $slider->subtitle }}</p>
                        @endif
                        <h1 style="font-family:'Playfair Display',serif;font-size:clamp(1.8rem,4vw,3rem);color:#fff;line-height:1.2;margin-bottom:1.2rem;">
                            {{ $slider->title }}
                        </h1>
                        @if($slider->button_text)
                            <a href="{{ $slider->button_link ?? '/shop' }}"
                               style="display:inline-flex;align-items:center;gap:.5rem;background:var(--accent);color:#fff;padding:.75rem 2rem;border-radius:50px;font-weight:600;text-decoration:none;transition:all .2s;"
                               onmouseover="this.style.transform='translateY(-2px)'"
                               onmouseout="this.style.transform='translateY(0)'">
                                {{ $slider->button_text }} <i class="bi bi-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($sliders->count() > 1)
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev"
            style="width:50px;">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next"
            style="width:50px;">
        <span class="carousel-control-next-icon"></span>
    </button>
    @endif
</div>

@else
{{-- Fallback static hero --}}
<section class="hero-section">
    <div class="container position-relative">
        <div class="col-lg-7">
            <h1 class="hero-title">Discover <em>Premium</em><br>Products You Love</h1>
            <p class="hero-subtitle">Curated selection of top-quality items.</p>
            <a href="#products" class="btn btn-hero"><i class="bi bi-arrow-down me-2"></i>Shop Now</a>
        </div>
    </div>
</section>
@endif

{{-- ── Products Grid ── --}}
<section id="products" class="py-5">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <div>
                <h2 class="section-title">Featured Products</h2>
                <p class="text-muted mt-3 mb-0" style="font-size:.9rem;">{{ $products->count() }} items available</p>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="text-center py-5" style="color:#888;">
                <div style="font-size:4rem;margin-bottom:1rem;opacity:.3;">📦</div>
                <p>No products yet. <a href="{{ url('/admin/products/create') }}" style="color:var(--accent);">Add products from the admin panel →</a></p>
            </div>
        @else
        <div class="row g-4">
            @foreach($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="{{ $product->image ?? 'https://via.placeholder.com/400x400/f0ede8/1a1a2e?text=Product' }}"
                             alt="{{ $product->name }}" loading="lazy"
                             onerror="this.src='https://via.placeholder.com/400x400/f0ede8/1a1a2e?text=No+Image'">
                        @if($product->is_new)
                            <span class="badge-new">New</span>
                        @endif
                    </div>
                    <div class="product-body">
                        <p class="product-category">{{ $product->category }}</p>
                        <h6 class="product-name">{{ $product->name }}</h6>
                        <div class="star-rating mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $product->rating ? '-fill' : '' }}"></i>
                            @endfor
                            <span style="color:var(--text-muted);font-size:.75rem;margin-left:4px;">({{ $product->reviews }})</span>
                        </div>
                        <div class="product-price">
                            ₹{{ number_format($product->price) }}
                            @if($product->old_price)
                                <span class="old-price">₹{{ number_format($product->old_price) }}</span>
                            @endif
                        </div>

                        @auth
                            <form action="{{ url('/cart/add') }}" method="POST">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="name" value="{{ $product->name }}">
                                <input type="hidden" name="price" value="{{ $product->price }}">
                                <input type="hidden" name="image" value="{{ $product->image }}">
                                <button type="submit" class="btn-cart">
                                    <i class="bi bi-bag-plus me-1"></i> Add to Cart
                                </button>
                            </form>
                        @else
                            <a href="{{ url('/login') }}" class="btn-cart d-block text-center text-decoration-none" style="color:#fff;">
                                <i class="bi bi-bag-plus me-1"></i> Add to Cart
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

@endsection
