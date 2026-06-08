@extends('layouts.app')
@section('title','Manager Dashboard')
@section('page-title','Dashboard')
@section('page-subtitle','Pending decisions and system overview')
@section('content')
<div class="stat-grid" style="grid-template-columns:repeat(3,1fr)">
  <div class="stat-card yellow">
    <div class="stat-label">Pending decisions</div>
    <div class="stat-value">{{ $pendingDecisions }}</div>
    <div class="stat-sub">Awaiting your review</div>
  </div>
  <div class="stat-card blue">
    <div class="stat-label">Sent to CPRI</div>
    <div class="stat-value">{{ $sentToCpri }}</div>
  </div>
  <div class="stat-card green">
    <div class="stat-label">CPRI approved</div>
    <div class="stat-value">{{ $cpriApproved }}</div>
  </div>
</div>

<div class="table-card">
  <div class="table-header">
    <div class="table-title">Awaiting your decision</div>
    <a href="{{ route('manager.decisions') }}" class="btn btn-secondary btn-sm">View all</a>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Engineer</th><th>Type</th><th>Result</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @forelse($pendingRecords as $r)
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td style="color:#fff">{{ $r->product->name??'—' }}</td>
        <td>{{ $r->engineer->name??'—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name??'—' }}</td>
        <td><span class="badge badge-green">Pass</span></td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
        <td><a href="{{ route('manager.decisions.show', $r->id) }}" class="btn btn-primary btn-sm">Review</a></td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:30px">No pending decisions</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
