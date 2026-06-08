@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports')
@section('page-subtitle','Test records summary and export')
@section('content')

<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:24px;">
    <div class="stat-card"><div class="stat-label">Total Tests</div><div class="stat-value">{{ $stats['total_tests'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Passed</div><div class="stat-value" style="color:#22c55e">{{ $stats['passed'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Failed</div><div class="stat-value" style="color:#ef4444">{{ $stats['failed'] }}</div></div>
    <div class="stat-card"><div class="stat-label">At CPRI</div><div class="stat-value" style="color:#3b82f6">{{ $stats['sent_to_cpri'] }}</div></div>
    <div class="stat-card"><div class="stat-label">Released</div><div class="stat-value" style="color:#a855f7">{{ $stats['released'] }}</div></div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Test Records</span>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-primary btn-sm">📥 Export CSV</a>
    </div>
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
            <div class="form-group" style="margin:0;"><label style="margin-bottom:4px;">From</label><input type="date" name="from" value="{{ request('from') }}" style="width:160px;"></div>
            <div class="form-group" style="margin:0;"><label style="margin-bottom:4px;">To</label><input type="date" name="to" value="{{ request('to') }}" style="width:160px;"></div>
            <div class="form-group" style="margin:0;align-self:flex-end;"><select name="result" style="width:140px;"><option value="">All results</option><option value="pass" {{ request('result')=='pass'?'selected':'' }}>Pass</option><option value="fail" {{ request('result')=='fail'?'selected':'' }}>Fail</option><option value="pending" {{ request('result')=='pending'?'selected':'' }}>Pending</option></select></div>
            <div style="align-self:flex-end;"><button type="submit" class="btn btn-secondary">Filter</button></div>
        </form>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Test ID</th><th>Product ID</th><th>Test Type</th><th>Result</th><th>Date</th><th>Engineer</th></tr></thead>
        <tbody>
        @forelse($records as $r)
        <tr>
            <td style="font-family:monospace;color:var(--accent)">{{ $r->test_id }}</td>
            <td>{{ $r->product->product_id }}</td>
            <td>{{ $r->testType->name }}</td>
            <td>{!! $r->result_badge !!}</td>
            <td style="color:var(--text-muted)">{{ $r->test_date->format('d M Y') }}</td>
            <td style="color:var(--text-muted)">{{ $r->createdBy->name }}</td>
        </tr>
        @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">No records found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div style="padding:16px 20px;">{{ $records->withQueryString()->links() }}</div>
</div>
@endsection
