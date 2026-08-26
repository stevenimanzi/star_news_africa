@extends('admin.layout')

@section('title', 'Add User')

@section('content')
<div class="row">
    <div class="col-md-6 mx-auto">
        <div class="admin-panel">
            <div class="admin-panel-header">
                <h5 class="fw-bold mb-0">Add New User</h5>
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
            
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control" required minlength="8">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Platform Role</label>
                    <select name="role" class="form-select">
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>Standard User</option>
                        <option value="author" {{ old('role') === 'author' ? 'selected' : '' }}>Journalist / Author</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Platform Admin</option>
                    </select>
                    <small class="text-muted mt-1 d-block">Admins have full access. Journalists can only write/edit their own articles.</small>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2"><i class="fa fa-user-plus me-2"></i> Create User</button>
            </form>
        </div>
    </div>
</div>
@endsection
