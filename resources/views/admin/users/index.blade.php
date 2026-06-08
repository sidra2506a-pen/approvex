@extends('layouts.app')
@section('title','User Management')
@section('page-title','User management')
@section('page-subtitle','Manage engineers, managers and access roles')
@section('topbar-actions')
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="ti ti-plus"></i> New user</a>
@endsection
@section('content')
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Total users</div>
    <div class="stat-value">{{ $totalUsers }}</div>
    <div class="stat-sub">+{{ $newThisMonth }} this month</div>
  </div>
  <div class="stat-card green">
    <div class="stat-label">Engineers</div>
    <div class="stat-value">{{ $engineers }}</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-label">Managers</div>
    <div class="stat-value">{{ $managers }}</div>
  </div>
  <div class="stat-card red">
    <div class="stat-label">Inactive</div>
    <div class="stat-value">{{ $inactive }}</div>
  </div>
</div>

<div class="table-card">
  <div class="table-header">
    <div style="display:flex;gap:12px;align-items:center">
      <form method="GET" action="{{ route('admin.users') }}" style="display:flex;gap:10px">
        <input class="search-bar" type="text" name="search" value="{{ request('search') }}" placeholder="Search users...">
        <select name="role" class="form-control" style="width:140px">
          <option value="">All roles</option>
          <option value="admin" {{ request('role')=='admin'?'selected':'' }}>Admin</option>
          <option value="engineer" {{ request('role')=='engineer'?'selected':'' }}>Engineer</option>
          <option value="manager" {{ request('role')=='manager'?'selected':'' }}>Manager</option>
        </select>
        <button type="submit" class="btn btn-secondary btn-sm"><i class="ti ti-search"></i></button>
      </form>
    </div>
  </div>
  <table>
    <thead><tr>
      <th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th></th>
    </tr></thead>
    <tbody>
      @forelse($users as $u)
      <tr>
        <td style="font-weight:500;color:#fff">{{ $u->name }}</td>
        <td style="color:#6b7280">{{ $u->email }}</td>
        <td>
          @if($u->role==='engineer')<span class="badge badge-blue">Engineer</span>
          @elseif($u->role==='manager')<span class="badge badge-purple">Manager</span>
          @else<span class="badge badge-yellow">Admin</span>@endif
        </td>
        <td>
          @if($u->status==='active')<span class="badge badge-green">Active</span>
          @elseif($u->status==='inactive')<span class="badge badge-red">Inactive</span>
          @else<span class="badge badge-yellow">Idle</span>@endif
        </td>
        <td style="color:#6b7280">{{ $u->created_at->format('d M y') }}</td>
        <td>
          <div style="display:flex;gap:6px">
            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-secondary btn-sm"><i class="ti ti-edit"></i></a>
            @if($u->id !== auth()->id())
            <form method="POST" action="{{ route('admin.users.destroy', $u->id) }}" onsubmit="return confirm('Delete this user?')">
              @csrf @method('DELETE')
              <button type="submit" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></button>
            </form>
            @endif
          </div>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;color:#6b7280;padding:40px">No users found</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">
    {{ $users->withQueryString()->links('vendor.pagination.simple-tailwind') }}
  </div>
</div>
@endsection
