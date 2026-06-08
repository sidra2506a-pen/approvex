<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ApproveX — Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:#0f1117;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.container{display:flex;width:100%;max-width:960px;min-height:520px;border-radius:18px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,.5)}
.left{flex:1;background:linear-gradient(135deg,#0d1117 0%,#131824 100%);padding:52px 48px;display:flex;flex-direction:column;justify-content:center;position:relative;overflow:hidden}
.left::before{content:'';position:absolute;top:-80px;right:-80px;width:300px;height:300px;background:radial-gradient(circle,rgba(245,158,11,.08) 0%,transparent 70%)}
.logo{display:flex;align-items:center;gap:12px;margin-bottom:40px}
.logo-icon{width:44px;height:44px;background:#f59e0b;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:22px}
.logo-name{font-size:22px;font-weight:700;color:#fff}.logo-name span{color:#f59e0b}
.divider{width:40px;height:3px;background:#f59e0b;margin-bottom:24px;border-radius:2px}
.left h1{font-size:32px;font-weight:700;color:#fff;line-height:1.2;margin-bottom:16px}
.left p{font-size:14px;color:#6b7280;line-height:1.6;margin-bottom:36px}
.stats{display:flex;gap:32px;margin-bottom:36px}
.stat-num{font-size:20px;font-weight:700;color:#f59e0b}
.stat-lbl{font-size:11px;color:#6b7280;margin-top:2px}
.badges{display:flex;flex-wrap:wrap;gap:8px}
.badge{padding:6px 14px;border:1px solid #2d3748;border-radius:20px;font-size:12px;color:#9ca3af}
.right{width:420px;background:#161b27;padding:52px 44px;display:flex;flex-direction:column;justify-content:center}
.right h2{font-size:22px;font-weight:700;color:#fff;margin-bottom:6px}
.right .sub{font-size:13px;color:#6b7280;margin-bottom:32px}
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:13px;font-weight:500;color:#9ca3af;margin-bottom:8px}
.form-control{width:100%;background:#0f1117;border:1px solid #2d3748;border-radius:10px;padding:12px 16px;color:#e2e8f0;font-size:14px;outline:none;transition:.15s;font-family:inherit}
.form-control:focus{border-color:#f59e0b;box-shadow:0 0 0 3px rgba(245,158,11,.1)}
.form-control::placeholder{color:#374151}
.forgot{text-align:right;margin-top:6px}
.forgot a{font-size:12px;color:#f59e0b;text-decoration:none}
.role-row{display:flex;gap:8px;margin-top:2px}
.role-btn{flex:1;padding:10px 6px;background:#0f1117;border:1px solid #2d3748;border-radius:8px;color:#9ca3af;font-size:13px;font-weight:500;cursor:pointer;text-align:center;transition:.15s;display:flex;align-items:center;justify-content:center;gap:6px}
.role-btn:hover{border-color:#f59e0b;color:#f59e0b}
.role-btn.selected{background:rgba(245,158,11,.1);border-color:#f59e0b;color:#f59e0b}
.submit-btn{width:100%;padding:14px;background:#f59e0b;color:#000;border:none;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;margin-top:24px;transition:.15s;display:flex;align-items:center;justify-content:center;gap:8px}
.submit-btn:hover{background:#d97706}
.error-msg{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#ef4444;padding:10px 14px;border-radius:8px;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px}
</style>
</head>
<body>
<div class="container">
  <div class="left">
    <div class="logo">
      <div class="logo-icon">⚡</div>
      <div class="logo-name">Approve<span>X</span></div>
    </div>
    <div class="divider"></div>
    <h1>Product Testing<br>Management System</h1>
    <p>Track, test, and certify electrical appliances —<br>from lab results to CPRI clearance.</p>
    <div class="stats">
      <div><div class="stat-num">3</div><div class="stat-lbl">User roles</div></div>
      <div><div class="stat-num">12-digit</div><div class="stat-lbl">Test IDs</div></div>
      <div><div class="stat-num">CPRI</div><div class="stat-lbl">Certified</div></div>
    </div>
    <div class="badges">
      <span class="badge">CPRI Workflow</span>
      <span class="badge">Test Records</span>
      <span class="badge">Pass / Fail Tracking</span>
    </div>
  </div>
  <div class="right">
    <h2>Sign in to ApproveX</h2>
    <p class="sub">Enter your credentials to access the system</p>
    @if($errors->any())
      <div class="error-msg"><i class="ti ti-alert-circle"></i> {{ $errors->first() }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
      @csrf
      <input type="hidden" name="role" id="role-input" value="admin">
      <div class="form-group">
        <label class="form-label">Email</label>
        <input class="form-control" type="email" name="email" placeholder="you@approvex.com" value="{{ old('email') }}" required>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input class="form-control" type="password" name="password" placeholder="••••••••" required>
        <div class="forgot"><a href="#">Forgot password?</a></div>
      </div>
      <div class="form-group">
        <label class="form-label">Select role</label>
        <div class="role-row">
          <div class="role-btn selected" onclick="selectRole('admin',this)"><i class="ti ti-shield" style="font-size:14px"></i> Admin</div>
          <div class="role-btn" onclick="selectRole('engineer',this)"><i class="ti ti-flask" style="font-size:14px"></i> Engineer</div>
          <div class="role-btn" onclick="selectRole('manager',this)"><i class="ti ti-chart-bar" style="font-size:14px"></i> Manager</div>
        </div>
      </div>
      <button type="submit" class="submit-btn">Sign in <i class="ti ti-arrow-right"></i></button>
    </form>
  </div>
</div>
<script>
function selectRole(role, el) {
  document.querySelectorAll('.role-btn').forEach(b => b.classList.remove('selected'));
  el.classList.add('selected');
  document.getElementById('role-input').value = role;
}
</script>
</body>
</html>
