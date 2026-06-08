@extends('layouts.app')
@section('title','Engineer Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Your test records and assignments')
@section('topbar-actions')
  <a href="{{ route('engineer.records.create') }}" class="btn btn-primary"><i class="ti ti-plus"></i> New test record</a>
@endsection
@section('content')
<div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card">
    <div class="stat-label">My records</div>
    <div class="stat-value">{{ $myTotal }}</div>
  </div>
  <div class="stat-card green">
    <div class="stat-label">Passed</div>
    <div class="stat-value">{{ $myPassed }}</div>
  </div>
  <div class="stat-card red">
    <div class="stat-label">Failed</div>
    <div class="stat-value">{{ $myFailed }}</div>
  </div>
</div>

<div class="pipeline" style="margin-bottom:24px">
  @foreach([['Manufactured','manufactured','ti-package'],['In Testing','in_testing','ti-flask'],['Passed Internal','passed_internal','ti-check-circle'],['Sent to CPRI','sent_to_cpri','ti-send'],['CPRI Approved','cpri_approved','ti-certificate']] as [$label,$key,$icon])
  <div class="pipe-step {{ ($pipelineCounts[$key]??0) > 0 ? 'active' : '' }}">
    <i class="ti {{ $icon }}"></i>
    {{ $label }}
    <div style="font-size:16px;font-weight:700;margin-top:4px">{{ $pipelineCounts[$key]??0 }}</div>
  </div>
  @if(!$loop->last)<div style="width:24px;height:2px;background:#2d3748;flex-shrink:0;align-self:center;margin-top:-10px"></div>@endif
  @endforeach
</div>

<div class="table-card">
  <div class="table-header">
    <div class="table-title">Recent test records</div>
    <a href="{{ route('engineer.records') }}" class="btn btn-secondary btn-sm">View all</a>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Testing type</th><th>Result</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      @forelse($records as $r)
      @php $sm=['manufactured'=>['gray','Manufactured'],'in_testing'=>['blue','In Testing'],'passed_internal'=>['yellow','Passed Internal'],'failed'=>['red','Failed'],'re_manufacturing'=>['orange','Re-manufacturing'],'sent_to_cpri'=>['purple','Sent to CPRI'],'cpri_approved'=>['green','CPRI Approved']]; [$cls,$lbl]=$sm[$r->status]??['gray',$r->status]; @endphp
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td>{{ $r->product->name??'—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name??'—' }}</td>
        <td>@if($r->result==='pass')<span class="badge badge-green">Pass</span>@elseif($r->result==='fail')<span class="badge badge-red">Fail</span>@else<span class="badge badge-gray">Pending</span>@endif</td>
        <td><span class="badge badge-{{ $cls }}">{{ $lbl }}</span></td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;color:#6b7280;padding:30px">No records yet</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
