<x-layout title="Ikaze">
@if(isset($heroArticle))
    @php
        $heroImgSrc = $heroArticle->featured_image ? (str_starts_with($heroArticle->featured_image, 'http') ? $heroArticle->featured_image : asset('storage/' . $heroArticle->featured_image)) : null;
    @endphp
    @if($heroImgSrc)
        @push('head')
            <link rel="preload" as="image" href="{{ $heroImgSrc }}">
        @endpush
    @endif
@endif
<div class="container-xl mt-4">
  <div class="row g-4">

    <!-- ======================== MAIN CONTENT ======================== -->
    <div class="col-xl-8 col-lg-8">

      <!-- ---- HERO ARTICLE ---- -->
      @if(isset($heroArticle))
      <div class="hero-article mb-4">
        <a href="{{ route('frontend.article', $heroArticle->slug) }}">
          <img src="{{ $heroArticle->featured_image ? (str_starts_with($heroArticle->featured_image, 'http') ? $heroArticle->featured_image : asset('storage/' . $heroArticle->featured_image)) : 'data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'450\' fill=\'%231e293b\'><rect width=\'800\' height=\'450\'/><circle cx=\'400\' cy=\'200\' r=\'40\' fill=\'%233b82f6\'/><path d=\'M380 200 h40 M400 180 v40\' stroke=\'white\' stroke-width=\'4\'/></svg>' }}" 
               alt="{{ $heroArticle->title }}" 
               loading="eager" fetchpriority="high"
               onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'800\' height=\'450\' fill=\'%231e293b\'><rect width=\'800\' height=\'450\'/><circle cx=\'400\' cy=\'200\' r=\'40\' fill=\'%233b82f6\'/><path d=\'M380 200 h40 M400 180 v40\' stroke=\'white\' stroke-width=\'4\'/></svg>';">
          <div class="hero-overlay"></div>
          <div class="hero-body">
            <span class="category-badge" style="background:{{ $heroArticle->category->color ?? '#10b981' }}">{{ $heroArticle->category->name ?? 'Amakuru' }}</span>
            @if($heroArticle->is_breaking)
              <span class="badge-breaking ms-2">Amakuru Agezweho</span>
            @endif
            <h2>{{ $heroArticle->title }}</h2>
            <div class="hero-meta">
              <span><i class="fa fa-user me-1"></i>{{ $heroArticle->author->name ?? 'Star News' }}</span>
              <span><i class="fa fa-calendar-alt me-1"></i>{{ $heroArticle->published_at ? $heroArticle->published_at->format('d/m/Y') : $heroArticle->created_at->format('d/m/Y') }}</span>
              <span><i class="fa fa-eye me-1"></i>{{ number_format($heroArticle->views) }}</span>
            </div>
          </div>
        </a>
      </div>
      @endif

      <!-- ---- TOP BANNER AD ---- -->
      <div class="mb-3">
        <x-ad-space position="mid-article" />
      </div>

      <!-- ---- ARTICLES GRID ---- -->
      <div class="section-header">
        <h2 class="section-title">
          <i class="fa fa-newspaper cat-icon"></i> Amakuru Mashya
        </h2>
      </div>

      <div class="row g-3 mb-4">
        @if(isset($latestArticles) && $latestArticles->count() > 0)
          @foreach ($latestArticles as $article)
            <div class="col-md-6 col-lg-4">
              <div class="article-card">
                <div class="article-card-img">
                  <a href="{{ route('frontend.article', $article->slug) }}">
                    <img src="{{ $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : 'data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'225\' fill=\'%23f1f5f9\'><rect width=\'400\' height=\'225\'/><circle cx=\'200\' cy=\'100\' r=\'28\' fill=\'%23cbd5e1\'/><path d=\'M185 100 h30 M200 85 v30\' stroke=\'white\' stroke-width=\'3\'/><text x=\'200\' y=\'155\' font-family=\'sans-serif\' font-size=\'13\' font-weight=\'bold\' fill=\'%2394a3b8\' text-anchor=\'middle\'>Star News Africa</text></svg>' }}" 
                         alt="{{ $article->title }}" 
                         loading="lazy"
                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'225\' fill=\'%23f1f5f9\'><rect width=\'400\' height=\'225\'/><circle cx=\'200\' cy=\'100\' r=\'28\' fill=\'%23cbd5e1\'/><path d=\'M185 100 h30 M200 85 v30\' stroke=\'white\' stroke-width=\'3\'/><text x=\'200\' y=\'155\' font-family=\'sans-serif\' font-size=\'13\' font-weight=\'bold\' fill=\'%2394a3b8\' text-anchor=\'middle\'>Star News Africa</text></svg>';">
                  </a>
                </div>
                <div class="article-card-body">
                  @if($article->category)
                  <a href="{{ route('frontend.category', $article->category->slug) }}" class="category-badge mb-2 d-inline-block" style="background:{{ $article->category->color }}; color:#fff; font-size:0.7rem; font-weight:700; padding:4px 10px; border-radius:4px; text-transform:uppercase; letter-spacing:0.5px; text-decoration:none; box-shadow:0 2px 4px rgba(0,0,0,0.1);">{{ $article->category->name }}</a>
                  @endif
                  <h3><a href="{{ route('frontend.article', $article->slug) }}">{{ $article->title }}</a></h3>
                  <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}</p>
                  <div class="article-meta">
                    <span><i class="fa fa-calendar-alt"></i> {{ $article->published_at ? $article->published_at->format('d/m/Y') : $article->created_at->format('d/m/Y') }}</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-eye"></i> {{ number_format($article->views) }}</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-clock"></i> {{ $article->reading_time }} min</span>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
            <p>Nta makuru aboneka.</p>
        @endif
      </div>

    </div><!-- /main col -->

    <!-- ======================== SIDEBAR ======================== -->
    <div class="col-xl-4 col-lg-4">
      <div class="sidebar">

        <!-- Sidebar top ad -->
        <x-ad-space position="sidebar-top" />

        <!-- Trending widget -->
        <div class="widget mt-4">
          <div class="widget-header">
            <i class="fa fa-fire"></i> Amakuru agezweho
          </div>
          <div class="widget-body">
            @if(isset($trendingArticles) && $trendingArticles->count() > 0)
                @foreach ($trendingArticles as $ti => $tr)
                  <div class="d-flex align-items-start gap-3 mb-3 pb-3 {{ $ti < count($trendingArticles)-1 ? 'border-bottom' : '' }}">
                    <div class="trending-num {{ $ti < 3 ? 'top' : '' }}">{{ sprintf('%02d', $ti+1) }}</div>
                    <div class="flex-1 min-w-0">
                      <div class="article-list-img mb-1" style="width:100%;height:200px;">
                        <a href="{{ route('frontend.article', $tr->slug) }}">
                          <img src="{{ $tr->featured_image ? (str_starts_with($tr->featured_image, 'http') ? $tr->featured_image : asset('storage/' . $tr->featured_image)) : asset('images/logo.png') }}" alt="{{ $tr->title }}" loading="lazy" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">
                        </a>
                      </div>
                      <h6 style="font-size:.8rem;font-weight:700;margin:0 0 3px;line-height:1.35;">
                        <a href="{{ route('frontend.article', $tr->slug) }}" class="text-dark">{{ $tr->title }}</a>
                      </h6>
                      <small class="text-muted">
                        <i class="fa fa-eye me-1"></i>{{ number_format($tr->views) }}
                      </small>
                    </div>
                  </div>
                @endforeach
            @else
                <p class="text-muted small py-3 mb-0">Nta makuru agezweho ahari.</p>
            @endif
          </div>
        </div>
      </div>
    </div><!-- /sidebar col -->

  </div>
</div>

</x-layout>

