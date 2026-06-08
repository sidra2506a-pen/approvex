@extends('layouts.app')
@section('title','All Test Records')
@section('page-title','All Test Records')
@section('page-subtitle','Read-only view of all submitted test records')
@section('content')
<div class="card">
    <div class="card-header"><span class="card-title">Test Records</span></div>
    <div style="padding:16px 20px;border-bottom:1px solid var(--border);">
        <form method="GET" style="display:flex;gap:10px;flex-wrap:wrap;">
            <div class="search-input-wrap" style="flex:1;min-width:200px;"><span class="search-icon">🔍</span><input type="text" name="search" value="{{ request('search') }}" placeholder="Search by Test ID or Product ID..."></div>
            <select name="result" style="width:140px;"><option value="">All results</option><option value="pass" {{ request('result')=='pass'?'selected':'' }}>Pass</option><option value="fail" {{ request('result')=='fail'?'selected':'' }}>Fail</option><option value="pending" {{ request('result')=='pending'?'selected':'' }}>Pending</option></select>
            <select name="type_id" style="width:180px;"><option value="">All test types</option>@foreach($testTypes as $t)<option value="{{ $t->id }}" {{ request('type_id')==$t->id?'selected':'' }}>{{ $t->name }}</option>@endforeach</select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            <a href="{{ route('manager.search') }}" class="btn btn-primary">🔍 Advanced Search</a>
        </form>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Test ID</th><th>Product ID</th><th>Product Type</th><th>Test Type</th><th>Result</th><th>Date</th><th>Engineer</th><th>View</th></tr></thead>
        <tbody>
        @forelse($records as $r)
        <tr>
            <td style="font-family:monospace;color:var(--accent)">{{ $r->test_id }}</td>
            <td>{{ $r->product->product_id }}</td>
            <td><span class="badge badge-testing" style="font-size:11px;">{{ $r->product->productType->name }}</span></td>
            <td>{{ $r->testType->name }}</td>
            <td>{!! $r->result_badge !!}</td>
            <td style="color:var(--text-muted)">{{ $r->test_date->format('d M Y') }}</td>
            <td style="color:var(--text-muted)">{{ $r->createdBy->name }}</td>
            <td><a href="{{ route('manager.test-records.show', $r->id) }}" class="btn btn-sm btn-secondary">👁️ View</a></td>
        </tr>
        @empty
        <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:32px;">No records found.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div style="padding:16px 20px;">{{ $records->withQueryString()->links() }}</div>
</div>
@endsection
