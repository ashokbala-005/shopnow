@extends('layouts.app')
@section('title', 'Order Placed!')
@section('content')
<div class="container py-5 text-center">
    <div style="max-width:520px;margin:0 auto;background:#fff;border-radius:20px;padding:3rem;box-shadow:0 10px 40px rgba(0,0,0,.08);">
        <div style="width:80px;height:80px;background:#e8f5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
            <i class="bi bi-check-lg" style="font-size:2.5rem;color:#2e7d32;"></i>
        </div>
        <h3 style="font-family:'Playfair Display',serif;margin-bottom:.5rem;">Order Confirmed!</h3>
        <p style="color:var(--text-muted);margin-bottom:1.5rem;">Thank you for shopping with us. Your order has been placed successfully.</p>

        <div style="background:var(--light-bg);border-radius:12px;padding:1rem 1.5rem;margin-bottom:1rem;text-align:left;">
            <div class="d-flex justify-content-between mb-1">
                <span style="color:var(--text-muted);font-size:.85rem;">Order ID</span>
                <strong>#{{ $order->id }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span style="color:var(--text-muted);font-size:.85rem;">Date</span>
                <strong>{{ $order->created_at->format('d M Y') }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span style="color:var(--text-muted);font-size:.85rem;">Amount</span>
                <strong>₹{{ number_format($order->grand_total) }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span style="color:var(--text-muted);font-size:.85rem;">Payment</span>
                <strong>
                    @if($order->payment_method === 'razorpay')
                        <span class="badge bg-success">Paid Online</span>
                        @if($order->razorpay_payment_id)
                            <small class="text-muted d-block" style="font-weight:400;font-size:.75rem;">
                                {{ $order->razorpay_payment_id }}
                            </small>
                        @endif
                    @else
                        <span class="badge bg-secondary">Cash on Delivery</span>
                    @endif
                </strong>
            </div>
        </div>

        <div style="background:var(--light-bg);border-radius:12px;padding:1rem 1.5rem;margin-bottom:1.5rem;text-align:left;">
            <div style="font-size:.8rem;color:var(--text-muted);margin-bottom:.5rem;">Shipping to</div>
            <strong>{{ $order->first_name }} {{ $order->last_name }}</strong><br>
            <span style="font-size:.85rem;">{{ $order->address }}, {{ $order->city }}, {{ $order->state }} - {{ $order->pincode }}</span>
        </div>

        <a href="{{ url('/') }}" class="btn btn-hero">Continue Shopping</a>
    </div>
</div>
@endsection
