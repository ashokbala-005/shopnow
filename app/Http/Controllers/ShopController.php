<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ShopController extends Controller
{
    // ── Home ──────────────────────────────────────────
    public function index()
    {
        $products = Product::where('is_active', true)->latest()->get();
        $sliders  = Slider::where('is_active', true)->orderBy('sort_order')->get();
        return view('shop.index', compact('products', 'sliders'));
    }

    // ── Cart ──────────────────────────────────────────
    public function cart()
    {
        $cart     = session('cart', []);
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        return view('cart.index', compact('cart', 'subtotal'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'name'       => 'required|string',
            'price'      => 'required|numeric',
            'image'      => 'nullable|string',
        ]);

        $cart = session('cart', []);
        $id   = $request->product_id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name'     => $request->name,
                'price'    => $request->price,
                'image'    => $request->image,
                'quantity' => 1,
            ];
        }

        session(['cart' => $cart]);
        return back()->with('success', "'{$request->name}' added to cart!");
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = session('cart', []);
        if (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['quantity'] = $request->quantity;
            session(['cart' => $cart]);
        }
        return back()->with('success', 'Cart updated.');
    }

    public function removeFromCart(Request $request)
    {
        $request->validate(['product_id' => 'required']);
        $cart = session('cart', []);
        unset($cart[$request->product_id]);
        session(['cart' => $cart]);
        return back()->with('success', 'Item removed.');
    }

    // ── Checkout ──────────────────────────────────────
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }
        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        return view('cart.checkout', compact('cart', 'subtotal'));
    }

    /**
     * Place order:
     *  - COD      → save order, redirect to success page
     *  - Razorpay → create Razorpay order via API, return JSON for JS modal
     */
    public function placeOrder(Request $request)
    {
        $request->validate([
            'first_name'     => 'required|string|max:100',
            'last_name'      => 'required|string|max:100',
            'email'          => 'required|email',
            'phone'          => 'required|string|max:15',
            'address'        => 'required|string',
            'city'           => 'required|string',
            'state'          => 'required|string',
            'pincode'        => 'required|digits:6',
            'payment_method' => 'required|in:cod,razorpay',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Your cart is empty.');
        }

        $subtotal    = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $shipping    = $subtotal >= 499 ? 0 : 49;
        $tax         = round($subtotal * 0.18, 2);
        $grand_total = $subtotal + $shipping + $tax;

        // ── COD flow ──────────────────────────────────
        if ($request->payment_method === 'cod') {
            $order = Order::create([
                'user_id'        => Auth::id(),
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'email'          => $request->email,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'city'           => $request->city,
                'state'          => $request->state,
                'pincode'        => $request->pincode,
                'subtotal'       => $subtotal,
                'shipping'       => $shipping,
                'tax'            => $tax,
                'grand_total'    => $grand_total,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'status'         => 'processing',
                'items'          => $cart,
            ]);

            session()->forget('cart');
            return redirect()->route('order.success', $order->id);
        }

        // ── Razorpay flow ─────────────────────────────
        $razorpayOrderData = $this->createRazorpayOrder($grand_total, $request->email, $request->phone);

        if (! $razorpayOrderData['success']) {
            return back()->with('error', 'Payment gateway error. Please try again or choose Cash on Delivery.');
        }

        $order = Order::create([
            'user_id'           => Auth::id(),
            'first_name'        => $request->first_name,
            'last_name'         => $request->last_name,
            'email'             => $request->email,
            'phone'             => $request->phone,
            'address'           => $request->address,
            'city'              => $request->city,
            'state'             => $request->state,
            'pincode'           => $request->pincode,
            'subtotal'          => $subtotal,
            'shipping'          => $shipping,
            'tax'               => $tax,
            'grand_total'       => $grand_total,
            'payment_method'    => 'razorpay',
            'payment_status'    => 'pending',
            'status'            => 'processing',
            'razorpay_order_id' => $razorpayOrderData['order_id'],
            'items'             => $cart,
        ]);

        return response()->json([
            'razorpay_order_id' => $razorpayOrderData['order_id'],
            'amount'            => (int) round($grand_total * 100), // paise
            'currency'          => 'INR',
            'key_id'            => config('razorpay.key_id'),
            'name'              => config('app.name'),
            'description'       => 'Order #' . $order->id,
            'prefill' => [
                'name'    => $request->first_name . ' ' . $request->last_name,
                'email'   => $request->email,
                'contact' => $request->phone,
            ],
            'order_db_id' => $order->id,
        ]);
    }

    /**
     * Verify Razorpay payment signature and mark order as paid.
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_order_id'   => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature'  => 'required|string',
            'order_db_id'         => 'required|integer',
        ]);

        $expectedSignature = hash_hmac(
            'sha256',
            $request->razorpay_order_id . '|' . $request->razorpay_payment_id,
            config('razorpay.key_secret')
        );

        if (! hash_equals($expectedSignature, $request->razorpay_signature)) {
            return response()->json(['success' => false, 'message' => 'Payment verification failed.'], 422);
        }

        $order = Order::findOrFail($request->order_db_id);
        $order->update([
            'payment_status'      => 'paid',
            'razorpay_payment_id' => $request->razorpay_payment_id,
            'razorpay_signature'  => $request->razorpay_signature,
        ]);

        session()->forget('cart');

        return response()->json([
            'success'      => true,
            'redirect_url' => route('order.success', $order->id),
        ]);
    }

    // ── Order Success ─────────────────────────────────
    public function orderSuccess(Order $order)
    {
        abort_unless($order->user_id === Auth::id(), 403);
        return view('cart.success', compact('order'));
    }

    // ── Private helper ────────────────────────────────
    private function createRazorpayOrder(float $amount, string $email, string $phone): array
    {
        $amountInPaise = (int) round($amount * 100);

        $payload = json_encode([
            'amount'          => $amountInPaise,
            'currency'        => 'INR',
            'receipt'         => 'rcpt_' . uniqid(),
            'payment_capture' => 1,
            'notes'           => ['email' => $email, 'phone' => $phone],
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_USERPWD        => config('razorpay.key_id') . ':' . config('razorpay.key_secret'),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return ['success' => false];
        }

        $data = json_decode($response, true);
        return ['success' => true, 'order_id' => $data['id']];
    }
}
