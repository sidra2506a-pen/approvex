@extends('layouts.app')
@section('title','New Test Record')
@section('page-title','New Test Record')
@section('page-subtitle','Enter test details and results')

@section('content')
<div class="card" style="max-width:860px;">
    <div class="card-header"><span class="card-title">Create Test Record</span></div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('engineer.test-records.store') }}">
            @csrf

            {{-- Product ID Lookup --}}
            <div class="form-group">
                <label>Product ID (10-digit code)</label>
                <div style="display:flex; gap:10px;">
                    <input type="text" id="product-search" placeholder="e.g. SWG0100001" maxlength="10" style="flex:1;" oninput="lookupProduct(this.value)">
                    <input type="hidden" name="product_id" id="product-id-hidden">
                </div>
                <div id="product-info" style="margin-top:10px; padding:12px; border-radius:8px; background:var(--bg-card2); border:1px solid var(--border); display:none;">
                    <div style="display:flex; gap:20px; flex-wrap:wrap; font-size:13px;">
                        <div><span style="color:var(--text-muted);">Name:</span> <span id="pi-name">—</span></div>
                        <div><span style="color:var(--text-muted);">Type:</span> <span id="pi-type">—</span></div>
                        <div><span style="color:var(--text-muted);">Status:</span> <span id="pi-status">—</span></div>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Test Type</label>
                    <select name="test_type_id" id="test-type-sel" required onchange="loadSubTypes(this.value)">
                        <option value="">Select test type</option>
                        @foreach($testTypes as $tt)
                        <option value="{{ $tt->id }}">{{ $tt->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Test Sub-Type <span style="color:var(--text-muted)">(optional)</span></label>
                    <select name="test_sub_type_id" id="sub-type-sel">
                        <option value="">Select sub-type</option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Test Date</label>
                    <input type="date" name="test_date" value="{{ old('test_date', date('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label>Result</label>
                    <select name="result" required>
                        <option value="pending" {{ old('result')=='pending' ? 'selected':'' }}>Pending</option>
                        <option value="pass"    {{ old('result')=='pass'    ? 'selected':'' }}>Pass</option>
                        <option value="fail"    {{ old('result')=='fail'    ? 'selected':'' }}>Fail</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Testing Criteria / Standard Followed</label>
                <textarea name="testing_criteria" rows="3" required placeholder="Describe the criteria and standard used for this test...">{{ old('testing_criteria') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Expected Output</label>
                    <textarea name="expected_output" rows="3" required id="expected-out" placeholder="What output was expected...">{{ old('expected_output') }}</textarea>
                </div>
                <div class="form-group">
                    <label>Actual Output Observed</label>
                    <textarea name="actual_output" rows="3" required placeholder="What actually happened during testing...">{{ old('actual_output') }}</textarea>
                </div>
            </div>

            <div class="form-group">
                <label>Remarks <span style="color:var(--text-muted)">(optional)</span></label>
                <textarea name="remarks" rows="2" placeholder="Any additional remarks or observations...">{{ old('remarks') }}</textarea>
            </div>

            {{-- Testers --}}
            <div class="form-group">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <label style="margin:0;">Tester(s) who performed this test</label>
                    <button type="button" onclick="addTester()" class="btn btn-secondary btn-sm">+ Add Tester</button>
                </div>
                <div id="testers-container">
                    <div class="tester-row">
                        <input type="text" name="testers[0][name]" placeholder="Full name" required>
                        <input type="text" name="testers[0][designation]" placeholder="Designation (optional)">
                        <div style="width:32px;"></div>
                    </div>
                </div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; padding-top:8px; border-top:1px solid var(--border);">
                <a href="{{ route('engineer.test-records.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">💾 Save Test Record</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const subTypes = {!! json_encode($testTypes->mapWithKeys(fn($t) => [$t->id => $t->subTypes->map(fn($s)=>['id'=>$s->id,'name'=>$s->name,'expected'=>$s->expected_output])])) !!};
let testerIdx = 1;

function lookupProduct(val) {
    if (val.length < 10) { document.getElementById('product-info').style.display='none'; return; }
    fetch('/api/products/lookup?q=' + val)
        .then(r => r.json())
        .then(d => {
            if (d.id) {
                document.getElementById('product-id-hidden').value = d.id;
                document.getElementById('pi-name').textContent   = d.name;
                document.getElementById('pi-type').textContent   = d.type;
                document.getElementById('pi-status').textContent = d.status;
                document.getElementById('product-info').style.display = 'block';
            } else {
                document.getElementById('product-info').style.display='none';
            }
        }).catch(()=>{});
}

function loadSubTypes(typeId) {
    const sel = document.getElementById('sub-type-sel');
    sel.innerHTML = '<option value="">Select sub-type</option>';
    if (subTypes[typeId]) {
        subTypes[typeId].forEach(s => {
            sel.innerHTML += `<option value="${s.id}">${s.name}</option>`;
        });
    }
}

function addTester() {
    const c = document.getElementById('testers-container');
    const div = document.createElement('div');
    div.className = 'tester-row';
    div.innerHTML = `<input type="text" name="testers[${testerIdx}][name]" placeholder="Full name" required>
        <input type="text" name="testers[${testerIdx}][designation]" placeholder="Designation (optional)">
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:none;color:#ef4444;cursor:pointer;font-size:18px;">✕</button>`;
    c.appendChild(div);
    testerIdx++;
}
</script>
@endpush
