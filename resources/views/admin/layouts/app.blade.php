<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — ShopNow</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --sidebar-w: 260px;
            --bg: #0d0f14;
            --sidebar-bg: #111318;
            --card-bg: #181b22;
            --border: #252830;
            --accent: #6c63ff;
            --accent2: #ff6584;
            --green: #22d3a5;
            --gold: #fbbf24;
            --text: #e2e8f0;
            --muted: #64748b;
            --hover: #1e2128;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0; bottom: 0;
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            z-index: 100;
            overflow-y: auto;
        }
        .sidebar-logo {
            padding: 1.6rem 1.5rem 1.2rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-logo h1 {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem; font-weight: 800;
            color: #fff; letter-spacing: -0.5px;
        }
        .sidebar-logo h1 span { color: var(--accent); }
        .sidebar-logo small { color: var(--muted); font-size: .72rem; letter-spacing: 1.5px; text-transform: uppercase; }

        .sidebar-nav { padding: 1.2rem .8rem; flex: 1; }
        .nav-section-label {
            font-size: .65rem; font-weight: 700; letter-spacing: 2px;
            text-transform: uppercase; color: var(--muted);
            padding: .5rem .7rem; margin-top: .8rem;
        }
        .nav-item-custom {
            display: flex; align-items: center; gap: .75rem;
            padding: .65rem .9rem; border-radius: 10px;
            color: var(--muted); font-size: .9rem; font-weight: 500;
            text-decoration: none; transition: all .2s;
            margin-bottom: 2px;
        }
        .nav-item-custom:hover { background: var(--hover); color: var(--text); }
        .nav-item-custom.active {
            background: rgba(108,99,255,.15);
            color: var(--accent);
            border: 1px solid rgba(108,99,255,.25);
        }
        .nav-item-custom i { font-size: 1.05rem; width: 20px; text-align: center; }

        .sidebar-footer {
            padding: 1rem .8rem;
            border-top: 1px solid var(--border);
        }

        /* ── Main Content ── */
        .main-wrap { margin-left: var(--sidebar-w); min-height: 100vh; }

        .topbar {
            background: var(--sidebar-bg);
            border-bottom: 1px solid var(--border);
            padding: .9rem 2rem;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title {
            font-family: 'Syne', sans-serif;
            font-size: 1.15rem; font-weight: 700; color: #fff;
        }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .admin-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .85rem; color: #fff;
        }

        .content-area { padding: 2rem; }

        /* ── Cards ── */
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px; padding: 1.4rem;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content: ''; position: absolute;
            top: 0; right: 0; width: 80px; height: 80px;
            border-radius: 0 14px 0 80px;
            opacity: .08;
        }
        .stat-card.purple::before { background: var(--accent); }
        .stat-card.pink::before { background: var(--accent2); }
        .stat-card.green::before { background: var(--green); }
        .stat-card.gold::before { background: var(--gold); }

        .stat-icon {
            width: 44px; height: 44px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 1rem;
        }
        .stat-icon.purple { background: rgba(108,99,255,.15); color: var(--accent); }
        .stat-icon.pink { background: rgba(255,101,132,.15); color: var(--accent2); }
        .stat-icon.green { background: rgba(34,211,165,.15); color: var(--green); }
        .stat-icon.gold { background: rgba(251,191,36,.15); color: var(--gold); }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 1.8rem; font-weight: 800; color: #fff;
            line-height: 1;
        }
        .stat-label { color: var(--muted); font-size: .82rem; margin-top: .3rem; }

        /* ── Data Table ── */
        .data-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .data-card-header {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .data-card-header h5 {
            font-family: 'Syne', sans-serif;
            font-size: 1rem; font-weight: 700; color: #fff; margin: 0;
        }
        .table-dark-custom { color: var(--text); margin: 0; }
        .table-dark-custom thead th {
            background: #13151c;
            border-color: var(--border);
            color: var(--muted); font-size: .75rem;
            letter-spacing: 1px; text-transform: uppercase;
            font-weight: 600; padding: .9rem 1.2rem;
        }
        .table-dark-custom tbody td {
            border-color: var(--border);
            padding: .85rem 1.2rem;
            vertical-align: middle;
            font-size: .9rem;
        }
        .table-dark-custom tbody tr:hover { background: var(--hover); }

        /* ── Badges ── */
        .badge-active { background: rgba(34,211,165,.15); color: var(--green); border: 1px solid rgba(34,211,165,.3); border-radius: 20px; padding: 3px 10px; font-size: .72rem; font-weight: 600; }
        .badge-inactive { background: rgba(100,116,139,.15); color: var(--muted); border: 1px solid rgba(100,116,139,.3); border-radius: 20px; padding: 3px 10px; font-size: .72rem; font-weight: 600; }

        /* ── Buttons ── */
        .btn-accent { background: var(--accent); color: #fff; border: none; border-radius: 10px; padding: .55rem 1.2rem; font-size: .85rem; font-weight: 600; transition: all .2s; }
        .btn-accent:hover { background: #5a52e0; color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(108,99,255,.35); }
        .btn-danger-soft { background: rgba(255,101,132,.12); color: var(--accent2); border: 1px solid rgba(255,101,132,.25); border-radius: 8px; padding: .4rem .8rem; font-size: .8rem; transition: all .2s; }
        .btn-danger-soft:hover { background: rgba(255,101,132,.25); color: var(--accent2); }
        .btn-edit-soft { background: rgba(108,99,255,.12); color: var(--accent); border: 1px solid rgba(108,99,255,.25); border-radius: 8px; padding: .4rem .8rem; font-size: .8rem; transition: all .2s; }
        .btn-edit-soft:hover { background: rgba(108,99,255,.25); color: var(--accent); }

        /* ── Forms ── */
        .form-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 14px; padding: 1.8rem;
        }
        .form-label-dark { color: var(--muted); font-size: .78rem; font-weight: 600; letter-spacing: .6px; text-transform: uppercase; margin-bottom: .4rem; }
        .form-control-dark {
            background: #13151c; border: 1.5px solid var(--border);
            color: var(--text); border-radius: 10px; padding: .7rem 1rem;
            font-size: .9rem; font-family: 'DM Sans', sans-serif;
            transition: border-color .2s;
            width: 100%;
        }
        .form-control-dark:focus { border-color: var(--accent); background: #13151c; color: var(--text); outline: none; box-shadow: 0 0 0 3px rgba(108,99,255,.15); }
        .form-select-dark {
            background: #13151c url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") no-repeat right .75rem center/16px 12px;
            border: 1.5px solid var(--border); color: var(--text);
            border-radius: 10px; padding: .7rem 2.5rem .7rem 1rem;
            font-size: .9rem; width: 100%; appearance: none;
        }
        .form-select-dark:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px rgba(108,99,255,.15); }

        /* ── Alerts ── */
        .alert-dark-success { background: rgba(34,211,165,.1); border: 1px solid rgba(34,211,165,.25); color: var(--green); border-radius: 10px; padding: .8rem 1.2rem; font-size: .88rem; }
        .alert-dark-error { background: rgba(255,101,132,.1); border: 1px solid rgba(255,101,132,.25); color: var(--accent2); border-radius: 10px; padding: .8rem 1.2rem; font-size: .88rem; }

        /* ── Thumb ── */
        .thumb-sm { width: 52px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }
        .thumb-slider { width: 90px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }

        /* ── Toggle ── */
        .form-switch .form-check-input { background-color: var(--border); border-color: var(--border); cursor: pointer; }
        .form-switch .form-check-input:checked { background-color: var(--accent); border-color: var(--accent); }
    </style>

    @stack('styles')
</head>
<body>

{{-- Sidebar --}}
<aside class="sidebar">
    <div class="sidebar-logo">
        <h1>Shop<span>Now</span></h1>
        <small>Admin Panel</small>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-item-custom {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>

        <div class="nav-section-label">Content</div>
        <a href="{{ route('admin.sliders.index') }}" class="nav-item-custom {{ request()->routeIs('admin.sliders.*') ? 'active' : '' }}">
            <i class="bi bi-images"></i> Sliders
        </a>

        <div class="nav-section-label">Store</div>
        <a href="{{ route('admin.products.index') }}" class="nav-item-custom {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>
        <a href="#" class="nav-item-custom">
            <i class="bi bi-bag-check"></i> Orders
        </a>
        <a href="#" class="nav-item-custom">
            <i class="bi bi-people"></i> Customers
        </a>

        <div class="nav-section-label">System</div>
        <a href="#" class="nav-item-custom">
            <i class="bi bi-gear"></i> Settings
        </a>
    </nav>

    <div class="sidebar-footer">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-item-custom w-100 border-0 bg-transparent text-start">
                <i class="bi bi-box-arrow-left"></i> Logout
            </button>
        </form>
    </div>
</aside>

{{-- Main --}}
<div class="main-wrap">
    <div class="topbar">
        <div class="topbar-title">@yield('page-title', 'Dashboard')</div>
        <div class="topbar-right">
            <a href="{{ url('/') }}" target="_blank" class="btn btn-sm" style="background:rgba(108,99,255,.15);color:var(--accent);border-radius:8px;font-size:.8rem;">
                <i class="bi bi-box-arrow-up-right me-1"></i>View Site
            </a>
            <div class="admin-avatar">A</div>
        </div>
    </div>

    <div class="content-area">

        @if(session('success'))
            <div class="alert-dark-success mb-4">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-dark-error mb-4">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif
        @if($errors->any())
            <div class="alert-dark-error mb-4">
                <i class="bi bi-exclamation-triangle me-2"></i>
                @foreach($errors->all() as $e) {{ $e }}<br> @endforeach
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
