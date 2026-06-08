@extends('layouts.app')
@section('title','My Test Records')
@section('page-title','My Test Records')
@section('page-subtitle','All test records you have submitted')
@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Test Records</span>
        <a href="{{ route('engineer.test-records.create') }}" class="btn btn-primary btn-sm">+ New Record</a>
    </div>
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
        <form method="GET" style="display:flex;gap:10px;">
            <div class="search-input-wrap" style="flex:1;"><span class="search-icon">🔍</span><input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Test ID or Product ID..."></div>
            <select name="result" style="width:140px;">
                <option value="">All results</option>
                <option value="pass" {{ request('result')=='pass'?'selected':'' }}>Pass</option>
                <option value="fail" {{ request('result')=='fail'?'selected':'' }}>Fail</option>
                <option value="pending" {{ request('result')=='pending'?'selected':'' }}>Pending</option>
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Test ID</th><th>Product ID</th><th>Test Type</th><th>Result</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
            <tbody>
            @forelse($records as $r)
            <tr>
                <td style="font-family:monospace;color:var(--accent)">{{ $r->test_id }}</td>
                <td>{{ $r->product->product_id }}</td>
                <td>{{ $r->testType->name }}</td>
                <td>{!! $r->result_badge !!}</td>
                <td><span class="badge badge-testing">{{ ucfirst(str_replace('_',' ',$r->status)) }}</span></td>
                <td style="color:var(--text-muted)">{{ $r->test_date->format('d M Y') }}</td>
                <td style="display:flex;gap:4px;">
                    <a href="{{ route('engineer.test-records.show', $r) }}" class="btn btn-sm btn-secondary btn-icon">👁️</a>
                    @if($r->status !== 'reviewed')
                    <a href="{{ route('engineer.test-records.edit', $r) }}" class="btn btn-sm btn-secondary btn-icon">✏️</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;">No records found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px 20px;">{{ $records->withQueryString()->links() }}</div>
</div>
@endsection
