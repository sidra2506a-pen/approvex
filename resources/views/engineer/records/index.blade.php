@extends('layouts.app')
@section('title','Test Records')
@section('page-title','Test records')
@section('page-subtitle','All your submitted test records')
@section('topbar-actions')
  <a href="{{ route('engineer.records.create') }}" class="btn btn-primary"><i class="ti ti-plus"></i> New record</a>
@endsection
@section('content')
<div class="table-card">
  <div class="table-header">
    <form method="GET" style="display:flex;gap:10px">
      <input class="search-bar" type="text" name="search" value="{{ request('search') }}" placeholder="Search by test ID or product...">
      <select name="status" class="form-control" style="width:180px">
        <option value="">All statuses</option>
        @foreach(['manufactured','in_testing','passed_internal','failed','re_manufacturing','sent_to_cpri','cpri_approved'] as $s)
          <option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-secondary btn-sm"><i class="ti ti-search"></i></button>
    </form>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Testing type</th><th>Result</th><th>Status</th><th>Notes</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @forelse($records as $r)
      @php $sm=['manufactured'=>['gray','Manufactured'],'in_testing'=>['blue','In Testing'],'passed_internal'=>['yellow','Passed Internal'],'failed'=>['red','Failed'],'re_manufacturing'=>['orange','Re-manufacturing'],'sent_to_cpri'=>['purple','Sent to CPRI'],'cpri_approved'=>['green','CPRI Approved']]; [$cls,$lbl]=$sm[$r->status]??['gray',$r->status]; @endphp
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td style="color:#fff">{{ $r->product->name??'—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name??'—' }}</td>
        <td>@if($r->result==='pass')<span class="badge badge-green">Pass</span>@elseif($r->result==='fail')<span class="badge badge-red">Fail</span>@else<span class="badge badge-gray">Pending</span>@endif</td>
        <td><span class="badge badge-{{ $cls }}">{{ $lbl }}</span></td>
        <td style="color:#9ca3af;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $r->notes??'—' }}</td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
        <td>
          @if(in_array($r->status,['manufactured','in_testing']))
          <a href="{{ route('engineer.records.edit', $r->id) }}" class="btn btn-secondary btn-sm"><i class="ti ti-edit"></i></a>
          @endif
        </td>
      </tr>
      @empty
      <tr><td colspan="8" style="text-align:center;color:#6b7280;padding:40px">No records found</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $records->withQueryString()->links('vendor.pagination.simple-tailwind') }}</div>
</div>
@endsection
