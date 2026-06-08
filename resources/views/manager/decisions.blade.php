@extends('layouts.app')
@section('title','Decisions')
@section('page-title','Decisions')
@section('page-subtitle','Products awaiting manager approval to proceed to CPRI')
@section('content')
<div class="table-card">
  <div class="table-header">
    <div class="table-title">Passed internal — awaiting decision ({{ $records->total() }})</div>
  </div>
  <table>
    <thead><tr><th>Test ID</th><th>Product</th><th>Engineer</th><th>Type</th><th>Notes</th><th>Date</th><th></th></tr></thead>
    <tbody>
      @forelse($records as $r)
      <tr>
        <td style="font-family:monospace;color:#f59e0b">{{ $r->test_id }}</td>
        <td style="color:#fff">{{ $r->product->name??'—' }}</td>
        <td>{{ $r->engineer->name??'—' }}</td>
        <td style="color:#9ca3af">{{ $r->testingType->name??'—' }}</td>
        <td style="color:#9ca3af;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">{{ $r->notes??'—' }}</td>
        <td style="color:#6b7280">{{ $r->created_at->format('d M y') }}</td>
        <td><a href="{{ route('manager.decisions.show', $r->id) }}" class="btn btn-primary btn-sm">Review</a></td>
      </tr>
      @empty
      <tr><td colspan="7" style="text-align:center;color:#6b7280;padding:40px">No pending decisions</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="padding:16px 20px;border-top:1px solid #1e2535">{{ $records->links('vendor.pagination.simple-tailwind') }}</div>
</div>
@endsection
