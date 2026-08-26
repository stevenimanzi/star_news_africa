@extends('admin.layout')

@section('title', 'Manage Comments')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Reader Comments</h5>
        <div class="d-flex gap-2">
            <form id="bulkDeleteForm" action="{{ route('admin.comments.bulk-destroy') }}" method="POST" class="d-none me-2" id="bulkActionBtn" onsubmit="return confirm('Are you sure you want to delete all selected comments?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                    <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                </button>
            </form>
            <div class="table-search">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Search comments...">
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    <th>Author</th>
                    <th>Comment</th>
                    <th>Article</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $comment->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                    <td>
                        <div class="fw-bold">{{ $comment->author_name ?? 'Anonymous' }}</div>
                        <div class="text-muted small">{{ $comment->author_email }}</div>
                    </td>
                    <td style="max-width: 300px;">
                        <div class="text-truncate">{{ $comment->content }}</div>
                        <div class="text-muted small">{{ $comment->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="text-truncate" style="max-width: 200px;">
                        @if($comment->article)
                            <a href="{{ route('frontend.article', $comment->article->slug) }}" target="_blank" class="text-decoration-none">{{ $comment->article->title }}</a>
                        @else
                            <span class="text-muted">Deleted Article</span>
                        @endif
                    </td>
                    <td>
                        @if($comment->is_approved)
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            @if(!$comment->is_approved)
                                <form action="{{ route('admin.comments.update', $comment->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn btn-sm btn-success text-white"><i class="fa fa-check"></i></button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" onclick="return confirm('Delete this comment?')"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        No comments found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $comments->links() }}
    </div>
</div>
@endsection
