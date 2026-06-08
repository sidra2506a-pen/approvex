@extends('layouts.app')
@section('title','Testing Types')
@section('page-title','Testing types')
@section('page-subtitle','Configure test categories and parameters')
@section('topbar-actions')
  <button onclick="document.getElementById('modal').style.display='flex'" class="btn btn-primary"><i class="ti ti-plus"></i> Add testing type</button>
@endsection
@section('content')
<div class="table-card">
  <div class="table-header"><div class="table-title">All testing types</div></div>
  <table>
    <thead><tr><th>Name</th><th>Description</th><th>Required for CPRI</th><th>Created</th><th></th></tr></thead>
    <tbody>
      @forelse($types as $t)
      <tr>
        <td style="font-weight:500;color:#fff">{{ $t->name }}</td>
        <td style="color:#9ca3af">{{ $t->description }}</td>
        <td>@if($t->cpri_required)<span class="badge badge-yellow">Yes</span>@else<span class="badge badge-gray">No</span>@endif</td>
        <td style="color:#6b7280">{{ $t->created_at->format('d M y') }}</td>
        <td>
          <form method="POST" action="{{ route('admin.testing-types.destroy', $t->id) }}" onsubmit="return confirm('Delete?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" style="text-align:center;color:#6b7280;padding:40px">No testing types yet</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div id="modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:1000;align-items:center;justify-content:center">
  <div style="background:#161b27;border:1px solid #2d3748;border-radius:14px;padding:32px;width:460px;max-width:95vw">
    <h3 style="font-size:16px;font-weight:600;color:#fff;margin-bottom:20px">Add testing type</h3>
    <form method="POST" action="{{ route('admin.testing-types.store') }}">
      @csrf
      <div class="form-group">
        <label class="form-label">Name</label>
        <input class="form-control" type="text" name="name" required>
      </div>
      <div class="form-group">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" rows="2"></textarea>
      </div>
      <div class="form-group" style="display:flex;align-items:center;gap:10px">
        <input type="checkbox" name="cpri_required" id="cpri" value="1" style="width:16px;height:16px;accent-color:#f59e0b">
        <label for="cpri" class="form-label" style="margin:0">Required for CPRI approval</label>
      </div>
      <div style="display:flex;gap:10px">
        <button type="submit" class="btn btn-primary">Save</button>
        <button type="button" onclick="document.getElementById('modal').style.display='none'" class="btn btn-secondary">Cancel</button>
      </div>
    </form>
  </div>
</div>
@endsection
