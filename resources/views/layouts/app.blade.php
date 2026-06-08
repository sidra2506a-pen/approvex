<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ApproveX — @yield('title', 'Dashboard')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',sans-serif;background:#0f1117;color:#e2e8f0;display:flex;min-height:100vh}
.sidebar{width:240px;min-height:100vh;background:#161b27;display:flex;flex-direction:column;position:fixed;left:0;top:0;z-index:100}
.sidebar-logo{padding:20px 20px 16px;display:flex;align-items:center;gap:10px;border-bottom:1px solid #1e2535}
.logo-icon{width:36px;height:36px;background:#f59e0b;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px}
.logo-text{font-size:18px;font-weight:700;color:#fff}.logo-text span{color:#f59e0b}
.sidebar-subtitle{font-size:11px;color:#6b7280;margin-top:1px}
.sidebar-nav{flex:1;padding:16px 0;overflow-y:auto}
.nav-section{padding:6px 16px 4px;font-size:10px;font-weight:600;color:#4b5563;text-transform:uppercase;letter-spacing:.08em;margin-top:8px}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 16px;color:#9ca3af;text-decoration:none;font-size:13px;font-weight:500;transition:.15s;cursor:pointer;border:none;background:none;width:100%}
.nav-item:hover{color:#f3f4f6;background:#1e2535}
.nav-item.active{color:#f59e0b;background:rgba(245,158,11,.1);border-right:3px solid #f59e0b}
.nav-item i{font-size:16px;width:18px;text-align:center}
.sidebar-footer{padding:16px;border-top:1px solid #1e2535}
.user-card{display:flex;align-items:center;gap:10px}
.user-avatar{width:34px;height:34px;border-radius:50%;background:#f59e0b;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#000;flex-shrink:0}
.user-name{font-size:13px;font-weight:600;color:#e2e8f0}
.user-role{font-size:11px;color:#6b7280}
.logout-btn{margin-left:auto;background:none;border:none;color:#6b7280;cursor:pointer;padding:4px;border-radius:4px;transition:.15s}
.logout-btn:hover{color:#ef4444}
.main{margin-left:240px;flex:1;min-height:100vh;display:flex;flex-direction:column}
.topbar{background:#161b27;border-bottom:1px solid #1e2535;padding:14px 28px;display:flex;align-items:center;justify-content:space-between}
.page-title{font-size:18px;font-weight:700;color:#fff}
.page-subtitle{font-size:12px;color:#6b7280;margin-top:2px}
.topbar-right{display:flex;align-items:center;gap:12px}
.content{padding:28px;flex:1}
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{background:#161b27;border:1px solid #1e2535;border-radius:12px;padding:20px;position:relative;overflow:hidden}
.stat-card::after{content:'';position:absolute;bottom:0;left:0;right:0;height:3px;background:#f59e0b}
.stat-card.green::after{background:#10b981}
.stat-card.red::after{background:#ef4444}
.stat-card.blue::after{background:#3b82f6}
.stat-label{font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:.06em}
.stat-value{font-size:28px;font-weight:700;color:#fff;margin:6px 0 2px}
.stat-sub{font-size:12px;color:#6b7280}
.table-card{background:#161b27;border:1px solid #1e2535;border-radius:12px;overflow:hidden}
.table-header{padding:18px 20px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #1e2535}
.table-title{font-size:15px;font-weight:600;color:#fff}
table{width:100%;border-collapse:collapse}
thead th{padding:11px 20px;text-align:left;font-size:11px;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:.06em;background:#0f1117;border-bottom:1px solid #1e2535}
tbody td{padding:13px 20px;font-size:13px;color:#d1d5db;border-bottom:1px solid #1a2033}
tbody tr:last-child td{border-bottom:none}
tbody tr:hover{background:rgba(255,255,255,.02)}
.badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
.badge-green{background:rgba(16,185,129,.12);color:#10b981}
.badge-red{background:rgba(239,68,68,.12);color:#ef4444}
.badge-yellow{background:rgba(245,158,11,.12);color:#f59e0b}
.badge-blue{background:rgba(59,130,246,.12);color:#60a5fa}
.badge-gray{background:rgba(107,114,128,.12);color:#9ca3af}
.badge-purple{background:rgba(139,92,246,.12);color:#a78bfa}
.badge-orange{background:rgba(249,115,22,.12);color:#fb923c}
.btn{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;border:none;transition:.15s;text-decoration:none}
.btn-primary{background:#f59e0b;color:#000}.btn-primary:hover{background:#d97706}
.btn-secondary{background:#1e2535;color:#d1d5db;border:1px solid #2d3748}.btn-secondary:hover{background:#2d3748}
.btn-danger{background:rgba(239,68,68,.1);color:#ef4444;border:1px solid rgba(239,68,68,.2)}.btn-danger:hover{background:#ef4444;color:#fff}
.btn-success{background:rgba(16,185,129,.1);color:#10b981;border:1px solid rgba(16,185,129,.2)}.btn-success:hover{background:#10b981;color:#fff}
.btn-sm{padding:6px 12px;font-size:12px}
.form-card{background:#161b27;border:1px solid #1e2535;border-radius:12px;padding:24px}
.form-group{margin-bottom:18px}
.form-label{display:block;font-size:13px;font-weight:500;color:#9ca3af;margin-bottom:6px}
.form-control{width:100%;background:#0f1117;border:1px solid #2d3748;border-radius:8px;padding:10px 14px;color:#e2e8f0;font-size:13px;outline:none;transition:.15s;font-family:inherit}
.form-control:focus{border-color:#f59e0b;box-shadow:0 0 0 3px rgba(245,158,11,.1)}
.form-control option{background:#0f1117}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.alert{padding:12px 16px;border-radius:8px;font-size:13px;margin-bottom:20px;display:flex;align-items:center;gap:8px}
.alert-success{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.2);color:#10b981}
.alert-error{background:rgba(239,68,68,.1);border:1px solid rgba(239,68,68,.2);color:#ef4444}
.pipeline{display:flex;align-items:center;gap:0;margin-bottom:24px;overflow-x:auto;padding-bottom:4px}
.pipe-step{flex:1;min-width:120px;padding:14px 10px;text-align:center;background:#161b27;border:1px solid #1e2535;position:relative;font-size:12px;font-weight:500;color:#6b7280}
.pipe-step:first-child{border-radius:8px 0 0 8px}
.pipe-step:last-child{border-radius:0 8px 8px 0}
.pipe-step.active{background:rgba(245,158,11,.1);border-color:#f59e0b;color:#f59e0b}
.pipe-step.done{background:rgba(16,185,129,.08);border-color:#10b981;color:#10b981}
.pipe-step i{display:block;font-size:18px;margin-bottom:4px}
.search-bar{background:#0f1117;border:1px solid #2d3748;border-radius:8px;padding:9px 14px;color:#e2e8f0;font-size:13px;outline:none;font-family:inherit;width:260px}
.search-bar:focus{border-color:#f59e0b}
</style>
@stack('styles')
</head>
<body>
<aside class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon">⚡</div>
    <div>
      <div class="logo-text">Approve<span>X</span></div>
      <div class="sidebar-subtitle">
        @if(auth()->user()->role === 'admin') Admin console
        @elseif(auth()->user()->role === 'engineer') Engineer portal
        @else Manager console @endif
      </div>
    </div>
  </div>
  <nav class="sidebar-nav">
    @if(auth()->user()->role === 'admin')
      <div class="nav-section">Management</div>
      <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
      <a href="{{ route('admin.users') }}" class="nav-item {{ request()->routeIs('admin.users*') ? 'active' : '' }}"><i class="ti ti-users"></i> User management</a>
      <a href="{{ route('admin.products') }}" class="nav-item {{ request()->routeIs('admin.products*') ? 'active' : '' }}"><i class="ti ti-package"></i> Product master</a>
      <a href="{{ route('admin.testing-types') }}" class="nav-item {{ request()->routeIs('admin.testing-types*') ? 'active' : '' }}"><i class="ti ti-flask"></i> Testing types</a>
      <div class="nav-section">System</div>
      <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports*') ? 'active' : '' }}"><i class="ti ti-chart-bar"></i> Reports</a>
      <a href="{{ route('admin.audit') }}" class="nav-item {{ request()->routeIs('admin.audit*') ? 'active' : '' }}"><i class="ti ti-clipboard-list"></i> Audit logs</a>
    @elseif(auth()->user()->role === 'engineer')
      <div class="nav-section">My Work</div>
      <a href="{{ route('engineer.dashboard') }}" class="nav-item {{ request()->routeIs('engineer.dashboard') ? 'active' : '' }}"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
      <a href="{{ route('engineer.records') }}" class="nav-item {{ request()->routeIs('engineer.records*') ? 'active' : '' }}"><i class="ti ti-clipboard-check"></i> Test records</a>
      <a href="{{ route('engineer.records.create') }}" class="nav-item {{ request()->routeIs('engineer.records.create') ? 'active' : '' }}"><i class="ti ti-plus"></i> New test record</a>
      <div class="nav-section">Pipeline</div>
      <a href="{{ route('engineer.pipeline') }}" class="nav-item {{ request()->routeIs('engineer.pipeline*') ? 'active' : '' }}"><i class="ti ti-git-branch"></i> CPRI Pipeline</a>
    @else
      <div class="nav-section">Oversight</div>
      <a href="{{ route('manager.dashboard') }}" class="nav-item {{ request()->routeIs('manager.dashboard') ? 'active' : '' }}"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
      <a href="{{ route('manager.decisions') }}" class="nav-item {{ request()->routeIs('manager.decisions*') ? 'active' : '' }}"><i class="ti ti-check-square"></i> Decisions</a>
      <a href="{{ route('manager.reports') }}" class="nav-item {{ request()->routeIs('manager.reports*') ? 'active' : '' }}"><i class="ti ti-chart-pie"></i> Reports</a>
    @endif
  </nav>
  <div class="sidebar-footer">
    <div class="user-card">
      <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
      <div>
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">{{ ucfirst(auth()->user()->role) }}</div>
      </div>
      <form method="POST" action="{{ route('logout') }}" style="margin-left:auto">
        @csrf
        <button type="submit" class="logout-btn" title="Logout"><i class="ti ti-logout" style="font-size:17px"></i></button>
      </form>
    </div>
  </div>
</aside>
<main class="main">
  <div class="topbar">
    <div>
      <div class="page-title">@yield('page-title', 'Dashboard')</div>
      <div class="page-subtitle">@yield('page-subtitle', '')</div>
    </div>
    <div class="topbar-right">@yield('topbar-actions')</div>
  </div>
  <div class="content">
    @if(session('success'))
      <div class="alert alert-success"><i class="ti ti-check"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-error"><i class="ti ti-x"></i> {{ session('error') }}</div>
    @endif
    @yield('content')
  </div>
</main>
@stack('scripts')
</body>
</html>
