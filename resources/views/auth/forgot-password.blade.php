<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApproveX — Forgot Password</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { display:flex; align-items:center; justify-content:center; min-height:100vh; background:var(--bg-dark); }
        .box { background:var(--bg-card); border:1px solid var(--border); border-radius:var(--radius); padding:36px; width:100%; max-width:400px; }
        .box h2 { font-size:20px; font-weight:700; margin-bottom:6px; }
        .box p  { color:var(--text-muted); font-size:13px; margin-bottom:24px; }
        .btn-full { width:100%; padding:11px; border-radius:8px; background:var(--accent); border:none; color:var(--text-dark); font-size:14px; font-weight:600; cursor:pointer; }
    </style>
</head>
<body>
<div class="box">
    <div style="font-size:28px; margin-bottom:16px;">🔐</div>
    <h2>Forgot Password?</h2>
    <p>Enter your email and we'll send you a reset link.</p>
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="form-group">
            <label>Email address</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="you@approvex.com" required>
        </div>
        <button type="submit" class="btn-full">Send Reset Link</button>
    </form>
    <div style="text-align:center; margin-top:16px;">
        <a href="{{ route('login') }}" style="color:var(--accent); font-size:13px; text-decoration:none;">← Back to login</a>
    </div>
</div>
</body>
</html>
