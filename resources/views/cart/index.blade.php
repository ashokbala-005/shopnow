@extends('layouts.app')

@section('title', 'Your Cart - ShopNow')

@section('content')
<div class="container py-5">
    <h2 class="section-title mb-4">Your Cart</h2>

    @if(empty($cart))
        <div class="text-center py-5">
            <div style="font-size:5rem;opacity:.2;margin-bottom:1rem;">🛒</div>
            <h5 class="text-muted">Your cart is empty</h5>
            <a href="{{ url('/') }}" class="btn btn-hero mt-3">Continue Shopping</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="table-responsive cart-table">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-center">Subtotal</th>
                                <th class="text-center">Remove</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                             style="width:60px;height:60px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                                        <span style="font-weight:600;">{{ $item['name'] }}</span>
                                    </div>
                                </td>
                                <td class="text-center">₹{{ number_format($item['price']) }}</td>
                                <td class="text-center">
                                    <form action="{{ url('/cart/update') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                               min="1" class="qty-input" onchange="this.form.submit()">
                                    </form>
                                </td>
                                <td class="text-center" style="font-weight:600;">
                                    ₹{{ number_format($item['price'] * $item['quantity']) }}
                                </td>
                                <td class="text-center">
                                    <form action="{{ url('/cart/remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-circle"
                                                style="width:32px;height:32px;padding:0;">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill px-4">
                        <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                    </a>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="order-summary-card">
                    <h5>Order Summary</h5>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>{{ $subtotal >= 499 ? 'FREE' : '₹49' }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (18% GST)</span>
                        <span>₹{{ number_format($subtotal * 0.18) }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>₹{{ number_format($subtotal + ($subtotal * 0.18) + ($subtotal >= 499 ? 0 : 49)) }}</span>
                    </div>

                    <a href="{{ url('/checkout') }}" class="btn btn-checkout">
                        <i class="bi bi-lock me-2"></i>Proceed to Checkout
                    </a>

                    <p style="font-size:.75rem;text-align:center;margin-top:.8rem;opacity:.6;">
                        <i class="bi bi-shield-check me-1"></i>Secure & Encrypted Checkout
                    </p>
                </div>

                <div style="background:#fff;border-radius:12px;padding:1rem 1.2rem;margin-top:1rem;border:1px solid var(--border);">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-tag" style="color:var(--accent);"></i>
                        <strong style="font-size:.9rem;">Promo Code</strong>
                    </div>
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Enter code" style="border-radius:8px 0 0 8px;border:1.5px solid var(--border);">
                        <button class="btn" style="background:var(--primary);color:#fff;border-radius:0 8px 8px 0;">Apply</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
