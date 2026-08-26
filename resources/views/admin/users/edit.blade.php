@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="admin-panel">
            <div class="admin-panel-header">
                <h5 class="fw-bold mb-0">Edit User</h5>
                <a href="{{ route('admin.users.index') }}" class="btn btn-light btn-sm border">Cancel</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">New Password</label>
                    <input type="password" name="password" class="form-control" minlength="8">
                    <small class="text-muted mt-1 d-block">Leave blank if you do not want to change the password.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Platform Role</label>
                    <select name="role" class="form-select">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>Standard User</option>
                        <option value="author" {{ old('role', $user->role) === 'author' ? 'selected' : '' }}>Journalist / Author</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Platform Admin</option>
                    </select>
                    <small class="text-muted mt-1 d-block">Admins have full access. Journalists can only write/edit their own articles.</small>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-save me-2"></i> Update User</button>
            </form>
        </div>
    </div>
</div>
@endsection
