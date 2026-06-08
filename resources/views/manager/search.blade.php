@extends('layouts.app')
@section('title','Advanced Search')
@section('page-title','Advanced Search')
@section('page-subtitle','Search and filter test records with multiple criteria')
@section('content')
<div class="card" style="margin-bottom:24px;">
    <div class="card-header"><span class="card-title">Search Filters</span></div>
    <div class="card-body">
        <form method="GET">
            <div class="form-row">
                <div class="form-group"><label>Product ID</label><input type="text" name="product_id" value="{{ request('product_id') }}" placeholder="e.g. SWG0100001"></div>
                <div class="form-group"><label>Test ID</label><input type="text" name="test_id" value="{{ request('test_id') }}" placeholder="e.g. SWG01ELE0001"></div>
            </div>
            <div class="form-row-3">
                <div class="form-group"><label>Product Type</label><select name="product_type"><option value="">All</option>@foreach($productTypes as $pt)<option value="{{ $pt->id }}" {{ request('product_type')==$pt->id?'selected':'' }}>{{ $pt->name }}</option>@endforeach</select></div>
                <div class="form-group"><label>Test Type</label><select name="test_type"><option value="">All</option>@foreach($testTypes as $tt)<option value="{{ $tt->id }}" {{ request('test_type')==$tt->id?'selected':'' }}>{{ $tt->name }}</option>@endforeach</select></div>
                <div class="form-group"><label>Result</label><select name="result"><option value="">All</option><option value="pass">Pass</option><option value="fail">Fail</option><option value="pending">Pending</option></select></div>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Date From</label><input type="date" name="from" value="{{ request('from') }}"></div>
                <div class="form-group"><label>Date To</label><input type="date" name="to" value="{{ request('to') }}"></div>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('manager.search') }}" class="btn btn-secondary">Clear</a>
                <button type="submit" class="btn btn-primary">🔍 Search</button>
            </div>
        </form>
    </div>
</div>
@if($results->count())
<div class="card">
    <div class="card-header"><span class="card-title">Results ({{ $results->total() }} found)</span></div>
    <div class="table-wrap"><table>
        <thead><tr><th>Test ID</th><th>Product ID</th><th>Type</th><th>Result</th><th>Date</th><th>Engineer</th><th>View</th></tr></thead>
        <tbody>
        @foreach($results as $r)
        <tr>
            <td style="font-family:monospace;color:var(--accent)">{{ $r->test_id }}</td>
            <td>{{ $r->product->product_id }}</td>
            <td>{{ $r->testType->name }}</td>
            <td>{!! $r->result_badge !!}</td>
            <td style="color:var(--text-muted)">{{ $r->test_date->format('d M Y') }}</td>
            <td style="color:var(--text-muted)">{{ $r->createdBy->name }}</td>
            <td><a href="{{ route('manager.test-records.show', $r->id) }}" class="btn btn-sm btn-secondary">👁️ View</a></td>
        </tr>
        @endforeach
        </tbody>
    </table></div>
    <div style="padding:16px 20px;">{{ $results->withQueryString()->links() }}</div>
</div>
@elseif(request()->hasAny(['product_id','test_id','product_type','test_type','from','to','result','status']))
<div class="alert alert-info">No records found matching your search criteria.</div>
@endif
@endsection
