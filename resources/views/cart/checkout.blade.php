@extends('layouts.app')

@section('title', 'Checkout - ShopNow')

@section('content')
<div class="container py-5">
    <h2 class="section-title mb-4">Checkout</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form id="checkout-form" action="{{ route('checkout.place') }}" method="POST">
        @csrf
        <div class="row g-4">

            {{-- Shipping Details --}}
            <div class="col-lg-7">
                <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--border);box-shadow:0 2px 20px rgba(0,0,0,.05);">
                    <h5 style="font-family:'Playfair Display',serif;margin-bottom:1.5rem;">
                        <i class="bi bi-geo-alt me-2" style="color:var(--accent);"></i>Shipping Details
                    </h5>

                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label-custom">First Name</label>
                            <input type="text" name="first_name" class="form-control-custom form-control"
                                   value="{{ old('first_name', Auth::user()->name) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label-custom">Last Name</label>
                            <input type="text" name="last_name" class="form-control-custom form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Email</label>
                            <input type="email" name="email" class="form-control-custom form-control"
                                   value="{{ old('email', Auth::user()->email) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Phone</label>
                            <input type="tel" name="phone" class="form-control-custom form-control"
                                   placeholder="+91 98765 43210" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label-custom">Address</label>
                            <input type="text" name="address" class="form-control-custom form-control"
                                   placeholder="Street, Area, Landmark" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">City</label>
                            <input type="text" name="city" class="form-control-custom form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">State</label>
                            <select name="state" class="form-control-custom form-control" required>
                                <option value="">Select</option>
                                <option>Tamil Nadu</option>
                                <option>Maharashtra</option>
                                <option>Karnataka</option>
                                <option>Delhi</option>
                                <option>Gujarat</option>
                                <option>Rajasthan</option>
                                <option>West Bengal</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label-custom">PIN Code</label>
                            <input type="text" name="pincode" class="form-control-custom form-control"
                                   placeholder="600001" maxlength="6" required>
                        </div>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--border);box-shadow:0 2px 20px rgba(0,0,0,.05);margin-top:1.5rem;">
                    <h5 style="font-family:'Playfair Display',serif;margin-bottom:1.5rem;">
                        <i class="bi bi-credit-card me-2" style="color:var(--accent);"></i>Payment Method
                    </h5>

                    <div class="d-flex flex-column gap-3">

                        {{-- Cash on Delivery --}}
                        <label class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="payment_method" value="cod" checked
                                   style="accent-color:var(--accent);">
                            <i class="bi bi-wallet2" style="font-size:1.2rem;color:var(--primary);"></i>
                            <span style="font-weight:500;">Cash on Delivery</span>
                        </label>

                        {{-- Razorpay --}}
                        <label class="payment-option" onclick="selectPayment(this)">
                            <input type="radio" name="payment_method" value="razorpay"
                                   style="accent-color:var(--accent);">
                            <img src="https://razorpay.com/favicon.png"
                                 alt="Razorpay" style="width:22px;height:22px;border-radius:4px;">
                            <span style="font-weight:500;">Pay Online</span>
                            <small style="color:#6c757d;margin-left:auto;">
                                <i class="bi bi-shield-check text-success me-1"></i>
                                Cards · UPI · Net Banking · Wallets
                            </small>
                        </label>

                    </div>
                </div>
            </div>

            {{-- Order Review --}}
            <div class="col-lg-5">
                <div class="order-summary-card">
                    <h5>Your Order</h5>

                    @foreach($cart as $id => $item)
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3" style="border-bottom:1px solid rgba(255,255,255,.15);">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                             style="width:48px;height:48px;object-fit:cover;border-radius:8px;flex-shrink:0;">
                        <div class="flex-grow-1">
                            <div style="font-size:.85rem;font-weight:600;">{{ $item['name'] }}</div>
                            <div style="font-size:.75rem;opacity:.6;">Qty: {{ $item['quantity'] }}</div>
                        </div>
                        <div style="font-weight:600;font-size:.9rem;">₹{{ number_format($item['price'] * $item['quantity']) }}</div>
                    </div>
                    @endforeach

                    @php
                        $shipping    = $subtotal >= 499 ? 0 : 49;
                        $tax         = round($subtotal * 0.18);
                        $grand_total = $subtotal + $shipping + $tax;
                    @endphp

                    <div class="summary-row mt-2">
                        <span>Subtotal</span><span>₹{{ number_format($subtotal) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span><span>{{ $subtotal >= 499 ? 'FREE' : '₹49' }}</span>
                    </div>
                    <div class="summary-row">
                        <span>GST (18%)</span><span>₹{{ number_format($tax) }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Grand Total</span><span>₹{{ number_format($grand_total) }}</span>
                    </div>

                    <button type="submit" id="place-order-btn" class="btn btn-checkout">
                        <i class="bi bi-bag-check me-2"></i>Place Order
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

{{-- Razorpay Checkout JS --}}
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    function selectPayment(label) {
        document.querySelectorAll('.payment-option').forEach(el => {
            el.style.borderColor = 'var(--border)';
        });
        label.style.borderColor = 'var(--accent)';
    }

    // Pre-highlight default selected option
    document.addEventListener('DOMContentLoaded', function () {
        const checked = document.querySelector('input[name="payment_method"]:checked');
        if (checked) checked.closest('.payment-option').style.borderColor = 'var(--accent)';
    });

    document.getElementById('checkout-form').addEventListener('submit', async function (e) {
        const method = document.querySelector('input[name="payment_method"]:checked').value;

        if (method !== 'razorpay') return; // let normal form submit for COD

        e.preventDefault();

        const btn = document.getElementById('place-order-btn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing…';

        const formData = new FormData(this);

        try {
            const res = await fetch(this.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: formData,
            });

            const data = await res.json();

            if (!res.ok) {
                alert(data.message || 'Something went wrong. Please try again.');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-bag-check me-2"></i>Place Order';
                return;
            }

            // Open Razorpay modal
            const rzp = new Razorpay({
                key:         data.key_id,
                amount:      data.amount,
                currency:    data.currency,
                order_id:    data.razorpay_order_id,
                name:        data.name,
                description: data.description,
                prefill:     data.prefill,
                theme:       { color: '#7c3aed' },
                handler: async function (response) {
                    // Verify payment on server
                    const vRes = await fetch('{{ route("checkout.verify") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept':       'application/json',
                        },
                        body: JSON.stringify({
                            razorpay_order_id:   response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature:  response.razorpay_signature,
                            order_db_id:         data.order_db_id,
                        }),
                    });

                    const vData = await vRes.json();
                    if (vData.success) {
                        window.location.href = vData.redirect_url;
                    } else {
                        alert('Payment verification failed. Please contact support.');
                    }
                },
                modal: {
                    ondismiss: function () {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="bi bi-bag-check me-2"></i>Place Order';
                    }
                }
            });

            rzp.open();

        } catch (err) {
            alert('Network error. Please try again.');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-bag-check me-2"></i>Place Order';
        }
    });
</script>

<style>
    .payment-option {
        border: 1.5px solid var(--border);
        border-radius: 12px;
        padding: 1rem 1.2rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: .8rem;
        transition: border-color .2s;
    }
</style>
@endsection
