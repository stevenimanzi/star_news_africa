<x-layout title="{{ $author->name }}">
<x-slot name="seo">
<x-seo 
    :author="$author"
    :title="$author->name"
    :description="'Soma inkuru n\'isesengura byanditswe na ' . $author->name . ' kuri Star News Africa.'"
    :url="route('frontend.author', $author->id)"
    :image="$author->avatar ? asset('storage/' . $author->avatar) : null"
/>
</x-slot>
<div class="py-5 bg-light border-bottom">
    <div class="container-xl py-4 text-center">
        @if($author->avatar)
            <img src="{{ asset('storage/' . $author->avatar) }}" class="rounded-circle mb-3 shadow-sm" style="width: 120px; height: 120px; object-fit: cover; border: 4px solid white;">
        @else
            <div class="rounded-circle mb-3 mx-auto shadow-sm d-flex align-items-center justify-content-center bg-white" style="width: 120px; height: 120px; border: 4px solid white;">
                <i class="fa fa-user-circle fa-4x text-muted"></i>
            </div>
        @endif
        
        <h1 class="display-5 fw-bold mb-2">{{ $author->name }}</h1>
        
        @if($author->twitter_handle)
            <div class="mb-3">
                <a href="https://twitter.com/{{ ltrim($author->twitter_handle, '@') }}" target="_blank" class="text-decoration-none text-primary fw-bold">
                    <i class="fab fa-twitter"></i> {{ $author->twitter_handle }}
                </a>
            </div>
        @endif
        
        @if($author->bio)
            <p class="lead text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">{{ $author->bio }}</p>
        @else
            <p class="lead text-muted mx-auto" style="max-width: 600px; font-size: 1.1rem;">Umunyamakuru wa Star News Africa.</p>
        @endif

        <div class="mt-4">
            <span class="badge bg-secondary rounded-pill px-3 py-2"><i class="fa fa-newspaper me-1"></i> Inkuru {{ $articles->total() }} Zasohotse</span>
        </div>
    </div>
</div>

<div class="container-xl py-5 my-4">
    <h3 class="fw-bold mb-4 border-bottom pb-2">Amakuru ya {{ $author->name }}</h3>

    @if($articles->isEmpty())
        <div class="text-center py-5">
            <h4 class="text-muted mb-3">Nta nkuru irasohoka.</h4>
        </div>
    @else
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($articles as $article)
            <div class="col">
                <div class="card h-100 border-0 shadow-sm article-card">
                    <a href="{{ route('frontend.article', $article->slug) }}">
                        <img src="{{ $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : asset('images/logo.png') }}" 
                             class="card-img-top object-fit-cover" 
                             alt="{{ $article->title }}" 
                             loading="lazy"
                             decoding="async"
                             style="height: 260px;"
                             onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                    </a>
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="mb-2">
                            <a href="{{ route('frontend.category', $article->category->slug) }}" class="badge bg-primary-subtle text-primary text-decoration-none px-2 py-1">{{ $article->category->name }}</a>
                        </div>
                        <h5 class="card-title fw-bold mb-3">
                            <a href="{{ route('frontend.article', $article->slug) }}" class="text-dark text-decoration-none">{{ $article->title }}</a>
                        </h5>
                        <p class="card-text text-muted mb-4">{{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}</p>
                        
                        <div class="mt-auto d-flex align-items-center justify-content-between text-muted" style="font-size: 0.85rem;">
                            <span><i class="fa fa-calendar-alt"></i> {{ $article->published_rwanda_time }}</span>
                            <span><i class="fa fa-clock"></i> {{ $article->reading_time }} min</span>
                            <span><i class="fa fa-eye"></i> {{ number_format($article->views) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-5">
            {{ $articles->links() }}
        </div>
    @endif
</div>
</x-layout>
