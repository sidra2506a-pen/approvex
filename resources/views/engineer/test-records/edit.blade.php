@extends('layouts.app')
@section('title','Edit Test Record')
@section('page-title','Edit Test Record')
@section('page-subtitle','Update test results and remarks')
@section('content')
<div class="card" style="max-width:760px;">
    <div class="card-header">
        <span class="card-title">Edit: <span style="color:var(--accent);font-family:monospace">{{ $testRecord->test_id }}</span></span>
        {!! $testRecord->result_badge !!}
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>
        @endif
        <form method="POST" action="{{ route('engineer.test-records.update', $testRecord) }}">
            @csrf @method('PUT')
            <div style="background:var(--bg-card2);border-radius:8px;padding:14px;margin-bottom:20px;border:1px solid var(--border);">
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px;">RECORD INFO (read-only)</div>
                <div class="detail-grid">
                    <div><span style="color:var(--text-muted);font-size:12px;">Product ID:</span> <span style="color:var(--accent);font-family:monospace">{{ $testRecord->product->product_id }}</span></div>
                    <div><span style="color:var(--text-muted);font-size:12px;">Test Type:</span> {{ $testRecord->testType->name }}</div>
                    <div><span style="color:var(--text-muted);font-size:12px;">Test Date:</span> {{ $testRecord->test_date->format('d M Y') }}</div>
                    <div><span style="color:var(--text-muted);font-size:12px;">Roll #:</span> {{ $testRecord->roll_number }}</div>
                </div>
            </div>
            <div class="form-group">
                <label>Testing Criteria</label>
                <textarea name="testing_criteria" rows="3" required>{{ old('testing_criteria', $testRecord->testing_criteria) }}</textarea>
            </div>
            <div class="form-row">
                <div class="form-group"><label>Expected Output</label><textarea name="expected_output" rows="3" required>{{ old('expected_output', $testRecord->expected_output) }}</textarea></div>
                <div class="form-group"><label>Actual Output</label><textarea name="actual_output" rows="3" required>{{ old('actual_output', $testRecord->actual_output) }}</textarea></div>
            </div>
            <div class="form-group"><label>Remarks</label><textarea name="remarks" rows="2">{{ old('remarks', $testRecord->remarks) }}</textarea></div>
            <div class="form-group">
                <label>Result</label>
                <select name="result" required>
                    <option value="pending" {{ old('result',$testRecord->result)=='pending'?'selected':'' }}>Pending</option>
                    <option value="pass"    {{ old('result',$testRecord->result)=='pass'?'selected':'' }}>Pass</option>
                    <option value="fail"    {{ old('result',$testRecord->result)=='fail'?'selected':'' }}>Fail</option>
                </select>
            </div>
            <div style="display:flex;gap:10px;justify-content:flex-end;padding-top:8px;border-top:1px solid var(--border);">
                <a href="{{ route('engineer.test-records.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">💾 Update Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
