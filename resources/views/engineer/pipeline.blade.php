@extends('layouts.app')
@section('title','CPRI Pipeline')
@section('page-title','CPRI Pipeline')
@section('page-subtitle','Track your products through the certification journey')
@section('content')
<div class="pipeline" style="margin-bottom:28px">
  @foreach([['Manufactured','manufactured','ti-package'],['In Testing','in_testing','ti-flask'],['Passed Internal','passed_internal','ti-check-circle'],['Sent to CPRI','sent_to_cpri','ti-send'],['CPRI Approved','cpri_approved','ti-certificate']] as [$label,$key,$icon])
  <div class="pipe-step {{ ($stageCounts[$key]??0) > 0 ? 'active' : '' }}">
    <i class="ti {{ $icon }}" style="font-size:22px"></i>
    {{ $label }}
    <div style="font-size:20px;font-weight:700;margin-top:4px">{{ $stageCounts[$key]??0 }}</div>
  </div>
  @if(!$loop->last)
  <div style="font-size:20px;color:#2d3748;padding:0 4px;margin-top:-14px;align-self:center">›</div>
  @endif
  @endforeach
</div>

@foreach([['Manufactured','manufactured','ti-package'],['In Testing','in_testing','ti-flask'],['Passed Internal','passed_internal','ti-check-circle'],['Sent to CPRI','sent_to_cpri','ti-send'],['CPRI Approved','cpri_approved','ti-certificate']] as [$label,$key,$icon])
@if(($records[$key]??collect())->count())
<div class="table-card" style="margin-bottom:20px">
  <div class="table-header">
    <div style="display:flex;align-items:center;gap:10px">
      <i class="ti {{ $icon }}" style="font-size:18px;color:#f59e0b"></i>
      <div class="table-title">{{ $label }} ({{ $records[$key]->count() }})</div>
    </div>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Type</th><th>Result</th><th>Date</th></tr></thead>
    <tbody>
      @foreach($records[$key] as $r)
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td>{{ $r->product->name??'—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name??'—' }}</td>
        <td>@if($r->result==='pass')<span class="badge badge-green">Pass</span>@elseif($r->result==='fail')<span class="badge badge-red">Fail</span>@else<span class="badge badge-gray">Pending</span>@endif</td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endif
@endforeach
@endsection
