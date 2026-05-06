<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopNow - Premium Store')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #1a1a2e;
            --accent: #e94560;
            --gold: #f5a623;
            --light-bg: #f8f7f4;
            --card-bg: #ffffff;
            --text-muted: #888;
            --border: #e8e4df;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--light-bg);
            color: var(--primary);
        }

        /* ── Navbar ── */
        .navbar-custom {
            background: var(--primary);
            padding: 0.9rem 0;
            box-shadow: 0 2px 20px rgba(0,0,0,.25);
        }
        .navbar-brand-custom {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            color: #fff !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand-custom span { color: var(--accent); }
        .nav-link-custom {
            color: rgba(255,255,255,.75) !important;
            font-weight: 500;
            font-size: .9rem;
            letter-spacing: .4px;
            transition: color .2s;
        }
        .nav-link-custom:hover { color: #fff !important; }

        .cart-badge {
            background: var(--accent);
            color: #fff;
            font-size: .65rem;
            width: 18px; height: 18px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            position: absolute;
            top: -6px; right: -8px;
            font-weight: 700;
        }

        /* ── Hero ── */
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, #16213e 50%, #0f3460 100%);
            color: #fff;
            padding: 80px 0 70px;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            line-height: 1.15;
            margin-bottom: 1rem;
        }
        .hero-title em { color: var(--gold); font-style: normal; }
        .hero-subtitle { color: rgba(255,255,255,.65); font-size: 1.05rem; margin-bottom: 2rem; }
        .btn-hero {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: .75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .3px;
            transition: transform .2s, box-shadow .2s;
        }
        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(233,69,96,.4);
            color: #fff;
        }

        /* ── Product Grid ── */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -6px; left: 0;
            width: 50px; height: 3px;
            background: var(--accent);
            border-radius: 2px;
        }

        .product-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,.1);
        }
        .product-img-wrap {
            position: relative;
            background: #f0ede8;
            overflow: hidden;
            aspect-ratio: 1;
        }
        .product-img-wrap img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }
        .product-card:hover .product-img-wrap img { transform: scale(1.06); }

        .badge-new {
            position: absolute; top: 12px; left: 12px;
            background: var(--accent);
            color: #fff; font-size: .7rem; font-weight: 700;
            padding: 3px 10px; border-radius: 20px;
            letter-spacing: .5px; text-transform: uppercase;
        }
        .product-body { padding: 1.1rem 1.2rem 1.3rem; }
        .product-category {
            font-size: .72rem; font-weight: 600; letter-spacing: 1.5px;
            text-transform: uppercase; color: var(--text-muted);
            margin-bottom: .3rem;
        }
        .product-name {
            font-weight: 600; font-size: 1rem;
            margin-bottom: .5rem; line-height: 1.4;
        }
        .product-price {
            font-family: 'Playfair Display', serif;
            font-size: 1.25rem; font-weight: 700;
            color: var(--primary);
        }
        .product-price .old-price {
            font-size: .85rem; color: var(--text-muted);
            text-decoration: line-through;
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            margin-left: 6px;
        }
        .star-rating { color: var(--gold); font-size: .8rem; }

        .btn-cart {
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: .55rem 1rem;
            font-size: .85rem;
            font-weight: 600;
            width: 100%;
            transition: background .2s, transform .15s;
            margin-top: .75rem;
        }
        .btn-cart:hover { background: var(--accent); color: #fff; transform: scale(1.02); }

        /* ── Auth Pages ── */
        .auth-section {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--primary) 0%, #0f3460 100%);
            display: flex; align-items: center; justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem 2.8rem;
            width: 100%; max-width: 430px;
            box-shadow: 0 30px 80px rgba(0,0,0,.3);
        }
        .auth-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--primary);
            text-align: center; margin-bottom: .3rem;
        }
        .auth-logo span { color: var(--accent); }
        .auth-subtitle {
            text-align: center; color: var(--text-muted);
            font-size: .9rem; margin-bottom: 1.8rem;
        }
        .form-label-custom {
            font-size: .8rem; font-weight: 600;
            letter-spacing: .5px; text-transform: uppercase;
            color: var(--primary); margin-bottom: .35rem;
        }
        .form-control-custom {
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: .7rem 1rem;
            font-size: .95rem;
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
        }
        .form-control-custom:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(233,69,96,.12);
            outline: none;
        }
        .btn-auth {
            background: var(--accent);
            color: #fff; border: none;
            border-radius: 10px;
            padding: .75rem;
            font-weight: 600; font-size: 1rem;
            width: 100%;
            transition: background .2s, box-shadow .2s;
        }
        .btn-auth:hover {
            background: #c73652;
            box-shadow: 0 6px 20px rgba(233,69,96,.35);
            color: #fff;
        }
        .auth-divider {
            text-align: center; color: var(--text-muted);
            font-size: .85rem; margin: 1.2rem 0;
            position: relative;
        }
        .auth-divider::before, .auth-divider::after {
            content: ''; position: absolute; top: 50%;
            width: 38%; height: 1px; background: var(--border);
        }
        .auth-divider::before { left: 0; }
        .auth-divider::after { right: 0; }
        .auth-link { color: var(--accent); font-weight: 600; text-decoration: none; }
        .auth-link:hover { text-decoration: underline; }

        /* ── Cart & Checkout ── */
        .cart-table { border-radius: 12px; overflow: hidden; box-shadow: 0 2px 20px rgba(0,0,0,.06); }
        .cart-table th { background: var(--primary); color: #fff; font-size: .8rem; letter-spacing: .8px; text-transform: uppercase; border: none; padding: 1rem 1.2rem; }
        .cart-table td { vertical-align: middle; border-color: var(--border); padding: 1rem 1.2rem; }
        .cart-table tbody tr:hover { background: #fafaf8; }
        .qty-input { width: 70px; text-align: center; border: 1.5px solid var(--border); border-radius: 8px; padding: .4rem; }
        .order-summary-card {
            background: var(--primary); color: #fff;
            border-radius: 16px; padding: 1.8rem;
        }
        .order-summary-card h5 { font-family: 'Playfair Display', serif; font-size: 1.3rem; margin-bottom: 1.2rem; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: .7rem; font-size: .95rem; }
        .summary-row.total { font-weight: 700; font-size: 1.2rem; border-top: 1px solid rgba(255,255,255,.2); padding-top: .7rem; margin-top: .3rem; }
        .btn-checkout {
            background: var(--gold); color: var(--primary);
            border: none; border-radius: 10px;
            padding: .8rem; font-weight: 700; font-size: 1rem;
            width: 100%; margin-top: 1rem;
            transition: background .2s, transform .15s;
        }
        .btn-checkout:hover { background: #e09510; transform: scale(1.02); }

        /* ── Alerts ── */
        .alert-custom {
            border-radius: 12px; border: none;
            padding: .8rem 1.2rem; font-size: .9rem;
        }

        /* ── Footer ── */
        footer {
            background: var(--primary); color: rgba(255,255,255,.6);
            text-align: center; padding: 1.5rem;
            font-size: .85rem; margin-top: 4rem;
        }
        footer a { color: var(--accent); text-decoration: none; }
    </style>

    @stack('styles')
</head>
<body>

{{-- Navbar --}}
<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand-custom" href="{{ url('/') }}">Shop<span>Now</span></a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-white fs-4"></i>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-4 gap-1">
                <li class="nav-item"><a class="nav-link-custom nav-link" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link-custom nav-link" href="{{ url('/shop') }}">Shop</a></li>
            </ul>

            <ul class="navbar-nav align-items-center gap-3">
                @auth
                    <li class="nav-item">
                        <span class="nav-link-custom">Hi, {{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-custom nav-link position-relative" href="{{ url('/cart') }}">
                            <i class="bi bi-bag fs-5"></i>
                            @if(session('cart') && count(session('cart')) > 0)
                                <span class="cart-badge">{{ count(session('cart')) }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-light rounded-pill px-3">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link-custom nav-link" href="{{ url('/login') }}">Login</a></li>
                    <li class="nav-item">
                        <a class="btn btn-sm rounded-pill px-3" style="background:var(--accent);color:#fff;" href="{{ url('/register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- Flash Messages --}}
<div class="container mt-3">
    @if(session('success'))
        <div class="alert alert-success alert-custom alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-custom alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</div>

@yield('content')

<footer>
    <p>&copy; {{ date('Y') }} <a href="#">ShopNow</a> — Built with Laravel & Bootstrap 5</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
