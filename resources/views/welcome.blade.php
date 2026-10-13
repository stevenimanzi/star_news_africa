<x-layout title="Star News Africa">
<x-slot name="seo">
<x-seo 
    title="Star News Africa - Amakuru Agezweho mu Rwanda no muri Afurika"
    description="Star News Africa ni urubuga rwigenga rutangaza amakuru yizewe, asesenguye kandi yihuse yo mu Rwanda, muri Afurika no ku Isi yose. Politiki, Ubukungu, Imikino n'Ikoranabuhanga."
    url="https://starnewsafrica.com/"
/>
</x-slot>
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

      <!-- ---- BENTO BOX HERO SECTION ---- -->
      <div class="row g-3 mb-4">
        <!-- Main Bento Featured -->
        <div class="col-lg-8">
          @if(isset($heroArticle))
          <div class="bento-hero-card position-relative rounded-4 overflow-hidden shadow-sm h-100" style="min-height: 420px; display: block;">
            <a href="{{ route('frontend.article', $heroArticle->slug) }}" class="d-block w-100 h-100 text-decoration-none">
              <img src="{{ $heroArticle->featured_image ? (str_starts_with($heroArticle->featured_image, 'http') ? $heroArticle->featured_image : asset('storage/' . $heroArticle->featured_image)) : asset('images/logo.png') }}" 
                   alt="{{ $heroArticle->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="eager" fetchpriority="high" decoding="async">
              <div class="bento-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 20%, rgba(0,0,0,0.85) 90%);"></div>
              <div class="bento-content position-absolute bottom-0 start-0 p-4 w-100">
                <div class="mb-2">
                  <span class="badge px-3 py-2 text-uppercase fw-bold" style="background:{{ $heroArticle->category->color ?? '#10b981' }}; font-size: 0.75rem; letter-spacing: 0.5px;">{{ $heroArticle->category->name ?? 'Amakuru' }}</span>
                  @if($heroArticle->is_breaking)
                    <span class="badge bg-danger px-3 py-2 text-uppercase fw-bold ms-2" style="font-size: 0.75rem;"><i class="fa fa-bolt me-1"></i>Agezweho</span>
                  @endif
                </div>
                <h2 class="text-white fw-bold mb-2" style="font-size: clamp(1.5rem, 3vw, 2.2rem); line-height: 1.25; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">{{ $heroArticle->title }}</h2>
                <div class="d-none d-md-block text-light opacity-75 mb-3" style="font-size: 1rem; line-height: 1.5; text-shadow: 0 1px 2px rgba(0,0,0,0.5);">
                  {{ \Illuminate\Support\Str::limit($heroArticle->excerpt ?? strip_tags($heroArticle->content), 120) }}
                </div>
                <div class="text-white-50 small d-flex gap-3 align-items-center" style="font-size: 0.85rem;">
                  <span><i class="fa fa-user me-1"></i>{{ $heroArticle->author->name ?? 'Star News' }}</span>
                  <span><i class="fa fa-calendar-alt me-1"></i>{{ $heroArticle->published_rwanda_time }}</span>
                  <span><i class="fa fa-book-open me-1"></i>{{ $heroArticle->reading_time }} min</span>
                </div>
              </div>
            </a>
          </div>
          @endif
        </div>
        
        <!-- Side Bento Secondary -->
        <div class="col-lg-4 d-flex flex-column gap-3">
          @if(isset($latestArticles) && $latestArticles->count() >= 2)
            @foreach($latestArticles->take(2) as $bentoArticle)
            <div class="bento-secondary-card position-relative rounded-4 overflow-hidden shadow-sm flex-fill" style="min-height: 200px; display: block;">
              <a href="{{ route('frontend.article', $bentoArticle->slug) }}" class="d-block w-100 h-100 text-decoration-none">
                <img src="{{ $bentoArticle->featured_image ? (str_starts_with($bentoArticle->featured_image, 'http') ? $bentoArticle->featured_image : asset('storage/' . $bentoArticle->featured_image)) : asset('images/logo.png') }}" 
                     alt="{{ $bentoArticle->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy" decoding="async"
                     onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                <div class="bento-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 10%, rgba(0,0,0,0.85) 90%);"></div>
                <div class="bento-content position-absolute bottom-0 start-0 p-3 w-100">
                  <span class="badge px-2 py-1 mb-2 text-uppercase fw-bold" style="background:{{ $bentoArticle->category->color ?? '#10b981' }}; font-size: 0.65rem;">{{ $bentoArticle->category->name ?? 'Amakuru' }}</span>
                  <h3 class="text-white fw-bold mb-1" style="font-size: 1.1rem; line-height: 1.35; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">{{ $bentoArticle->title }}</h3>
                  <div class="text-white-50 small d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                    <span><i class="fa fa-user me-1"></i>{{ $bentoArticle->author->name ?? 'Star News' }}</span>
                    <span>&bull;</span>
                    <span><i class="fa fa-calendar-alt me-1"></i>{{ $bentoArticle->published_rwanda_time }}</span>
                    <span>&bull;</span>
                    <span><i class="fa fa-clock me-1"></i>{{ $bentoArticle->reading_time }} min</span>
                  </div>
                </div>
              </a>
            </div>
            @endforeach
          @endif
        </div>
      </div>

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
                         decoding="async"
                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'400\' height=\'225\' fill=\'%23f1f5f9\'><rect width=\'400\' height=\'225\'/><circle cx=\'200\' cy=\'100\' r=\'28\' fill=\'%23cbd5e1\'/><path d=\'M185 100 h30 M200 85 v30\' stroke=\'white\' stroke-width=\'3\'/><text x=\'200\' y=\'155\' font-family=\'sans-serif\' font-size=\'13\' font-weight=\'bold\' fill=\'%2394a3b8\' text-anchor=\'middle\'>Star News Africa</text></svg>';">
                  </a>
                </div>
                <div class="article-card-body">
                  @if($article->category)
                  <a href="{{ route('frontend.category', $article->category->slug) }}" class="mb-2 d-inline-block text-uppercase" style="color:{{ $article->category->color }}; font-size:0.75rem; font-weight:800; letter-spacing:0.5px; text-decoration:none;">/ {{ $article->category->name }}</a>
                  @endif
                  <h3><a href="{{ route('frontend.article', $article->slug) }}">{{ $article->title }}</a></h3>
                  <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}</p>
                  <div class="article-meta d-flex align-items-center flex-wrap gap-2">
                    <span><i class="fa fa-user"></i> {{ $article->author->name ?? 'Star News' }}</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-calendar-alt"></i> {{ $article->published_rwanda_time }}</span>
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
                    <div class="flex-1 min-w-0">
                      <div class="article-list-img mb-1" style="width:100%;height:200px;">
                        <a href="{{ route('frontend.article', $tr->slug) }}">
                          <img src="{{ $tr->featured_image ? (str_starts_with($tr->featured_image, 'http') ? $tr->featured_image : asset('storage/' . $tr->featured_image)) : asset('images/logo.png') }}" alt="{{ $tr->title }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:4px;" onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                        </a>
                      </div>
                      <h6 style="font-size:.8rem;font-weight:700;margin:0 0 3px;line-height:1.35;">
                        <a href="{{ route('frontend.article', $tr->slug) }}" class="text-dark">{{ $tr->title }}</a>
                      </h6>
                      <small class="text-muted d-flex align-items-center flex-wrap gap-2" style="font-size: 0.75rem;">
                        <span><i class="fa fa-user me-1"></i>{{ $tr->author->name ?? 'Star News' }}</span>
                        <span>&bull;</span>
                        <span>{{ $tr->published_rwanda_time }}</span>
                        <span>&bull;</span>
                        <span>{{ $tr->reading_time }} min</span>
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

