@extends('admin.layout')

@section('title', 'Users & Journalists')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
        <h5 class="fw-bold mb-0">Platform Staff & Users</h5>
        <div class="d-flex flex-wrap gap-2 w-100 w-sm-auto justify-content-sm-end">
            <form id="bulkDeleteForm" action="{{ route('admin.users.bulk-destroy') }}" method="POST" class="d-none me-2" id="bulkActionBtn" onsubmit="return confirm('Are you sure you want to delete all selected users?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                    <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                </button>
            </form>
            <div class="table-search flex-grow-1 flex-sm-grow-0">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Search users..." class="w-100">
            </div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm fw-bold px-3 text-nowrap">
                <i class="fa fa-user-plus me-1"></i> Add User
            </a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $user->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar-circle me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1a56db&color=fff" alt="User" class="w-100 h-100">
                            </div>
                            <div>
                                <div class="fw-bold text-dark">{{ $user->name }}</div>
                                <div class="text-muted small">{{ $user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge bg-danger">Chief Editor</span>
                        @elseif($user->role === 'author')
                            <span class="badge bg-primary">Journalist</span>
                        @else
                            <span class="badge bg-secondary">Standard User</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-light border"><i class="fa fa-pen text-primary"></i></a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this user?')" {{ ($user->id === auth()->id() || $user->email === 'imanzilabs@gmail.com') ? 'disabled' : '' }}><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $users->links() }}
    </div>
</div>
@endsection
