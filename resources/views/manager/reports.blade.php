@extends('layouts.app')
@section('title','Reports')
@section('page-title','Reports')
@section('page-subtitle','Product testing performance and certification stats')
@section('content')
<div class="stat-grid">
  <div class="stat-card"><div class="stat-label">Total records</div><div class="stat-value">{{ $totalRecords }}</div></div>
  <div class="stat-card green"><div class="stat-label">Pass rate</div><div class="stat-value">{{ $passRate }}%</div></div>
  <div class="stat-card blue"><div class="stat-label">CPRI approved</div><div class="stat-value">{{ $cpriApproved }}</div></div>
  <div class="stat-card red"><div class="stat-label">Failed</div><div class="stat-value">{{ $totalFailed }}</div></div>
</div>
<div class="table-card">
  <div class="table-header"><div class="table-title">All test records</div></div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Engineer</th><th>Result</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      @forelse($records as $r)
      @php $sm=['manufactured'=>['gray','Manufactured'],'in_testing'=>['blue','In Testing'],'passed_internal'=>['yellow','Passed Internal'],'failed'=>['red','Failed'],'re_manufacturing'=>['orange','Re-manufacturing'],'sent_to_cpri'=>['purple','Sent to CPRI'],'cpri_approved'=>['green','CPRI Approved']]; [$cls,$lbl]=$sm[$r->status]??['gray',$r->status]; @endphp
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td>{{ $r->product->name??'—' }}</td>
        <td>{{ $r->engineer->name??'—' }}</td>
        <td>@if($r->result==='pass')<span class="badge badge-green">Pass</span>@elseif($r->result==='fail')<span class="badge badge-red">Fail</span>@else<span class="badge badge-gray">Pending</span>@endif</td>
        <td><span class="badge badge-{{ $cls }}">{{ $lbl }}</span></td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
      </tr>
      @empty
      <tr><td colspan="6" style="text-align:center;color:#6b7280;padding:40px">No records yet</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $records->links('vendor.pagination.simple-tailwind') }}</div>
</div>
@endsection
