<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { margin:0; font-family:"Segoe UI",sans-serif; background:linear-gradient(135deg,#eff6ff,#dbeafe); color:#132238; display:grid; place-items:center; min-height:100vh; }
        .card { width:min(420px,92vw); background:#fff; padding:28px; border-radius:24px; box-shadow:0 24px 60px rgba(15,23,42,.12); }
        input { width:100%; padding:12px; border:1px solid #dbe4f0; border-radius:12px; margin-top:8px; margin-bottom:16px; }
        button { width:100%; background:#1d4ed8; color:#fff; border:0; border-radius:12px; padding:12px; }
        .muted { color:#64748b; }
        .errors { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; padding:12px; border-radius:12px; margin-bottom:12px; }
        .flash { background:#ecfdf5; color:#166534; border:1px solid #bbf7d0; padding:12px; border-radius:12px; margin-bottom:12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="margin-top:0;">B2B Template Login</h1>
        <p class="muted">Customer users land in the customer portal. Non-customer users land in the admin panel.</p>

        @if (session("status"))
            <div class="flash">{{ session("status") }}</div>
        @endif

        @if ($errors->any())
            <div class="errors">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="post" action="{{ route("login.attempt") }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old("email") }}" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>

        <p class="muted" style="margin-bottom:0;margin-top:16px;"><a href="{{ route("password.request") }}">Forgot your password?</a></p>
    </div>
</body>
</html>
