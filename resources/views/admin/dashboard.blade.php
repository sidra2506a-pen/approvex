@extends('layouts.app')
@section('title','Admin Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Overview of the entire ApproveX system')
@section('topbar-actions')
  <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> New user</a>
@endsection
@section('content')
<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Total users</div>
    <div class="stat-value">{{ $totalUsers }}</div>
    <div class="stat-sub">+{{ $newUsersThisMonth }} this month</div>
  </div>
  <div class="stat-card green">
    <div class="stat-label">Test records</div>
    <div class="stat-value">{{ $totalRecords }}</div>
    <div class="stat-sub">All time</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-label">CPRI approved</div>
    <div class="stat-value">{{ $cpriApproved }}</div>
    <div class="stat-sub">Released to market</div>
  </div>
  <div class="stat-card red">
    <div class="stat-label">Failed tests</div>
    <div class="stat-value">{{ $failedTests }}</div>
    <div class="stat-sub">Need re-manufacturing</div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:24px">
  <div class="table-card">
    <div class="table-header">
      <div class="table-title">Recent test records</div>
      <a href="{{ route('admin.reports') }}" class="btn btn-secondary btn-sm">View all</a>
    </div>
    <table>
      <thead><tr><th>Test ID</th><th>Product</th><th>Engineer</th><th>Status</th><th>Date</th></tr></thead>
      <tbody>
        @forelse($recentRecords as $r)
        @php $sm=['manufactured'=>['gray','Manufactured'],'in_testing'=>['blue','In Testing'],'passed_internal'=>['yellow','Passed Internal'],'failed'=>['red','Failed'],'re_manufacturing'=>['orange','Re-manufacturing'],'sent_to_cpri'=>['purple','Sent to CPRI'],'cpri_approved'=>['green','CPRI Approved']]; [$cls,$lbl]=$sm[$r->status]??['gray',$r->status]; @endphp
        <tr>
          <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
          <td>{{ $r->product->name ?? '—' }}</td>
          <td>{{ $r->engineer->name ?? '—' }}</td>
          <td><span class="badge badge-{{ $cls }}">{{ $lbl }}</span></td>
          <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#6b7280;padding:30px">No records yet</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="table-card">
    <div class="table-header"><div class="table-title">Pipeline summary</div></div>
    <div style="padding:16px">
      @foreach([['Manufactured','manufactured','ti-package','gray'],['In Testing','in_testing','ti-flask','blue'],['Passed Internal','passed_internal','ti-check','yellow'],['Failed','failed','ti-x','red'],['Sent to CPRI','sent_to_cpri','ti-send','purple'],['CPRI Approved','cpri_approved','ti-certificate','green']] as [$label,$key,$icon,$color])
      <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #1e2535">
        <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:#9ca3af">
          <i class="ti {{ $icon }}"></i> {{ $label }}
        </div>
        <span class="badge badge-{{ $color }}">{{ $pipelineCounts[$key] ?? 0 }}</span>
      </div>
      @endforeach
    </div>
  </div>
</div>

<div class="table-card">
  <div class="table-header">
    <div class="table-title">Recent users</div>
    <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">Manage</a>
  </div>
  <table>
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th></tr></thead>
    <tbody>
      @foreach($recentUsers as $u)
      <tr>
        <td>{{ $u->name }}</td>
        <td style="color:#6b7280">{{ $u->email }}</td>
        <td>@if($u->role==='engineer')<span class="badge badge-blue">Engineer</span>@elseif($u->role==='manager')<span class="badge badge-purple">Manager</span>@else<span class="badge badge-yellow">Admin</span>@endif</td>
        <td>@if($u->status==='active')<span class="badge badge-green">Active</span>@elseif($u->status==='inactive')<span class="badge badge-red">Inactive</span>@else<span class="badge badge-yellow">Idle</span>@endif</td>
        <td style="color:#6b7280">{{ $u->created_at->format('d M y') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection
