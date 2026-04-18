<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        body { margin:0; font-family:"Segoe UI",sans-serif; background:#f8fafc; display:grid; place-items:center; min-height:100vh; }
        .card { width:min(420px,92vw); background:#fff; padding:28px; border-radius:24px; box-shadow:0 24px 60px rgba(15,23,42,.08); }
        input { width:100%; padding:12px; border:1px solid #dbe4f0; border-radius:12px; margin-top:8px; margin-bottom:16px; }
        button { width:100%; background:#1d4ed8; color:#fff; border:0; border-radius:12px; padding:12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="margin-top:0;">Forgot Password</h1>
        <p>Enter your email address and a reset link will be generated using Laravel password broker flow.</p>
        <form method="post" action="{{ route("password.email") }}">
            @csrf
            <input type="email" name="email" placeholder="Email address" required>
            <button type="submit">Send Reset Link</button>
        </form>
    </div>
</body>
</html>
