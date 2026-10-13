<x-layout :title="$query ? $query . ' - Shakisha' : 'Shakisha'">
<x-slot name="seo">
<x-seo 
    :title="$query ? 'Ibisubizo bya: ' . $query : 'Shakisha amakuru'"
    description="Shakisha amakuru, inkuru n'isesengura muri Star News Africa."
    :url="route('frontend.search')"
    :noindex="true"
/>
</x-slot>

<div class="py-5 border-bottom">
    <div class="container-xl py-4 text-center">
        <h1 class="display-5 fw-bold mb-2" style="letter-spacing: -1px;">
            @if($query)
                Ibisubizo bya "<span class="text-primary">{{ $query }}</span>"
            @else
                Shakisha muri Star News Africa
            @endif
        </h1>
        @if($query)
        <p class="lead mb-0 text-muted">
            {{ $articles->total() }} {{ $articles->total() === 1 ? 'inkuru yabonetse' : 'inkuru zabonetse' }}
        </p>
        @endif

        <div class="nav-search-wrap nav-search-light mx-auto mt-4" style="max-width: 520px;">
            <form class="nav-search" role="search" action="{{ route('frontend.search') }}" method="GET">
                <i class="fa fa-search nav-search-icon"></i>
                <input type="text" name="q" class="nav-search-input" placeholder="Shakisha amakuru, ibiganiro..." value="{{ $query }}" autofocus>
                <button type="submit" class="nav-search-submit" aria-label="Shakisha"><i class="fa fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
</div>

<div class="container-xl py-5">
    @if(!$query)
        <div class="text-center py-5">
            <i class="fa fa-search fa-4x text-light mb-4 d-block"></i>
            <p class="text-muted">Andika ijambo hejuru kugira ngo ushakishe amakuru, ibiganiro n'ibindi muri urubuga.</p>
        </div>
    @else
        @if($categories->isNotEmpty())
        <div class="mb-5">
            <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size: .8rem; letter-spacing: .5px;">Ibyiciro</h6>
            <div class="d-flex flex-wrap gap-2">
                @foreach($categories as $category)
                <a href="{{ route('frontend.category', $category->slug) }}" class="category-badge" style="background:{{ $category->color }}">
                    {{ $category->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        @if($articles->isEmpty())
        <div class="text-center py-5">
            <i class="fa fa-newspaper fa-4x text-light mb-4 d-block"></i>
            <h4 class="text-muted mb-3">Nta nkuru yabonetse ijyanye na "{{ $query }}".</h4>
            <p class="text-muted">Gerageza ijambo rindi cyangwa usuzume imyandikire.</p>
            <a href="{{ url('/') }}" class="btn btn-primary rounded-pill px-4 mt-3">Subira Ahabanza</a>
        </div>
        @else
        <h6 class="fw-bold text-muted text-uppercase mb-3" style="font-size: .8rem; letter-spacing: .5px;">Inkuru</h6>
        <div class="row g-3 mb-4">
            @foreach($articles as $article)
            <div class="col-md-6 col-lg-4">
              <div class="article-card">
                <div class="article-card-img">
                  <a href="{{ route('frontend.article', $article->slug) }}">
                    <img src="{{ $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : asset('images/logo.png') }}" 
                         alt="{{ $article->title }}" 
                         loading="lazy" 
                         decoding="async"
                         onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                  </a>
                </div>
                <div class="article-card-body">
                  @if($article->category)
                  <a href="{{ route('frontend.category', $article->category->slug) }}" class="mb-2 d-inline-block text-uppercase" style="color:{{ $article->category->color }}; font-size:0.75rem; font-weight:800; letter-spacing:0.5px; text-decoration:none;">/ {{ $article->category->name }}</a>
                  @endif
                  <h3><a href="{{ route('frontend.article', $article->slug) }}">{{ $article->title }}</a></h3>
                  <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}</p>
                  <div class="article-meta d-flex align-items-center flex-wrap gap-2">
                    <span><i class="fa fa-calendar-alt"></i> {{ $article->published_rwanda_time }}</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-clock"></i> {{ $article->reading_time }} min</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-eye"></i> {{ number_format($article->views) }}</span>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
        </div>
        <div class="d-flex justify-content-center mb-5">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
        @endif
    @endif
</div>

</x-layout>

