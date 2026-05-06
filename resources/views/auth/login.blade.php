<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShopNow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#1a1a2e; --accent:#e94560; --border:#e8e4df; --text-muted:#888; }
        body { font-family:'DM Sans',sans-serif; background:linear-gradient(135deg,var(--primary) 0%,#0f3460 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1rem; }
        .auth-card { background:#fff; border-radius:20px; padding:2.5rem 2.8rem; width:100%; max-width:430px; box-shadow:0 30px 80px rgba(0,0,0,.3); }
        .auth-logo { font-family:'Playfair Display',serif; font-size:1.8rem; color:var(--primary); text-align:center; margin-bottom:.3rem; }
        .auth-logo span { color:var(--accent); }
        .auth-subtitle { text-align:center; color:var(--text-muted); font-size:.9rem; margin-bottom:1.8rem; }
        .form-label-custom { font-size:.8rem; font-weight:600; letter-spacing:.5px; text-transform:uppercase; color:var(--primary); margin-bottom:.35rem; display:block; }
        .form-control-custom { border:1.5px solid var(--border); border-radius:10px; padding:.7rem 1rem; font-size:.95rem; transition:border-color .2s,box-shadow .2s; width:100%; font-family:'DM Sans',sans-serif; }
        .form-control-custom:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.12); outline:none; }
        .btn-auth { background:var(--accent); color:#fff; border:none; border-radius:10px; padding:.75rem; font-weight:600; font-size:1rem; width:100%; transition:background .2s,box-shadow .2s; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .btn-auth:hover { background:#c73652; box-shadow:0 6px 20px rgba(233,69,96,.35); }
        .auth-link { color:var(--accent); font-weight:600; text-decoration:none; }
        .auth-link:hover { text-decoration:underline; }
        .input-group-icon { position:relative; }
        .input-group-icon i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); }
        .input-group-icon .form-control-custom { padding-left:2.4rem; }
        .invalid-feedback-custom { color:var(--accent); font-size:.8rem; margin-top:.3rem; }
        .back-link { display:block; text-align:center; color:rgba(255,255,255,.6); font-size:.85rem; margin-top:1.2rem; text-decoration:none; font-family:'DM Sans',sans-serif; }
        .back-link:hover { color:#fff; }
    </style>
</head>
<body>
    <div>
        <div class="auth-card">
            <div class="auth-logo">Shop<span>Now</span></div>
            <p class="auth-subtitle">Welcome back! Sign in to continue</p>

            @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:.8rem 1rem;margin-bottom:1.2rem;font-size:.85rem;color:#dc2626;">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label-custom">Email Address</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control-custom" placeholder="you@example.com"
                               value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Password</label>
                    <div class="input-group-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" class="form-control-custom" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <label style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;cursor:pointer;">
                        <input type="checkbox" name="remember" style="accent-color:var(--accent);"> Remember me
                    </label>
                    <a href="#" class="auth-link" style="font-size:.85rem;">Forgot password?</a>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <p style="text-align:center;margin-top:1.4rem;font-size:.9rem;color:var(--text-muted);">
                Don't have an account? <a href="{{ url('/register') }}" class="auth-link">Create one</a>
            </p>
        </div>
        <a href="{{ url('/') }}" class="back-link"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
