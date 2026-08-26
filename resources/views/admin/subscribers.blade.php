@extends('admin.layout')

@section('title', 'Newsletter Subscribers')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Newsletter Subscribers</h5>
        <div class="table-search">
            <i class="fa fa-search"></i>
            <input type="text" placeholder="Search emails...">
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Subscribed Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscribers as $sub)
                <tr>
                    <td class="fw-bold">{{ $sub->email }}</td>
                    <td>
                        @if($sub->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Unsubscribed</span>
                        @endif
                    </td>
                    <td>{{ $sub->created_at->format('M d, Y h:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center py-4 text-muted">No subscribers yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $subscribers->links() }}
    </div>
</div>
@endsection
