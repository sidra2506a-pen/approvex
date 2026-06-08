@extends('layouts.app')
@section('title','Status Tracker')
@section('page-title','Status Tracker')
@section('page-subtitle','Track product or test status in the pipeline')
@section('content')
<div class="card" style="max-width:700px;margin-bottom:24px;">
    <div class="card-header"><span class="card-title">Search</span></div>
    <div class="card-body">
        <form method="GET" style="display:flex;gap:10px;">
            <div class="search-input-wrap" style="flex:1;"><span class="search-icon">🔍</span><input type="text" name="search" value="{{ request('search') }}" placeholder="Enter Product ID (e.g. SWG0100001) or Test ID (e.g. SWG01ELE0001)"></div>
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</div>

@if(request('search'))
    @if($product)
    <div class="card" style="max-width:700px;margin-bottom:20px;">
        <div class="card-header"><span class="card-title">Product: {{ $product->product_id }}</span>{!! $product->status_badge !!}</div>
        <div class="card-body">
            <div class="pipeline">
                @php $statuses = ['manufactured','in_testing','passed','sent_to_cpri','cpri_approved','released']; @endphp
                @foreach($statuses as $s)
                <div class="pipeline-step {{ $product->status === $s ? 'active' : (array_search($product->status,$statuses) > array_search($s,$statuses) ? 'completed' : '') }}">
                    {{ ucfirst(str_replace('_',' ',$s)) }}
                </div>
                @if(!$loop->last)<span class="pipeline-arrow">→</span>@endif
                @endforeach
            </div>
            <div class="detail-grid" style="margin-top:16px;">
                <div class="detail-item"><label>Product Name</label><p>{{ $product->name }}</p></div>
                <div class="detail-item"><label>Product Type</label><p>{{ $product->productType->name }}</p></div>
                <div class="detail-item"><label>Revision</label><p>{{ $product->revision }}</p></div>
                <div class="detail-item"><label>Manufacturing #</label><p>{{ $product->manufacturing_number }}</p></div>
            </div>
            @if($product->testRecords->count())
            <div style="margin-top:16px;">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">TEST HISTORY</div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Test ID</th><th>Type</th><th>Result</th><th>Date</th></tr></thead>
                        <tbody>
                        @foreach($product->testRecords as $tr)
                        <tr>
                            <td style="font-family:monospace;color:var(--accent)">{{ $tr->test_id }}</td>
                            <td>{{ $tr->testType->name }}</td>
                            <td>{!! $tr->result_badge !!}</td>
                            <td style="color:var(--text-muted)">{{ $tr->test_date->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>
    @elseif($record)
    <div class="card" style="max-width:700px;">
        <div class="card-header"><span class="card-title">Test Record: {{ $record->test_id }}</span>{!! $record->result_badge !!}</div>
        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item"><label>Product ID</label><p style="color:var(--accent)">{{ $record->product->product_id }}</p></div>
                <div class="detail-item"><label>Product Name</label><p>{{ $record->product->name }}</p></div>
                <div class="detail-item"><label>Test Type</label><p>{{ $record->testType->name }}</p></div>
                <div class="detail-item"><label>Test Date</label><p>{{ $record->test_date->format('d M Y') }}</p></div>
                <div class="detail-item"><label>Product Status</label><p>{!! $record->product->status_badge !!}</p></div>
                <div class="detail-item"><label>Entered By</label><p>{{ $record->createdBy->name }}</p></div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-danger">No product or test record found for "{{ request('search') }}".</div>
    @endif
@endif
@endsection
