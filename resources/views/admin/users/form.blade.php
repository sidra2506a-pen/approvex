@extends('layouts.app')
@section('title', isset($user) ? 'Edit User' : 'New User')
@section('page-title', isset($user) ? 'Edit user' : 'New user')
@section('page-subtitle', isset($user) ? 'Update user details and role' : 'Create a new user account')
@section('content')
<div style="max-width:560px">
  <div class="form-card">
    <form method="POST" action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}">
      @csrf
      @if(isset($user)) @method('PUT') @endif
      <div class="form-group">
        <label class="form-label">Full name</label>
        <input class="form-control" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required>
        @error('name')<div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
      </div>
      <div class="form-group">
        <label class="form-label">Email address</label>
        <input class="form-control" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email')<div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Role</label>
          <select class="form-control" name="role" required>
            <option value="admin" {{ old('role', $user->role ?? '') === 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="engineer" {{ old('role', $user->role ?? '') === 'engineer' ? 'selected' : '' }}>Engineer</option>
            <option value="manager" {{ old('role', $user->role ?? '') === 'manager' ? 'selected' : '' }}>Manager</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select class="form-control" name="status" required>
            <option value="active" {{ old('status', $user->status ?? '') === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ old('status', $user->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
            <option value="idle" {{ old('status', $user->status ?? '') === 'idle' ? 'selected' : '' }}>Idle</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">{{ isset($user) ? 'New password (leave blank to keep)' : 'Password' }}</label>
        <input class="form-control" type="password" name="password" {{ isset($user) ? '' : 'required' }}>
        @error('password')<div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
      </div>
      <div style="display:flex;gap:12px;margin-top:8px">
        <button type="submit" class="btn btn-primary">{{ isset($user) ? 'Update user' : 'Create user' }}</button>
        <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
@endsection
