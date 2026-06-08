@extends('layouts.app')
@section('title','Audit Logs')
@section('page-title','Audit Logs')
@section('page-subtitle','All system activity tracked by user')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">System Logs</span></div>
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
            <select name="user_id" style="width:200px;"><option value="">All users</option>@foreach($users as $u)<option value="{{ $u->id }}" {{ request('user_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach</select>
            <input type="text" name="action" value="{{ request('action') }}" placeholder="Filter by action..." style="width:200px;">
            <input type="date" name="from" value="{{ request('from') }}" style="width:150px;">
            <input type="date" name="to" value="{{ request('to') }}" style="width:150px;">
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>User</th><th>Action</th><th>Record</th><th>IP Address</th><th>Date / Time</th></tr></thead>
        <tbody>
        @forelse($logs as $log)
        <tr>
            <td>
                <div style="font-weight:500">{{ $log->user->name }}</div>
                <span class="badge badge-{{ $log->user->role }}" style="font-size:10px;">{{ ucfirst($log->user->role) }}</span>
            </td>
            <td><span style="font-family:monospace;font-size:12px;color:var(--text-muted)">{{ $log->action }}</span></td>
            <td style="font-size:12px;color:var(--text-muted)">{{ $log->model_type ? class_basename($log->model_type).' #'.$log->model_id : '—' }}</td>
            <td style="color:var(--text-muted);font-family:monospace;font-size:12px">{{ $log->ip_address ?? '—' }}</td>
            <td style="color:var(--text-muted);font-size:12px">{{ $log->created_at->format('d M Y, H:i') }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:var(--text-muted);padding:32px;">No logs found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div style="padding:16px 20px;">{{ $logs->withQueryString()->links() }}</div>
</div>
@endsection
