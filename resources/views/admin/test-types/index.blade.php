@extends('layouts.app')
@section('title','Testing Type Master')
@section('page-title','Testing Type Master')
@section('page-subtitle','Manage test types, sub-types and product mappings')
@section('content')

<div class="card" style="margin-bottom:24px;">
    <div class="card-header">
        <span class="card-title">Test Types</span>
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addTypeModal').classList.add('open')">+ Add Test Type</button>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Name</th><th>Code</th><th>Description</th><th>Sub-types</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($testTypes as $tt)
        <tr>
            <td style="font-weight:500">{{ $tt->name }}</td>
            <td><span style="font-family:monospace;color:var(--accent)">{{ $tt->code }}</span></td>
            <td style="color:var(--text-muted)">{{ $tt->description ?? '—' }}</td>
            <td><span class="badge badge-testing">{{ $tt->subTypes->count() }} sub-types</span></td>
            <td>@if($tt->is_active)<span class="badge badge-active">Active</span>@else<span class="badge badge-inactive">Inactive</span>@endif</td>
            <td><div style="display:flex;gap:4px;">
                <button class="btn btn-sm btn-secondary btn-icon" onclick="openEditType({{ $tt->id }},'{{ addslashes($tt->name) }}','{{ $tt->code }}','{{ addslashes($tt->description) }}')">✏️</button>
                <button class="btn btn-sm btn-secondary btn-icon" onclick="openAddSub({{ $tt->id }},'{{ addslashes($tt->name) }}')">+ Sub</button>
                <form method="POST" action="{{ route('admin.test-types.destroy',$tt) }}" onsubmit="return confirm('Delete?')" style="display:inline;">@csrf @method('DELETE')<button class="btn btn-sm btn-danger btn-icon">🗑️</button></form>
            </div></td>
        </tr>
        @if($tt->subTypes->count())
        <tr style="background:var(--bg-dark)">
            <td colspan="6" style="padding:8px 24px;">
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                @foreach($tt->subTypes as $st)
                <div style="background:var(--bg-card2);border:1px solid var(--border);border-radius:8px;padding:6px 12px;font-size:12px;display:flex;align-items:center;gap:8px;">
                    <span style="color:var(--accent)">{{ $st->code }}</span> {{ $st->name }}
                    <form method="POST" action="{{ route('admin.test-sub-types.destroy',$st) }}" onsubmit="return confirm('Delete sub-type?')" style="display:inline;">@csrf @method('DELETE')<button style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:12px;">✕</button></form>
                </div>
                @endforeach
                </div>
            </td>
        </tr>
        @endif
        @empty
        <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:32px;">No test types yet.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>

{{-- Product-TestType Mapping --}}
<div class="card">
    <div class="card-header"><span class="card-title">Product ↔ Test Type Mapping</span></div>
    <div class="card-body">
        <p style="color:var(--text-muted);font-size:13px;margin-bottom:16px;">Define which test types apply to which product types. Check mandatory if a test type is required for that product type.</p>
        <form method="POST" action="{{ route('admin.test-types.mapping') }}">
            @csrf
            <div class="table-wrap"><table>
                <thead>
                    <tr>
                        <th>Product Type</th>
                        @foreach($testTypes as $tt)<th style="text-align:center">{{ $tt->name }}<br><small style="color:var(--text-muted);font-weight:400">Mandatory?</small></th>@endforeach
                    </tr>
                </thead>
                <tbody>
                @foreach($productTypes as $pt)
                <tr>
                    <td style="font-weight:500">{{ $pt->name }}</td>
                    @foreach($testTypes as $tt)
                    @php $linked = $pt->testTypes->find($tt->id); @endphp
                    <td style="text-align:center">
                        <label style="display:flex;flex-direction:column;align-items:center;gap:4px;cursor:pointer;">
                            <input type="checkbox" name="mapping[{{ $pt->id }}][{{ $tt->id }}]" value="1" {{ $linked ? 'checked' : '' }} style="width:auto;accent-color:var(--accent)">
                            <span style="font-size:11px;color:var(--text-muted)">{{ $linked && $linked->pivot->is_mandatory ? '★ Req' : '' }}</span>
                        </label>
                    </td>
                    @endforeach
                </tr>
                @endforeach
                </tbody>
            </table></div>
            <div style="margin-top:16px;"><button type="submit" class="btn btn-primary">💾 Save Mapping</button></div>
        </form>
    </div>
</div>

{{-- Add Test Type Modal --}}
<div class="modal-overlay" id="addTypeModal">
    <div class="modal"><div class="modal-header"><span style="font-weight:600">Add Test Type</span><button onclick="document.getElementById('addTypeModal').classList.remove('open')" style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:18px;">✕</button></div>
    <form method="POST" action="{{ route('admin.test-types.store') }}">@csrf
    <div class="modal-body">
        <div class="form-row">
            <div class="form-group"><label>Name</label><input type="text" name="name" required placeholder="Electrical Test"></div>
            <div class="form-group"><label>Code (3 chars)</label><input type="text" name="code" maxlength="3" required placeholder="ELE" style="text-transform:uppercase"></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="2"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" onclick="document.getElementById('addTypeModal').classList.remove('open')" class="btn btn-secondary">Cancel</button><button type="submit" class="btn btn-primary">Create</button></div>
    </form></div>
</div>

{{-- Edit Test Type Modal --}}
<div class="modal-overlay" id="editTypeModal">
    <div class="modal"><div class="modal-header"><span style="font-weight:600">Edit Test Type</span><button onclick="document.getElementById('editTypeModal').classList.remove('open')" style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:18px;">✕</button></div>
    <form method="POST" id="editTypeForm">@csrf @method('PUT')
    <div class="modal-body">
        <div class="form-row">
            <div class="form-group"><label>Name</label><input type="text" name="name" id="et-name" required></div>
            <div class="form-group"><label>Code</label><input type="text" name="code" id="et-code" maxlength="3" required></div>
        </div>
        <div class="form-group"><label>Description</label><textarea name="description" id="et-desc" rows="2"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" onclick="document.getElementById('editTypeModal').classList.remove('open')" class="btn btn-secondary">Cancel</button><button type="submit" class="btn btn-primary">Save</button></div>
    </form></div>
</div>

{{-- Add Sub-type Modal --}}
<div class="modal-overlay" id="addSubModal">
    <div class="modal"><div class="modal-header"><span style="font-weight:600">Add Sub-type to <span id="sub-parent-name" style="color:var(--accent)"></span></span><button onclick="document.getElementById('addSubModal').classList.remove('open')" style="background:none;border:none;color:var(--text-muted);cursor:pointer;font-size:18px;">✕</button></div>
    <form method="POST" action="{{ route('admin.test-sub-types.store') }}">@csrf
    <input type="hidden" name="test_type_id" id="sub-parent-id">
    <div class="modal-body">
        <div class="form-row">
            <div class="form-group"><label>Sub-type Name</label><input type="text" name="name" required placeholder="Voltage Test"></div>
            <div class="form-group"><label>Code (3 chars)</label><input type="text" name="code" maxlength="3" required placeholder="VLT" style="text-transform:uppercase"></div>
        </div>
        <div class="form-group"><label>Expected Output</label><textarea name="expected_output" rows="2" placeholder="What output is expected for this test..."></textarea></div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="2"></textarea></div>
    </div>
    <div class="modal-footer"><button type="button" onclick="document.getElementById('addSubModal').classList.remove('open')" class="btn btn-secondary">Cancel</button><button type="submit" class="btn btn-primary">Add Sub-type</button></div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
function openEditType(id,name,code,desc){
    document.getElementById('et-name').value=name;
    document.getElementById('et-code').value=code;
    document.getElementById('et-desc').value=desc;
    document.getElementById('editTypeForm').action='/admin/test-types/'+id;
    document.getElementById('editTypeModal').classList.add('open');
}
function openAddSub(id,name){
    document.getElementById('sub-parent-id').value=id;
    document.getElementById('sub-parent-name').textContent=name;
    document.getElementById('addSubModal').classList.add('open');
}
</script>
@endpush
