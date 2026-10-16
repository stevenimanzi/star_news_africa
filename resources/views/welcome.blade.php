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

  <!-- ======================== 1. TOP BENTO HERO SECTION ======================== -->
  <div class="row g-3 mb-4">
    <!-- Main Bento Featured (Strictly Newest Published Article) -->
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
            </div>
          </div>
        </a>
      </div>
      @endif
    </div>
    
    <!-- Side Bento Secondary (Next 2 Latest Articles) -->
    <div class="col-lg-4 d-flex flex-column gap-3">
      @if(isset($sideBentoArticles) && $sideBentoArticles->count() > 0)
        @foreach($sideBentoArticles as $bentoArticle)
        <div class="bento-secondary-card position-relative rounded-4 overflow-hidden shadow-sm flex-fill" style="min-height: 200px; display: block;">
          <a href="{{ route('frontend.article', $bentoArticle->slug) }}" class="d-block w-100 h-100 text-decoration-none">
            <img src="{{ $bentoArticle->featured_image ? (str_starts_with($bentoArticle->featured_image, 'http') ? $bentoArticle->featured_image : asset('storage/' . $bentoArticle->featured_image)) : asset('images/logo.png') }}" 
                 alt="{{ $bentoArticle->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy" decoding="async"
                 onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
            <div class="bento-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 10%, rgba(0,0,0,0.85) 90%);"></div>
            <div class="bento-content position-absolute bottom-0 start-0 p-3 w-100">
              <span class="badge px-2 py-1 mb-2 text-uppercase fw-bold" style="background:{{ $bentoArticle->category->color ?? '#10b981' }}; font-size: 0.65rem;">{{ $bentoArticle->category->name ?? 'Amakuru' }}</span>
              <h3 class="text-white fw-bold mb-1" style="font-size: 1.05rem; line-height: 1.35; text-shadow: 0 1px 3px rgba(0,0,0,0.5);">{{ $bentoArticle->title }}</h3>
              <div class="text-white-50 small d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                <span><i class="fa fa-user me-1"></i>{{ $bentoArticle->author->name ?? 'Star News' }}</span>
                <span>&bull;</span>
                <span>{{ $bentoArticle->published_rwanda_time }}</span>
              </div>
            </div>
          </a>
        </div>
        @endforeach
      @endif
    </div>
  </div>

  <!-- Top Ad Banner -->
  <div class="my-4">
    <x-ad-space position="mid-article" />
  </div>

  <!-- ======================== 2. CNN-INSPIRED EDITORIAL SPOTLIGHT (DARK SHOWCASE) ======================== -->
  @if(isset($spotlightArticles) && $spotlightArticles->count() >= 3)
  <div class="spotlight-section rounded-4 p-4 p-md-5 my-5 text-white shadow-lg" style="background: linear-gradient(145deg, #090d16 0%, #111827 100%); border: 1px solid rgba(255, 255, 255, 0.08);">
    <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-secondary border-opacity-25 flex-wrap gap-2">
      <div class="d-flex align-items-center gap-2">
        <span class="badge bg-danger text-uppercase px-3 py-2 fw-bold" style="letter-spacing: 1px; font-size: 0.75rem;"><i class="fa fa-bolt me-1"></i> Iby'Ingenzi</span>
        <h2 class="text-white fw-bold mb-0" style="font-size: clamp(1.25rem, 2.5vw, 1.75rem); letter-spacing: -0.5px;">Isesengura & Inkuru z'Imvaho</h2>
      </div>
      <a href="{{ route('frontend.category', 'politiki') }}" class="text-decoration-none text-light opacity-75 small fw-semibold hover-opacity">
        Reba byose mu Isesengura <i class="fa fa-arrow-right ms-1"></i>
      </a>
    </div>

    @php
      $spotlightMain = $spotlightArticles->first();
      $spotlightLead = $spotlightArticles->get(1);
      $spotlightList = $spotlightArticles->slice(2, 4);
    @endphp

    <div class="row g-4 align-items-stretch">
      <!-- Left: Big Feature Card (CNN Large Showcase) -->
      <div class="col-lg-7">
        <div class="position-relative rounded-3 overflow-hidden h-100 shadow-sm" style="min-height: 420px; background: #030712;">
          <a href="{{ route('frontend.article', $spotlightMain->slug) }}" class="d-block w-100 h-100 text-decoration-none text-white">
            <img src="{{ $spotlightMain->featured_image ? (str_starts_with($spotlightMain->featured_image, 'http') ? $spotlightMain->featured_image : asset('storage/' . $spotlightMain->featured_image)) : asset('images/logo.png') }}"
                 alt="{{ $spotlightMain->title }}" 
                 class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover" 
                 loading="lazy" decoding="async">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(3,7,18,0.1) 30%, rgba(3,7,18,0.92) 90%);"></div>
            
            <div class="position-absolute bottom-0 start-0 p-4 w-100">
              <!-- Visual Accent Line (CNN Style) -->
              <div style="width: 44px; height: 4px; background: #3b82f6; border-radius: 2px; margin-bottom: 14px;"></div>
              
              <span class="badge px-2 py-1 mb-2 text-uppercase fw-bold" style="background:{{ $spotlightMain->category->color ?? '#3b82f6' }}; font-size: 0.7rem;">
                {{ $spotlightMain->category->name ?? 'Isesengura' }}
              </span>
              <h3 class="text-white fw-bold mb-2" style="font-size: clamp(1.25rem, 2vw, 1.65rem); line-height: 1.3;">
                {{ $spotlightMain->title }}
              </h3>
              <p class="text-light opacity-75 small mb-3 d-none d-sm-block" style="line-height: 1.5;">
                {{ \Illuminate\Support\Str::limit($spotlightMain->excerpt ?? strip_tags($spotlightMain->content), 120) }}
              </p>
              <div class="text-white-50 small d-flex align-items-center gap-3" style="font-size: 0.78rem;">
                <span><i class="fa fa-user me-1"></i>{{ $spotlightMain->author->name ?? 'Star News' }}</span>
                <span>&bull;</span>
                <span><i class="fa fa-calendar-alt me-1"></i>{{ $spotlightMain->published_rwanda_time }}</span>
              </div>
            </div>
          </a>
        </div>
      </div>

      <!-- Right: Curated List Stack (CNN Right Column) -->
      <div class="col-lg-5 d-flex flex-column justify-content-between">
        @if($spotlightLead)
        <!-- Top Editorial Lead Story -->
        <div class="pb-3 mb-3 border-bottom border-secondary border-opacity-25">
          <a href="{{ route('frontend.article', $spotlightLead->slug) }}" class="text-decoration-none text-white d-block">
            <span class="badge bg-primary-subtle text-primary mb-2 text-uppercase fw-bold px-2 py-1" style="font-size: 0.65rem;">
              {{ $spotlightLead->category->name ?? 'Amakuru' }}
            </span>
            <h4 class="fw-bold mb-2 text-white hover-primary" style="font-size: 1.15rem; line-height: 1.35; transition: color 0.2s;">
              {{ $spotlightLead->title }}
            </h4>
            <p class="text-white-50 small mb-2" style="font-size: 0.82rem; line-height: 1.45;">
              {{ \Illuminate\Support\Str::limit($spotlightLead->excerpt ?? strip_tags($spotlightLead->content), 90) }}
            </p>
            <small class="text-white-50" style="font-size: 0.75rem;">
              <i class="fa fa-calendar-alt me-1"></i>{{ $spotlightLead->published_rwanda_time }}
            </small>
          </a>
        </div>
        @endif

        <!-- 4 Stacked News Rows with Thumbnails -->
        <div class="d-flex flex-column gap-3">
          @foreach($spotlightList as $sItem)
          <div class="d-flex align-items-center gap-3 pb-2 {{ !$loop->last ? 'border-bottom border-secondary border-opacity-25' : '' }}">
            <div class="flex-shrink-0" style="width: 100px; height: 70px; border-radius: 6px; overflow: hidden; background: #1e293b;">
              <a href="{{ route('frontend.article', $sItem->slug) }}">
                <img src="{{ $sItem->featured_image ? (str_starts_with($sItem->featured_image, 'http') ? $sItem->featured_image : asset('storage/' . $sItem->featured_image)) : asset('images/logo.png') }}"
                     alt="{{ $sItem->title }}"
                     class="w-100 h-100 object-fit-cover"
                     loading="lazy" decoding="async"
                     onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
              </a>
            </div>
            <div class="flex-grow-1 min-w-0">
              <h5 class="mb-1" style="font-size: 0.88rem; font-weight: 700; line-height: 1.35;">
                <a href="{{ route('frontend.article', $sItem->slug) }}" class="text-white text-decoration-none hover-primary text-truncate-2">
                  {{ $sItem->title }}
                </a>
              </h5>
              <small class="text-white-50 d-flex align-items-center gap-2" style="font-size: 0.72rem;">
                <span class="text-uppercase" style="color: {{ $sItem->category->color ?? '#38bdf8' }}; font-weight: 700;">{{ $sItem->category->name ?? 'Amakuru' }}</span>
                <span>&bull;</span>
                <span>{{ $sItem->published_rwanda_time }}</span>
              </small>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  @endif

  <!-- ======================== 3. SPORTS HUB SECTION (IMIKINO & SIPORO) ======================== -->
  @if(isset($sportsArticles) && $sportsArticles->count() > 0)
  <div class="sports-hub-section my-5">
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
      <div class="d-flex align-items-center gap-2">
        <span class="badge px-2 py-1 text-white fw-bold" style="background: #3b82f6; font-size: 0.8rem;"><i class="fa fa-futbol me-1"></i> SIPORO</span>
        <h3 class="fw-bold mb-0 text-dark" style="font-size: 1.35rem; letter-spacing: -0.3px;">Imikino na Siporo</h3>
      </div>
      <a href="{{ route('frontend.category', 'imikino') }}" class="text-decoration-none text-primary fw-bold small">
        Reba byose mu Mikino <i class="fa fa-arrow-right ms-1"></i>
      </a>
    </div>

    <div class="row g-3">
      @foreach($sportsArticles as $sport)
      <div class="col-sm-6 col-lg-3">
        <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden d-flex flex-column" style="background: #ffffff; transition: transform 0.2s, box-shadow 0.2s;">
          <div class="position-relative" style="height: 170px; overflow: hidden; background: #e2e8f0;">
            <a href="{{ route('frontend.article', $sport->slug) }}">
              <img src="{{ $sport->featured_image ? (str_starts_with($sport->featured_image, 'http') ? $sport->featured_image : asset('storage/' . $sport->featured_image)) : asset('images/logo.png') }}"
                   alt="{{ $sport->title }}"
                   class="w-100 h-100 object-fit-cover"
                   loading="lazy" decoding="async"
                   onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
            </a>
            <span class="position-absolute top-0 start-0 m-2 badge text-white fw-bold" style="background: #3b82f6; font-size: 0.65rem;">
              IMIKINO
            </span>
          </div>
          <div class="card-body p-3 d-flex flex-column">
            <h6 class="card-title fw-bold mb-2" style="font-size: 0.92rem; line-height: 1.35;">
              <a href="{{ route('frontend.article', $sport->slug) }}" class="text-dark text-decoration-none hover-primary">
                {{ $sport->title }}
              </a>
            </h6>
            <div class="mt-auto small text-muted d-flex align-items-center gap-2 pt-2 border-top" style="font-size: 0.74rem;">
              <span><i class="fa fa-calendar-alt me-1"></i>{{ $sport->published_rwanda_time }}</span>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
  @endif

  <!-- ======================== 4. POLITICS & ECONOMY SPLIT SHOWCASE ======================== -->
  @if((isset($politicsArticles) && $politicsArticles->count() > 0) || (isset($economyArticles) && $economyArticles->count() > 0))
  <div class="politics-economy-section my-5">
    <div class="row g-4">
      <!-- Politics Column -->
      @if(isset($politicsArticles) && $politicsArticles->count() > 0)
      <div class="col-lg-6">
        <div class="p-4 rounded-4 shadow-sm border bg-white h-100">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h4 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-size: 1.2rem;">
              <span class="badge bg-warning text-dark px-2 py-1"><i class="fa fa-landmark me-1"></i> Politiki</span>
              <span>Politiki n'Imiyoborere</span>
            </h4>
            <a href="{{ route('frontend.category', 'politiki') }}" class="text-decoration-none text-muted small fw-semibold">Reba byose &rarr;</a>
          </div>

          @php $polLead = $politicsArticles->first(); $polRest = $politicsArticles->skip(1); @endphp
          @if($polLead)
          <div class="mb-3">
            <div class="rounded-3 overflow-hidden mb-2" style="height: 200px; background: #e2e8f0;">
              <a href="{{ route('frontend.article', $polLead->slug) }}">
                <img src="{{ $polLead->featured_image ? (str_starts_with($polLead->featured_image, 'http') ? $polLead->featured_image : asset('storage/' . $polLead->featured_image)) : asset('images/logo.png') }}"
                     alt="{{ $polLead->title }}" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async">
              </a>
            </div>
            <h5 class="fw-bold mb-1" style="font-size: 1.05rem; line-height: 1.35;">
              <a href="{{ route('frontend.article', $polLead->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $polLead->title }}</a>
            </h5>
            <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($polLead->excerpt ?? strip_tags($polLead->content), 90) }}</p>
            <small class="text-muted" style="font-size: 0.75rem;"><i class="fa fa-calendar-alt me-1"></i>{{ $polLead->published_rwanda_time }}</small>
          </div>
          @endif

          <div class="d-flex flex-column gap-2 pt-2 border-top">
            @foreach($polRest as $pr)
            <div class="d-flex align-items-start gap-2 py-1">
              <i class="fa fa-chevron-right text-warning mt-1" style="font-size: 10px;"></i>
              <a href="{{ route('frontend.article', $pr->slug) }}" class="text-dark text-decoration-none small fw-bold hover-primary" style="line-height: 1.35;">
                {{ $pr->title }}
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      <!-- Economy Column -->
      @if(isset($economyArticles) && $economyArticles->count() > 0)
      <div class="col-lg-6">
        <div class="p-4 rounded-4 shadow-sm border bg-white h-100">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h4 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2" style="font-size: 1.2rem;">
              <span class="badge bg-success text-white px-2 py-1"><i class="fa fa-chart-line me-1"></i> Ubukungu</span>
              <span>Ubukungu n'Ubucuruzi</span>
            </h4>
            <a href="{{ route('frontend.category', 'ubukungu') }}" class="text-decoration-none text-muted small fw-semibold">Reba byose &rarr;</a>
          </div>

          @php $ecoLead = $economyArticles->first(); $ecoRest = $economyArticles->skip(1); @endphp
          @if($ecoLead)
          <div class="mb-3">
            <div class="rounded-3 overflow-hidden mb-2" style="height: 200px; background: #e2e8f0;">
              <a href="{{ route('frontend.article', $ecoLead->slug) }}">
                <img src="{{ $ecoLead->featured_image ? (str_starts_with($ecoLead->featured_image, 'http') ? $ecoLead->featured_image : asset('storage/' . $ecoLead->featured_image)) : asset('images/logo.png') }}"
                     alt="{{ $ecoLead->title }}" class="w-100 h-100 object-fit-cover" loading="lazy" decoding="async">
              </a>
            </div>
            <h5 class="fw-bold mb-1" style="font-size: 1.05rem; line-height: 1.35;">
              <a href="{{ route('frontend.article', $ecoLead->slug) }}" class="text-dark text-decoration-none hover-primary">{{ $ecoLead->title }}</a>
            </h5>
            <p class="text-muted small mb-2">{{ \Illuminate\Support\Str::limit($ecoLead->excerpt ?? strip_tags($ecoLead->content), 90) }}</p>
            <small class="text-muted" style="font-size: 0.75rem;"><i class="fa fa-calendar-alt me-1"></i>{{ $ecoLead->published_rwanda_time }}</small>
          </div>
          @endif

          <div class="d-flex flex-column gap-2 pt-2 border-top">
            @foreach($ecoRest as $er)
            <div class="d-flex align-items-start gap-2 py-1">
              <i class="fa fa-chevron-right text-success mt-1" style="font-size: 10px;"></i>
              <a href="{{ route('frontend.article', $er->slug) }}" class="text-dark text-decoration-none small fw-bold hover-primary" style="line-height: 1.35;">
                {{ $er->title }}
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif
    </div>
  </div>
  @endif

  <!-- ======================== 5. MAIN CHRONOLOGICAL FEED & NUMBERED SIDEBAR ======================== -->
  <div class="row g-4 my-3">
    <!-- Main Articles Grid (8 cols) -->
    <div class="col-xl-8 col-lg-8">
      <div class="section-header d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
        <h2 class="section-title mb-0" style="font-size: 1.35rem; font-weight: 800;">
          <i class="fa fa-newspaper cat-icon text-primary me-2"></i> Amakuru Mashya Yose
        </h2>
        <span class="text-muted small">Ibihari ubu</span>
      </div>

      <div class="row g-3 mb-4">
        @if(isset($latestArticles) && $latestArticles->count() > 0)
          @foreach ($latestArticles as $article)
            <div class="col-md-6 col-lg-4">
              <div class="article-card h-100 d-flex flex-column">
                <div class="article-card-img position-relative">
                  <a href="{{ route('frontend.article', $article->slug) }}">
                    <img src="{{ $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : asset('images/logo.png') }}" 
                         alt="{{ $article->title }}" 
                         loading="lazy" 
                         decoding="async"
                         onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                  </a>
                  @if($article->category)
                  <span class="position-absolute top-0 start-0 m-2 badge text-white fw-bold text-uppercase" style="background: {{ $article->category->color ?? '#3b82f6' }}; font-size: 0.65rem;">
                    {{ $article->category->name }}
                  </span>
                  @endif
                </div>
                <div class="article-card-body d-flex flex-column flex-grow-1 p-3">
                  <h3 style="font-size: 0.95rem; line-height: 1.35; font-weight: 700; margin-bottom: 8px;">
                    <a href="{{ route('frontend.article', $article->slug) }}" class="text-dark text-decoration-none hover-primary">
                      {{ $article->title }}
                    </a>
                  </h3>
                  <p class="article-excerpt small text-muted mb-3 flex-grow-1" style="font-size: 0.8rem; line-height: 1.45;">
                    {{ \Illuminate\Support\Str::limit($article->excerpt ?? strip_tags($article->content), 80) }}
                  </p>
                  <div class="article-meta d-flex align-items-center flex-wrap gap-2 text-muted pt-2 border-top" style="font-size: 0.74rem;">
                    <span><i class="fa fa-user me-1"></i>{{ $article->author->name ?? 'Star News' }}</span>
                    <span class="separator">&bull;</span>
                    <span><i class="fa fa-calendar-alt me-1"></i>{{ $article->published_rwanda_time }}</span>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        @else
            <p class="text-muted">Nta makuru aboneka.</p>
        @endif
      </div>

      <!-- Spacious Pagination with clean spacing -->
      @if(isset($latestArticles) && $latestArticles->hasPages())
      <div class="w-100 my-4 pb-4">
          {{ $latestArticles->links('pagination::bootstrap-5') }}
      </div>
      @endif

    </div><!-- /main col -->

    <!-- ======================== SIDEBAR (RANKED LEADERBOARD & CLUBS) ======================== -->
    <div class="col-xl-4 col-lg-4">
      <div class="sidebar d-flex flex-column gap-4">

        <!-- Sidebar Top Ad -->
        <x-ad-space position="sidebar-top" />

        <!-- Ranked Trending Leaderboard (01 - 06) -->
        <div class="widget shadow-sm border rounded-4 overflow-hidden bg-white">
          <div class="widget-header p-3 bg-light border-bottom d-flex align-items-center justify-content-between">
            <span class="fw-bold text-dark d-flex align-items-center gap-2" style="font-size: 0.95rem;">
              <i class="fa fa-fire text-danger"></i> Inkuru Zisomwa Cyane
            </span>
            <span class="badge bg-danger text-white rounded-pill px-2 py-1" style="font-size: 0.65rem;">TOP 6</span>
          </div>
          <div class="widget-body p-3">
            @if(isset($trendingArticles) && $trendingArticles->count() > 0)
                @foreach ($trendingArticles as $ti => $tr)
                  @php
                    $rankColors = ['#ef4444', '#f59e0b', '#3b82f6', '#10b981', '#64748b', '#64748b'];
                    $color = $rankColors[$ti] ?? '#64748b';
                  @endphp
                  <div class="d-flex align-items-start gap-3 py-3 {{ $ti < count($trendingArticles)-1 ? 'border-bottom' : '' }}">
                    <!-- Giant Rank Number (01, 02, 03) -->
                    <div class="flex-shrink-0 fw-black" style="font-size: 1.5rem; font-weight: 900; line-height: 1; color: {{ $color }}; width: 34px;">
                      0{{ $ti + 1 }}
                    </div>
                    <div class="flex-grow-1 min-w-0">
                      <h6 style="font-size: 0.85rem; font-weight: 700; margin: 0 0 4px; line-height: 1.35;">
                        <a href="{{ route('frontend.article', $tr->slug) }}" class="text-dark text-decoration-none hover-primary">
                          {{ $tr->title }}
                        </a>
                      </h6>
                      <small class="text-muted d-flex align-items-center flex-wrap gap-2" style="font-size: 0.72rem;">
                        <span><i class="fa fa-user me-1"></i>{{ $tr->author->name ?? 'Star News' }}</span>
                        <span>&bull;</span>
                        <span>{{ $tr->published_rwanda_time }}</span>
                      </small>
                    </div>
                  </div>
                @endforeach
            @else
                <p class="text-muted small py-3 mb-0">Nta makuru agezweho ahari.</p>
            @endif
          </div>
        </div>

        <!-- WhatsApp & Telegram Community Channel Banner -->
        <div class="card border-0 rounded-4 shadow-sm p-4 text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 100%);">
          <div class="position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-success text-white px-2 py-1"><i class="fab fa-whatsapp me-1"></i> WhatsApp</span>
              <span class="badge bg-info text-dark px-2 py-1"><i class="fab fa-telegram me-1"></i> Telegram</span>
            </div>
            <h5 class="fw-bold mb-2" style="font-size: 1.1rem;">Amakuru mu Kiganza Cyawe!</h5>
            <p class="small text-light opacity-90 mb-3" style="font-size: 0.82rem; line-height: 1.45;">
              Kurikirana amakuru yizewe, yihuse kandi asesenguye ako kanya kuri terefone yawe.
            </p>
            <div class="d-flex flex-column gap-2">
              <a href="https://whatsapp.com" target="_blank" rel="noopener nofollow" class="btn btn-success btn-sm fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                <i class="fab fa-whatsapp fa-lg"></i> Injira kuri WhatsApp Channel
              </a>
              <a href="https://telegram.org" target="_blank" rel="noopener nofollow" class="btn btn-outline-light btn-sm fw-bold d-flex align-items-center justify-content-center gap-2" style="border-radius: 8px;">
                <i class="fab fa-telegram fa-lg"></i> Kurikira kuri Telegram
              </a>
            </div>
          </div>
        </div>

      </div>
    </div><!-- /sidebar col -->

  </div>
</div>

</x-layout>
