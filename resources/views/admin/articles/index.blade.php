@extends('admin.layout')

@section('title', 'Manage Articles')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header">
        <h5 class="fw-bold mb-0">Articles List</h5>
        <div class="d-flex gap-2">
            <form id="bulkDeleteForm" action="{{ route('admin.articles.bulk-destroy') }}" method="POST" class="d-none me-2" id="bulkActionBtn" onsubmit="return confirm('Are you sure you want to delete all selected articles?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                    <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                </button>
            </form>
            <div class="table-search">
                <i class="fa fa-search"></i>
                <input type="text" placeholder="Search articles...">
            </div>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm fw-bold px-3">
                <i class="fa fa-plus me-1"></i> Write New
            </a>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Published Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $article->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                    <td>
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="Thumbnail" class="rounded object-fit-cover shadow-sm" width="60" height="40">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 60px; height: 40px; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px;">No Img</div>
                        @endif
                    </td>
                    <td class="fw-bold text-truncate" style="max-width: 250px;">
                        {{ $article->title }}
                        @if($article->is_featured)
                            <i class="fa fa-star text-warning ms-1" title="Featured in Hero Banner"></i>
                        @endif
                    </td>
                    <td><span class="badge-soft-primary">{{ $article->category->name ?? 'None' }}</span></td>
                    <td>
                        <span class="fw-bold">{{ number_format($article->views ?? 0) }}</span>
                        @if($article->views > 1000)
                            <span class="badge bg-danger ms-1" style="font-size: 10px;"><i class="fa fa-fire"></i> Hot</span>
                        @endif
                    </td>
                    <td>
                        @if($article->status === 'published')
                            <span class="text-success fw-bold"><i class="fa fa-check-circle me-1"></i> Published</span>
                        @elseif($article->status === 'pending')
                            <span class="text-info fw-bold"><i class="fa fa-hourglass-half me-1"></i> Pending</span>
                        @elseif($article->status === 'archived')
                            <span class="text-secondary fw-bold"><i class="fa fa-archive me-1"></i> Archived</span>
                        @else
                            <span class="text-warning fw-bold"><i class="fa fa-clock me-1"></i> Draft</span>
                        @endif
                    </td>
                    <td class="text-muted small fw-bold">{{ $article->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('frontend.article', $article->slug ?? 'slug') }}" target="_blank" class="btn btn-sm btn-light border" title="View on Site"><i class="fa fa-external-link-alt text-muted"></i></a>
                            
                            @if($article->status === 'pending' && auth()->user() && auth()->user()->isAdmin())
                                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="title" value="{{ $article->title }}">
                                    <input type="hidden" name="content" value="{{ $article->content }}">
                                    <input type="hidden" name="category_id" value="{{ $article->category_id }}">
                                    <input type="hidden" name="is_published" value="1">
                                    <button type="submit" class="btn btn-sm btn-success border" title="Approve & Publish"><i class="fa fa-check"></i></button>
                                </form>
                            @endif

                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-light border" title="Edit Article"><i class="fa fa-pen text-primary"></i></a>
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Article" onclick="return confirm('Are you sure you want to delete this article?')"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5 text-muted">
                        <div class="mb-3"><i class="fa fa-newspaper fa-3x text-light"></i></div>
                        No articles found. <a href="{{ route('admin.articles.create') }}">Create one now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $articles->links() }}
    </div>
</div>
@endsection
