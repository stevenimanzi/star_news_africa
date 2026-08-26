@extends('admin.layout')

@section('title', 'Global Search Results')

@section('content')
<div class="admin-panel mb-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h4 class="fw-bold mb-1">Search Results for "{{ $query }}"</h4>
            <p class="text-muted mb-0">Found {{ $articles->count() + $categories->count() + $users->count() }} results across the platform.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light border"><i class="fa fa-arrow-left me-2"></i>Back to Dashboard</a>
    </div>

    <!-- Search Input -->
    <form action="{{ route('admin.search') }}" method="GET" class="mb-5 position-relative">
        <i class="fa fa-search position-absolute text-muted" style="top: 15px; left: 15px;"></i>
        <input type="text" name="q" class="form-control form-control-lg bg-light border-0 ps-5" value="{{ $query }}" placeholder="Search again..." autofocus>
        <button type="submit" class="btn btn-primary position-absolute" style="top: 5px; right: 5px; bottom: 5px;">Search</button>
    </form>

    <div class="row g-4">
        <!-- Articles -->
        <div class="col-md-6">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa fa-newspaper text-primary me-2"></i>Articles ({{ $articles->count() }})</h5>
            @forelse($articles as $article)
                <div class="d-flex align-items-center p-3 mb-2 bg-light rounded border-start border-primary border-4">
                    <div class="me-3">
                        @if($article->featured_image)
                            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="Thumbnail" class="rounded object-fit-cover shadow-sm" width="60" height="40">
                        @else
                            <div class="bg-white rounded d-flex align-items-center justify-content-center text-muted border" style="width: 60px; height: 40px; font-size: 10px;">IMG</div>
                        @endif
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-truncate">{{ $article->title }}</div>
                        <div class="small text-muted">{{ Str::limit(strip_tags($article->content), 60) }}</div>
                    </div>
                    <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-white border ms-2"><i class="fa fa-arrow-right"></i></a>
                </div>
            @empty
                <div class="p-3 text-center text-muted bg-light rounded border border-dashed">No articles found matching "{{ $query }}"</div>
            @endforelse
        </div>

        <!-- Users -->
        <div class="col-md-6">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa fa-users text-primary me-2"></i>Users ({{ $users->count() }})</h5>
            @forelse($users as $user)
                <div class="d-flex align-items-center p-3 mb-2 bg-light rounded border-start border-success border-4">
                    <div class="avatar-circle me-3" style="width: 40px; height: 40px; flex-shrink: 0;">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=1a56db&color=fff" alt="User" class="w-100 h-100">
                    </div>
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold">{{ $user->name }}</div>
                        <div class="small text-muted">{{ $user->email }}</div>
                    </div>
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-white border ms-2"><i class="fa fa-arrow-right"></i></a>
                </div>
            @empty
                <div class="p-3 text-center text-muted bg-light rounded border border-dashed">No users found matching "{{ $query }}"</div>
            @endforelse
        </div>

        <!-- Categories -->
        <div class="col-md-6">
            <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fa fa-folder text-primary me-2"></i>Categories ({{ $categories->count() }})</h5>
            @forelse($categories as $category)
                <div class="d-flex align-items-center p-3 mb-2 bg-light rounded border-start border-warning border-4">
                    <div class="bg-white p-2 rounded text-muted me-3 border"><i class="fa {{ $category->icon ?? 'fa-folder' }}"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $category->name }}</div>
                        <div class="small text-muted">/category/{{ $category->slug }}</div>
                    </div>
                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-white border ms-2"><i class="fa fa-arrow-right"></i></a>
                </div>
            @empty
                <div class="p-3 text-center text-muted bg-light rounded border border-dashed">No categories found matching "{{ $query }}"</div>
            @endforelse
        </div>

    </div>
</div>
@endsection
