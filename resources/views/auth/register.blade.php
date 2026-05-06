<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - ShopNow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#1a1a2e; --accent:#e94560; --border:#e8e4df; --text-muted:#888; }
        body { font-family:'DM Sans',sans-serif; background:linear-gradient(135deg,var(--primary) 0%,#0f3460 100%); min-height:100vh; display:flex; align-items:center; justify-content:center; padding:1.5rem; }
        .auth-card { background:#fff; border-radius:20px; padding:2.5rem 2.8rem; width:100%; max-width:460px; box-shadow:0 30px 80px rgba(0,0,0,.3); }
        .auth-logo { font-family:'Playfair Display',serif; font-size:1.8rem; color:var(--primary); text-align:center; margin-bottom:.3rem; }
        .auth-logo span { color:var(--accent); }
        .auth-subtitle { text-align:center; color:var(--text-muted); font-size:.9rem; margin-bottom:1.8rem; }
        .form-label-custom { font-size:.8rem; font-weight:600; letter-spacing:.5px; text-transform:uppercase; color:var(--primary); margin-bottom:.35rem; display:block; }
        .form-control-custom { border:1.5px solid var(--border); border-radius:10px; padding:.7rem 1rem; font-size:.95rem; transition:border-color .2s,box-shadow .2s; width:100%; font-family:'DM Sans',sans-serif; }
        .form-control-custom:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(233,69,96,.12); outline:none; }
        .form-control-custom.is-invalid { border-color:#dc2626; }
        .btn-auth { background:var(--accent); color:#fff; border:none; border-radius:10px; padding:.75rem; font-weight:600; font-size:1rem; width:100%; transition:background .2s,box-shadow .2s; cursor:pointer; font-family:'DM Sans',sans-serif; }
        .btn-auth:hover { background:#c73652; box-shadow:0 6px 20px rgba(233,69,96,.35); }
        .auth-link { color:var(--accent); font-weight:600; text-decoration:none; }
        .auth-link:hover { text-decoration:underline; }
        .input-group-icon { position:relative; }
        .input-group-icon i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); }
        .input-group-icon .form-control-custom { padding-left:2.4rem; }
        .error-text { color:#dc2626; font-size:.78rem; margin-top:.3rem; display:block; }
        .back-link { display:block; text-align:center; color:rgba(255,255,255,.6); font-size:.85rem; margin-top:1.2rem; text-decoration:none; font-family:'DM Sans',sans-serif; }
        .back-link:hover { color:#fff; }
        .strength-bar { height:4px; border-radius:2px; background:#e5e5e5; margin-top:.4rem; overflow:hidden; }
        .strength-fill { height:100%; width:0; transition:width .3s,background .3s; border-radius:2px; }
    </style>
</head>
<body>
    <div>
        <div class="auth-card">
            <div class="auth-logo">Shop<span>Now</span></div>
            <p class="auth-subtitle">Create your account — it's free!</p>

            @if($errors->any())
                <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:.8rem 1rem;margin-bottom:1.2rem;font-size:.85rem;color:#dc2626;">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <ul style="margin:0;padding:0 0 0 1.2rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ url('/register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label-custom">Full Name</label>
                    <div class="input-group-icon">
                        <i class="bi bi-person"></i>
                        <input type="text" name="name" class="form-control-custom {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               placeholder="John Doe" value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Email Address</label>
                    <div class="input-group-icon">
                        <i class="bi bi-envelope"></i>
                        <input type="email" name="email" class="form-control-custom {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               placeholder="you@example.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label-custom">Password</label>
                    <div class="input-group-icon">
                        <i class="bi bi-lock"></i>
                        <input type="password" name="password" id="password"
                               class="form-control-custom {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Min 8 characters" required oninput="checkStrength(this.value)">
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    @error('password')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label-custom">Confirm Password</label>
                    <div class="input-group-icon">
                        <i class="bi bi-lock-fill"></i>
                        <input type="password" name="password_confirmation" class="form-control-custom"
                               placeholder="Repeat password" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label style="display:flex;align-items:flex-start;gap:.5rem;font-size:.85rem;cursor:pointer;line-height:1.4;">
                        <input type="checkbox" name="terms" style="accent-color:var(--accent);margin-top:2px;" required>
                        I agree to the <a href="#" class="auth-link ms-1">Terms of Service</a>&nbsp;&amp;&nbsp;<a href="#" class="auth-link">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn-auth">
                    <i class="bi bi-person-plus me-2"></i>Create Account
                </button>
            </form>

            <p style="text-align:center;margin-top:1.4rem;font-size:.9rem;color:var(--text-muted);">
                Already have an account? <a href="{{ url('/login') }}" class="auth-link">Sign in</a>
            </p>
        </div>
        <a href="{{ url('/') }}" class="back-link"><i class="bi bi-arrow-left me-1"></i>Back to Store</a>
    </div>

    <script>
        function checkStrength(val) {
            const fill = document.getElementById('strengthFill');
            let strength = 0;
            if (val.length >= 8) strength++;
            if (/[A-Z]/.test(val)) strength++;
            if (/[0-9]/.test(val)) strength++;
            if (/[^A-Za-z0-9]/.test(val)) strength++;
            const pct = (strength / 4) * 100;
            const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
            fill.style.width = pct + '%';
            fill.style.background = colors[strength - 1] || '#e5e5e5';
        }
    </script>
</body>
</html>
