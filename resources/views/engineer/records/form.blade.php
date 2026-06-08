@extends('layouts.app')
@section('title', isset($record) ? 'Edit Test Record' : 'New Test Record')
@section('page-title', isset($record) ? 'Edit test record' : 'New test record')
@section('page-subtitle', isset($record) ? 'Update test details and result' : 'Submit a new product test record')
@section('content')
<div style="max-width:700px">
  <div class="form-card">
    <form method="POST" action="{{ isset($record) ? route('engineer.records.update', $record->id) : route('engineer.records.store') }}">
      @csrf
      @if(isset($record)) @method('PUT') @endif

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Product</label>
          <select class="form-control" name="product_id" required>
            <option value="">Select product</option>
            @foreach($products as $p)
              <option value="{{ $p->id }}" {{ old('product_id', $record->product_id ?? '') == $p->id ? 'selected' : '' }}>
                {{ $p->name }} {{ $p->product_code ? '('.$p->product_code.')' : '' }}
              </option>
            @endforeach
          </select>
          @error('product_id')<div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
        </div>
        <div class="form-group">
          <label class="form-label">Testing type</label>
          <select class="form-control" name="testing_type_id" required>
            <option value="">Select type</option>
            @foreach($testingTypes as $t)
              <option value="{{ $t->id }}" {{ old('testing_type_id', $record->testing_type_id ?? '') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
            @endforeach
          </select>
          @error('testing_type_id')<div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Tester name(s)</label>
        <input class="form-control" type="text" name="tester_name" value="{{ old('tester_name', $record->tester_name ?? '') }}" placeholder="Name(s) of person(s) who conducted the test">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Result</label>
          <select class="form-control" name="result" required>
            <option value="pending" {{ old('result', $record->result ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="pass" {{ old('result', $record->result ?? '') == 'pass' ? 'selected' : '' }}>Pass</option>
            <option value="fail" {{ old('result', $record->result ?? '') == 'fail' ? 'selected' : '' }}>Fail</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-control" name="status" required>
            @foreach(['manufactured','in_testing','passed_internal','failed','re_manufacturing'] as $s)
              <option value="{{ $s }}" {{ old('status', $record->status ?? 'manufactured') == $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Test date</label>
        <input class="form-control" type="date" name="test_date" value="{{ old('test_date', isset($record) ? $record->test_date?->format('Y-m-d') : date('Y-m-d')) }}" required>
      </div>

      <div class="form-group">
        <label class="form-label">Testing criteria</label>
        <textarea class="form-control" name="testing_criteria" rows="3" placeholder="Describe the criteria/standards used for this test...">{{ old('testing_criteria', $record->testing_criteria ?? '') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Expected output</label>
        <textarea class="form-control" name="expected_output" rows="3" placeholder="What was the expected output/result for this test...">{{ old('expected_output', $record->expected_output ?? '') }}</textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Remarks / observations</label>
        <textarea class="form-control" name="notes" rows="3" placeholder="Any additional remarks or observations...">{{ old('notes', $record->notes ?? '') }}</textarea>
      </div>

      <div style="display:flex;gap:12px;margin-top:8px">
        <button type="submit" class="btn btn-primary">{{ isset($record) ? 'Update record' : 'Submit record' }}</button>
        <a href="{{ route('engineer.records') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
