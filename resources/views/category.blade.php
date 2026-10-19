<x-layout title="{{ $category->name }}">
<x-slot name="seo">
<x-seo 
    :category="$category"
    :title="'Amakuru ya ' . $category->name"
    :description="'Soma amakuru yose agezweho mu cyiciro cya ' . $category->name . ' kuri Star News Africa. Inkuru zizewe, zisesenguye kandi zihuse.'"
    :url="route('frontend.category', $category->slug)"
/>
</x-slot>
<div class="container-xl mt-4">
  <div class="row g-4">

    <!-- ======================== MAIN CONTENT ======================== -->
    <div class="col-xl-8 col-lg-8">

      <!-- ---- ARTICLES GRID ---- -->
      @php
          $catName = trim($category->name);
          $catLower = strtolower($catName);
          $firstChar = substr($catLower, 0, 1);
          $isAmatangazo = str_contains($catLower, 'amatangazo') || str_contains(strtolower($category->slug ?? ''), 'amatangazo');
          
          if ($isAmatangazo) {
              $amakuruMashya = '';
              $amakuruAgezweho = 'Amatangazo agezweho';
          } elseif ($catLower === 'amakuru' || ($category->slug ?? '') === 'amakuru') {
              $amakuruMashya = "Amakuru Mashya";
              $amakuruAgezweho = "Amakuru agezweho";
          } elseif (str_contains($catLower, 'mahanga')) {
              $amakuruMashya = "Amakuru yo mu mahanga";
              $amakuruAgezweho = "Amakuru agezweho mu mahanga";
          } else {
              if (in_array($firstChar, ['a','e','i','o','u'])) {
                  $displayCat = 'mu ' . substr($catLower, 1);
              } else {
                  if (in_array($catLower, ['sport', 'buzima', 'ishuri'])) {
                      $displayCat = 'mu ' . $catLower;
                  } else {
                      $displayCat = 'muri ' . $catLower;
                  }
              }
              $amakuruMashya = "Amakuru Mashya " . $displayCat;
              $amakuruAgezweho = "Amakuru agezweho " . $displayCat;
          }
      @endphp

      @if($isAmatangazo)
        <!-- Category page header without redundant sub-heading -->
        <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom">
          <h1 class="mb-0" style="font-size:1.85rem; font-weight:800; color:#0f172a;">{{ $category->name }}</h1>
          <a href="{{ route('frontend.index') }}" class="section-more"><i class="fa fa-home me-1"></i>Ahabanza</a>
        </div>
      @else
        <!-- Category page header -->
        <div class="mb-4">
          <h1 class="mb-0" style="font-size:1.85rem; font-weight:800; color:#0f172a;">{{ $category->name }}</h1>
        </div>

        <div class="section-header">
          <h2 class="section-title">
            {{ $amakuruMashya }}
          </h2>
          <a href="{{ route('frontend.index') }}" class="section-more"><i class="fa fa-home me-1"></i>Ahabanza</a>
        </div>
      @endif

      @if($articles->isEmpty())
        <div class="text-center py-5 text-muted">
          <i class="fa fa-newspaper fa-3x mb-3 d-block" style="opacity:.3"></i>
          <p>{{ $isAmatangazo ? 'Nta matangazo aboneka muri iki cyiciro.' : 'Nta makuru aboneka muri iyi category.' }}</p>
        </div>
      @else
        <div class="row g-3 mb-4">
          @foreach ($articles as $article)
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
                  <a href="{{ route('frontend.category', $article->category->slug) }}" class="mb-2 d-inline-block text-uppercase fw-bold text-primary text-decoration-none" style="font-size:0.75rem; letter-spacing:0.5px;">{{ $article->category->name }}</a>
                  @endif
                  <h3><a href="{{ route('frontend.article', $article->slug) }}">{{ $article->title }}</a></h3>
                  <p class="article-excerpt">{{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}</p>
                  <div class="article-meta d-flex align-items-center flex-wrap gap-2">
                    <span><i class="fa fa-user"></i> {{ $article->author->name ?? 'Star News' }}</span>
                    <span class="separator">·</span>
                    <span><i class="fa fa-calendar-alt"></i> {{ $article->published_rwanda_time }}</span>
                  </div>
                </div>
              </div>
            </div>
            @if($loop->iteration == 3)
              <div class="col-12 my-2 d-block d-lg-none">
                <x-ad-space position="sidebar-top" />
              </div>
            @elseif($loop->iteration == 6)
              <div class="col-12 my-2 d-block d-lg-none">
                <x-ad-space position="sidebar-bottom" />
              </div>
            @endif
          @endforeach
        </div>

        <!-- Pagination -->
        <div class="w-100 my-4 pb-4">
            {{ $articles->links('pagination::bootstrap-5') }}
        </div>
      @endif

    </div><!-- /main col -->

    <!-- ======================== SIDEBAR ======================== -->
    <div class="col-xl-4 col-lg-4">
      <div class="sidebar">

        <!-- Sidebar Top Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="d-none d-lg-block">
          <x-ad-space position="sidebar-top" />
        </div>

        <!-- Trending widget -->
        <div class="widget mt-4">
          <div class="widget-header">
            {{ $amakuruAgezweho }}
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
                      </small>
                    </div>
                  </div>
                @endforeach
            @else
                <p class="text-muted small">{{ $isAmatangazo ? 'Nta matangazo ahari.' : 'Nta makuru ahari.' }}</p>
            @endif
          </div>
        </div>

        <!-- Sidebar Bottom Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="mt-4 d-none d-lg-block">
          <x-ad-space position="sidebar-bottom" />
        </div>

      </div>
    </div><!-- /sidebar col -->

  </div>
</div>
</x-layout>

