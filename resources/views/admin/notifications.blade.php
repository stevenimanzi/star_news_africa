@extends('admin.layout')

@section('title', 'System Notifications')

@section('content')
<div class="admin-panel mb-4">
    <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
        <div>
            <h4 class="fw-bold mb-1"><i class="fa fa-bell text-primary me-2"></i>All Notifications</h4>
            <p class="text-muted mb-0">Stay up to date with platform activity.</p>
        </div>
        
        @if(auth()->user()->unreadNotifications->count() > 0)
            <form action="{{ route('admin.notifications.mark-read') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm">
                    <i class="fa fa-check-double me-2"></i> Mark All as Read
                </button>
            </form>
        @endif
    </div>

    <div class="notifications-list">
        @forelse($notifications as $notification)
            <div class="p-4 mb-3 border rounded shadow-sm d-flex justify-content-between align-items-center {{ $notification->read_at === null ? 'bg-primary-subtle border-primary border-start border-4' : 'bg-white' }}">
                <div class="d-flex align-items-center">
                    <div class="bg-white text-primary rounded-circle p-3 me-4 shadow-sm border">
                        <i class="fa fa-info-circle fa-lg"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-1 {{ $notification->read_at === null ? 'text-primary' : 'text-dark' }}">
                            {{ $notification->data['title'] ?? 'System Notification' }}
                        </h5>
                        <p class="mb-1 text-muted">{{ $notification->data['message'] ?? 'You have a new alert.' }}</p>
                        <small class="text-muted fw-bold"><i class="fa fa-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                <div>
                    @if(isset($notification->data['link']))
                        <a href="{{ $notification->data['link'] }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">View Details</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="fa fa-check-circle fa-4x text-success mb-3 opacity-50"></i>
                <h4 class="fw-bold text-muted">You're all caught up!</h4>
                <p class="text-muted">No notifications to display right now.</p>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light border mt-2">Return to Dashboard</a>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
