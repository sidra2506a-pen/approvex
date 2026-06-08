@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports')
@section('page-subtitle','Test records and certification data')
@section('content')
<div style="display:flex;gap:12px;margin-bottom:20px">
  <form method="GET" action="{{ route('admin.reports') }}" style="display:flex;gap:10px;flex-wrap:wrap">
    <select name="status" class="form-control" style="width:180px">
      <option value="">All statuses</option>
      @foreach(['manufactured','in_testing','passed_internal','failed','re_manufacturing','sent_to_cpri','cpri_approved'] as $s)
        <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
      @endforeach
    </select>
    <select name="engineer_id" class="form-control" style="width:180px">
      <option value="">All engineers</option>
      @foreach($engineers as $e)
        <option value="{{ $e->id }}" {{ request('engineer_id')==$e->id?'selected':'' }}>{{ $e->name }}</option>
      @endforeach
    </select>
    <input type="date" name="from" class="form-control" style="width:150px" value="{{ request('from') }}">
    <input type="date" name="to" class="form-control" style="width:150px" value="{{ request('to') }}">
    <button type="submit" class="btn btn-primary btn-sm"><i class="ti ti-filter"></i> Filter</button>
    <a href="{{ route('admin.reports') }}" class="btn btn-secondary btn-sm">Reset</a>
  </form>
</div>

<div class="table-card">
  <div class="table-header">
    <div class="table-title">Test records ({{ $records->total() }})</div>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Engineer</th><th>Type</th><th>Result</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      @forelse($records as $r)
      @php $sm=['manufactured'=>['gray','Manufactured'],'in_testing'=>['blue','In Testing'],'passed_internal'=>['yellow','Passed Internal'],'failed'=>['red','Failed'],'re_manufacturing'=>['orange','Re-manufacturing'],'sent_to_cpri'=>['purple','Sent to CPRI'],'cpri_approved'=>['green','CPRI Approved']]; [$cls,$lbl]=$sm[$r->status]??['gray',$r->status]; @endphp
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td>{{ $r->product->name ?? '—' }}</td>
        <td>{{ $r->engineer->name ?? '—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name ?? '—' }}</td>
        <td>@if($r->result==='pass')<span class="badge badge-green">Pass</span>@elseif($r->result==='fail')<span class="badge badge-red">Fail</span>@else<span class="badge badge-gray">Pending</span>@endif</td>
        <td><span class="badge badge-{{ $cls }}">{{ $lbl }}</span></td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:40px">No records found</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $records->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>
</div>
@endsection
