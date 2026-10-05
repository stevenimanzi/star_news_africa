@extends('admin.layout')

@section('title', 'Manage Articles')

@section('content')
<div class="admin-panel">
    <div class="admin-panel-header flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-3">
        <div>
            <h5 class="fw-bold mb-1">
                {{ $isAdmin ? 'Articles Editorial Desk' : 'My Articles' }}
            </h5>
            <small class="text-muted">
                {{ $isAdmin ? 'Chief Editor view: Manage, review, and approve platform publications.' : 'Journalist view: Compose and submit your articles for Chief Editor approval.' }}
            </small>
        </div>

        <div class="d-flex align-items-center gap-2 flex-grow-1 flex-sm-grow-0 justify-content-between justify-content-sm-end w-100 w-sm-auto">
            <form id="bulkDeleteForm" action="{{ route('admin.articles.bulk-destroy') }}" method="POST" class="d-none me-2" onsubmit="return confirm('Are you sure you want to delete all selected articles?')">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm fw-bold px-3">
                    <i class="fa fa-trash me-1"></i> Delete Selected (<span id="bulkDeleteCount">0</span>)
                </button>
            </form>

            <form action="{{ route('admin.articles.index') }}" method="GET" class="table-search m-0 flex-grow-1" style="min-width: 0;">
                <i class="fa fa-search"></i>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search articles...">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
            </form>

            <a href="{{ route('admin.articles.create') }}" class="btn btn-primary btn-sm fw-bold px-3 text-nowrap">
                <i class="fa fa-plus me-1"></i> Write New
            </a>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="d-flex border-bottom px-2 px-sm-3 pt-2 bg-light gap-2 overflow-x-auto flex-nowrap flex-sm-wrap" style="-webkit-overflow-scrolling: touch;">
        <a href="{{ route('admin.articles.index', request()->only('q')) }}" 
           class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-light border' }} fw-bold mb-2 text-nowrap">
            All ({{ $totalCount }})
        </a>
        <a href="{{ route('admin.articles.index', array_merge(request()->only('q'), ['status' => 'pending'])) }}" 
           class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning text-dark' : 'btn-light border' }} fw-bold mb-2 position-relative text-nowrap">
            <i class="fa fa-hourglass-half me-1"></i> Pending Review
            @if($pendingCount > 0)
                <span class="badge bg-danger ms-1">{{ $pendingCount }}</span>
            @else
                <span class="badge bg-secondary ms-1">0</span>
            @endif
        </a>
        <a href="{{ route('admin.articles.index', array_merge(request()->only('q'), ['status' => 'published'])) }}" 
           class="btn btn-sm {{ request('status') === 'published' ? 'btn-success' : 'btn-light border' }} fw-bold mb-2 text-nowrap">
            <i class="fa fa-check-circle me-1"></i> Published ({{ $publishedCount }})
        </a>
        <a href="{{ route('admin.articles.index', array_merge(request()->only('q'), ['status' => 'draft'])) }}" 
           class="btn btn-sm {{ request('status') === 'draft' ? 'btn-secondary text-white' : 'btn-light border' }} fw-bold mb-2 text-nowrap">
            <i class="fa fa-clock me-1"></i> Drafts ({{ $draftCount }})
        </a>
    </div>

    @if($isAdmin && $pendingCount > 0 && !request('status'))
    <div class="alert alert-warning m-2 m-sm-3 mb-0 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 p-3 border-0 shadow-sm" style="border-radius: 8px;">
        <div>
            <i class="fa fa-exclamation-triangle me-2 fs-5"></i>
            <strong>Chief Editor Attention:</strong> There {{ $pendingCount == 1 ? 'is' : 'are' }} <strong>{{ $pendingCount }}</strong> journalist {{ $pendingCount == 1 ? 'article' : 'articles' }} waiting for your approval before publishing.
        </div>
        <a href="{{ route('admin.articles.index', ['status' => 'pending']) }}" class="btn btn-warning btn-sm fw-bold text-nowrap">
            Review Pending Articles
        </a>
    </div>
    @endif

    @if(!$isAdmin)
    <div class="alert alert-info m-3 mb-0 p-2 px-3 small border-0" style="border-radius: 8px;">
        <i class="fa fa-shield-alt me-1"></i> <strong>Journalist Policy:</strong> You only see your personal articles. Any article submitted goes to the Chief Editor for review and publication.
    </div>
    @endif
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th width="40"><input type="checkbox" id="selectAll" class="form-check-input"></th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    @if($isAdmin)
                    <th>Author / Journalist</th>
                    @endif
                    <th>Views</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $article)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{ $article->id }}" class="form-check-input row-checkbox" form="bulkDeleteForm"></td>
                    <td>
                        @if($article->featured_image)
                            <img src="{{ str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image) }}" 
                                 alt="Thumbnail" 
                                 class="rounded object-fit-cover shadow-sm" 
                                 width="60" 
                                 height="40" 
                                 onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'bg-light rounded d-flex align-items-center justify-content-center text-muted border\' style=\'width: 60px; height: 40px;\'><i class=\'fa fa-image text-secondary\'></i></div>';">
                        @else
                            <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border" style="width: 60px; height: 40px;">
                                <i class="fa fa-image text-secondary opacity-75"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-bold" style="max-width: 250px;">
                        <span class="text-truncate d-inline-block" style="max-width: 230px;" title="{{ $article->title }}">
                            {{ $article->title }}
                        </span>
                        @if($article->is_featured)
                            <i class="fa fa-star text-warning ms-1" title="Hero Banner Featured"></i>
                        @endif
                        @if($article->is_breaking)
                            <i class="fa fa-bolt text-danger ms-1" title="Breaking News"></i>
                        @endif
                    </td>
                    <td><span class="badge-soft-primary">{{ $article->category->name ?? 'General' }}</span></td>
                    
                    @if($isAdmin)
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-dark border">
                                <i class="fa fa-user-pen me-1 text-primary"></i>
                                {{ $article->author->name ?? 'Unknown' }}
                            </span>
                        </div>
                    </td>
                    @endif

                    <td>
                        <span class="fw-bold">{{ number_format($article->views ?? 0) }}</span>
                    </td>
                    <td>
                        @if($article->status === 'published')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa fa-check-circle me-1"></i> Published</span>
                        @elseif($article->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="fa fa-hourglass-half me-1"></i> Pending Review</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa fa-clock me-1"></i> Draft</span>
                        @endif
                    </td>
                    <td class="text-muted small fw-bold">
                        {{ $article->published_at ? $article->published_at->format('M d, Y') : $article->created_at->format('M d, Y') }}
                    </td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-1 align-items-center">
                            {{-- Public preview --}}
                            @if($article->status === 'published')
                                <a href="{{ route('frontend.article', $article->slug ?? 'slug') }}" target="_blank" class="btn btn-sm btn-light border" title="View live on website"><i class="fa fa-external-link-alt text-muted"></i></a>
                            @endif
                            
                            {{-- Chief Editor Quick Approval & Rejection --}}
                            @if($isAdmin && $article->status === 'pending')
                                <form action="{{ route('admin.articles.approve', $article->id) }}" method="POST" class="m-0" onsubmit="return confirm('Approve and publish this article live to the website?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success border fw-bold" title="Chief Editor: Approve & Publish">
                                        <i class="fa fa-check me-1"></i> Approve
                                    </button>
                                </form>
                                <form action="{{ route('admin.articles.reject', $article->id) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Return to Draft">
                                        <i class="fa fa-undo"></i>
                                    </button>
                                </form>
                            @endif

                            {{-- Edit Article --}}
                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-light border" title="Edit Article"><i class="fa fa-pen text-primary"></i></a>
                            
                            {{-- Delete Article --}}
                            <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="m-0" onsubmit="return confirm('Are you sure you want to delete this article?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete Article"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 9 : 8 }}" class="text-center py-5 text-muted">
                        <i class="fa fa-newspaper fa-3x mb-3 text-secondary opacity-50 d-block"></i>
                        <p class="mb-2 fw-semibold">No articles found.</p>
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary">Create Your First Article</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($articles->hasPages())
    <div class="p-3 border-top d-flex justify-content-end">
        {{ $articles->links() }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        const bulkDeleteForm = document.getElementById('bulkDeleteForm');
        const bulkDeleteCount = document.getElementById('bulkDeleteCount');

        function updateBulk() {
            const checked = document.querySelectorAll('.row-checkbox:checked');
            bulkDeleteCount.textContent = checked.length;
            if (checked.length > 0) {
                bulkDeleteForm.classList.remove('d-none');
            } else {
                bulkDeleteForm.classList.add('d-none');
            }
        }

        if (selectAll) {
            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = selectAll.checked);
                updateBulk();
            });
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateBulk);
        });
    });
</script>
@endsection
