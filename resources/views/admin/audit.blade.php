@extends('layouts.app')
@section('title','Audit Logs')
@section('page-title','Audit logs')
@section('page-subtitle','All system activity and changes')
@section('content')
<div class="table-card">
  <div class="table-header"><div class="table-title">Activity log</div></div>
  <table>
    <thead><tr><th>Action</th><th>User</th><th>Details</th><th>IP</th><th>Timestamp</th></tr></thead>
    <tbody>
      @forelse($logs as $log)
      <tr>
        <td><span class="badge badge-blue">{{ $log->action }}</span></td>
        <td style="color:#fff">{{ $log->user->name ?? '—' }}</td>
        <td style="color:#9ca3af;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $log->details }}</td>
        <td style="font-family:monospace;color:#6b7280">{{ $log->ip_address }}</td>
        <td style="color:#6b7280">{{ \Carbon\Carbon::parse($log->created_at)->format('d M y H:i') }}</td>
      </tr>
      @empty
      <tr><td colspan="5" style="text-align:center;color:#6b7280;padding:40px">No activity yet</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $logs->links('vendor.pagination.simple-tailwind') }}</div>
</div>
@endsection
