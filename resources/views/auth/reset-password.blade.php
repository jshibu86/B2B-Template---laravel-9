<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <style>
        body { margin:0; font-family:"Segoe UI",sans-serif; background:#f8fafc; display:grid; place-items:center; min-height:100vh; }
        .card { width:min(460px,92vw); background:#fff; padding:28px; border-radius:24px; box-shadow:0 24px 60px rgba(15,23,42,.08); }
        input { width:100%; padding:12px; border:1px solid #dbe4f0; border-radius:12px; margin-top:8px; margin-bottom:16px; }
        button { width:100%; background:#1d4ed8; color:#fff; border:0; border-radius:12px; padding:12px; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="margin-top:0;">Reset Password</h1>
        <form method="post" action="{{ route("password.update") }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="email" name="email" value="{{ $email }}" placeholder="Email address" required>
            <input type="password" name="password" placeholder="New password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm password" required>
            <button type="submit">Update Password</button>
        </form>
    </div>
</body>
</html>
