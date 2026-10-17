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
      <div class="bento-hero-card position-relative rounded-4 overflow-hidden shadow-sm h-100" style="min-height: 420px; display: block; background: #000;">
        <a href="{{ route('frontend.article', $heroArticle->slug) }}" class="d-block w-100 h-100 text-decoration-none">
          <img src="{{ $heroArticle->featured_image ? (str_starts_with($heroArticle->featured_image, 'http') ? $heroArticle->featured_image : asset('storage/' . $heroArticle->featured_image)) : asset('images/logo.png') }}" 
               alt="{{ $heroArticle->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="eager" fetchpriority="high" decoding="async">
          <div class="bento-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 25%, rgba(0,0,0,0.75) 60%, rgba(0,0,0,0.95) 95%);"></div>
          <div class="bento-content position-absolute bottom-0 start-0 p-4 w-100" style="z-index: 2;">
            <div class="mb-2 d-flex align-items-center flex-wrap gap-2">
              <span class="badge text-uppercase fw-bold text-white shadow-sm" style="background: #1a56db; font-size: 0.75rem; letter-spacing: 0.6px; padding: 5px 12px; border-radius: 6px;">{{ $heroArticle->category->name ?? 'Amakuru' }}</span>
              @if($heroArticle->is_breaking)
                <span class="badge bg-danger px-2.5 py-1 text-uppercase fw-bold" style="font-size: 0.7rem; border-radius: 6px;">Agezweho</span>
              @endif
            </div>
            <h2 class="text-white fw-bold mb-2" style="font-size: clamp(1.5rem, 3vw, 2.2rem); line-height: 1.25; text-shadow: 0 2px 8px rgba(0,0,0,0.9);">{{ $heroArticle->title }}</h2>
            @php
              $heroExcerpt = html_entity_decode(strip_tags($heroArticle->excerpt ?? $heroArticle->content), ENT_QUOTES, 'UTF-8');
            @endphp
            <div class="d-none d-md-block mb-3" style="font-size: 1rem; line-height: 1.5; color: #ffffff; text-shadow: 0 1px 4px rgba(0,0,0,0.9); font-weight: 400;">
              {{ \Illuminate\Support\Str::limit($heroExcerpt, 120) }}
            </div>
            <div class="small d-flex gap-3 align-items-center text-white" style="font-size: 0.85rem; text-shadow: 0 1px 3px rgba(0,0,0,0.9); font-weight: 600;">
              <span><i class="fa fa-user me-1 text-white"></i>{{ $heroArticle->author->name ?? 'Star News' }}</span>
              <span><i class="fa fa-calendar-alt me-1 text-white"></i>{{ $heroArticle->published_rwanda_time }}</span>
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
        <div class="bento-secondary-card position-relative rounded-4 overflow-hidden shadow-sm flex-fill" style="min-height: 200px; display: block; background: #000;">
          <a href="{{ route('frontend.article', $bentoArticle->slug) }}" class="d-block w-100 h-100 text-decoration-none">
            <img src="{{ $bentoArticle->featured_image ? (str_starts_with($bentoArticle->featured_image, 'http') ? $bentoArticle->featured_image : asset('storage/' . $bentoArticle->featured_image)) : asset('images/logo.png') }}" 
                 alt="{{ $bentoArticle->title }}" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover" loading="lazy" decoding="async"
                 onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
            <div class="bento-overlay position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 25%, rgba(0,0,0,0.78) 60%, rgba(0,0,0,0.96) 95%);"></div>
            <div class="bento-content position-absolute bottom-0 start-0 p-3 w-100" style="z-index: 2;">
              <div class="mb-1">
                <span class="badge text-uppercase fw-bold text-white shadow-sm" style="background: #1a56db; font-size: 0.68rem; letter-spacing: 0.5px; padding: 4px 9px; border-radius: 5px;">{{ $bentoArticle->category->name ?? 'Amakuru' }}</span>
              </div>
              <h3 class="text-white fw-bold mb-1" style="font-size: 1.05rem; line-height: 1.35; text-shadow: 0 2px 6px rgba(0,0,0,0.9);">{{ $bentoArticle->title }}</h3>
              <div class="small d-flex align-items-center gap-2 text-white" style="font-size: 0.78rem; text-shadow: 0 1px 3px rgba(0,0,0,0.9); font-weight: 600;">
                <span><i class="fa fa-user me-1 text-white"></i>{{ $bentoArticle->author->name ?? 'Star News' }}</span>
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

  <!-- ======================== 2. EDITORIAL SPOTLIGHT (LIGHT SHOWCASE) ======================== -->
  @if(isset($spotlightArticles) && $spotlightArticles->count() >= 3)
  <div class="spotlight-section rounded-4 p-3 p-sm-4 p-md-5 my-4 my-md-5 shadow-sm bg-white border">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-4 pb-3 border-bottom gap-3">
      <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center gap-2 gap-sm-3">
        <span class="badge bg-danger text-uppercase px-2.5 py-1.5 fw-bold flex-shrink-0" style="letter-spacing: 0.5px; font-size: 0.75rem;">Amakuru Agezweho</span>
        <h2 class="text-dark fw-bold mb-0" style="font-size: clamp(1.15rem, 2vw, 1.65rem); letter-spacing: -0.3px; line-height: 1.35;">Amakuru agezweho mu Rwanda no Hanze yarwo</h2>
      </div>
      <a href="{{ route('frontend.category', 'politiki') }}" class="text-decoration-none text-primary small fw-semibold flex-shrink-0">
        Soma inkuru zose <i class="fa fa-arrow-right ms-1"></i>
      </a>
    </div>

    @php
      $spotlightMain = $spotlightArticles->first();
      $spotlightLead = $spotlightArticles->get(1);
      $spotlightList = $spotlightArticles->slice(2, 4);
    @endphp

    <div class="row g-4 align-items-stretch">
      <!-- Left: Big Feature Card -->
      <div class="col-lg-7">
        <div class="position-relative rounded-3 overflow-hidden h-100 shadow-sm" style="min-height: clamp(320px, 45vw, 440px); background: #000;">
          <a href="{{ route('frontend.article', $spotlightMain->slug) }}" class="d-block w-100 h-100 text-decoration-none text-white">
            <img src="{{ $spotlightMain->featured_image ? (str_starts_with($spotlightMain->featured_image, 'http') ? $spotlightMain->featured_image : asset('storage/' . $spotlightMain->featured_image)) : asset('images/logo.png') }}"
                 alt="{{ $spotlightMain->title }}" 
                 class="w-100 h-100 position-absolute top-0 start-0 object-fit-cover" 
                 loading="lazy" decoding="async">
            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(180deg, rgba(0,0,0,0) 0%, rgba(0,0,0,0.2) 25%, rgba(0,0,0,0.75) 60%, rgba(0,0,0,0.95) 95%);"></div>
            
            <div class="position-absolute bottom-0 start-0 p-3 p-md-4 w-100" style="z-index: 2;">
              <!-- Visual Accent Line -->
              <div style="width: 44px; height: 4px; background: #3b82f6; border-radius: 2px; margin-bottom: 12px;"></div>
              
              <div class="mb-2">
                <span class="badge text-uppercase fw-bold text-white shadow-sm" style="background: #1a56db; font-size: 0.75rem; letter-spacing: 0.6px; padding: 5px 12px; border-radius: 6px;">
                  {{ $spotlightMain->category->name ?? 'Amakuru Agezweho' }}
                </span>
              </div>
              <h3 class="text-white fw-bold mb-2" style="font-size: clamp(1.25rem, 2vw, 1.65rem); line-height: 1.3; text-shadow: 0 2px 8px rgba(0,0,0,0.9);">
                {{ $spotlightMain->title }}
              </h3>
              @php
                $spotlightExcerpt = html_entity_decode(strip_tags($spotlightMain->excerpt ?? $spotlightMain->content), ENT_QUOTES, 'UTF-8');
              @endphp
              <p class="small mb-3 d-none d-sm-block text-white" style="line-height: 1.55; text-shadow: 0 1px 4px rgba(0,0,0,0.9); font-weight: 400; opacity: 1;">
                {{ \Illuminate\Support\Str::limit($spotlightExcerpt, 120) }}
              </p>
              <div class="small d-flex align-items-center gap-3 text-white" style="font-size: 0.82rem; text-shadow: 0 1px 3px rgba(0,0,0,0.9); font-weight: 600;">
                <span><i class="fa fa-user me-1 text-white"></i>{{ $spotlightMain->author->name ?? 'Star News' }}</span>
                <span>&bull;</span>
                <span><i class="fa fa-calendar-alt me-1 text-white"></i>{{ $spotlightMain->published_rwanda_time }}</span>
              </div>
            </div>
          </a>
        </div>
      </div>

      <!-- Right: Curated List Stack (Clean Light Column) -->
      <div class="col-lg-5 d-flex flex-column justify-content-between">
        @if($spotlightLead)
        <!-- Top Editorial Lead Story -->
        <div class="pb-3 mb-3 border-bottom">
          <a href="{{ route('frontend.article', $spotlightLead->slug) }}" class="text-decoration-none text-dark d-block">
            <div class="text-uppercase fw-bold text-primary mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px;">
              {{ $spotlightLead->category->name ?? 'Amakuru' }}
            </div>
            <h4 class="fw-bold mb-2 text-dark hover-primary" style="font-size: 1.15rem; line-height: 1.35; transition: color 0.2s;">
              {{ $spotlightLead->title }}
            </h4>
            <p class="text-muted small mb-2" style="font-size: 0.85rem; line-height: 1.45;">
              {{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($spotlightLead->excerpt ?? $spotlightLead->content), ENT_QUOTES, 'UTF-8'), 95) }}
            </p>
            <small class="text-muted" style="font-size: 0.75rem;">
              <i class="fa fa-calendar-alt me-1"></i>{{ $spotlightLead->published_rwanda_time }}
            </small>
          </a>
        </div>
        @endif

        <!-- 4 Stacked News Rows with Thumbnails -->
        <div class="d-flex flex-column gap-3">
          @foreach($spotlightList as $sItem)
          <div class="d-flex align-items-center gap-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
            <div class="flex-shrink-0" style="width: 100px; height: 70px; border-radius: 6px; overflow: hidden; background: #f1f5f9;">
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
                <a href="{{ route('frontend.article', $sItem->slug) }}" class="text-dark text-decoration-none hover-primary text-truncate-2">
                  {{ $sItem->title }}
                </a>
              </h5>
              <small class="text-muted d-flex align-items-center gap-2" style="font-size: 0.72rem;">
                <span class="text-uppercase fw-bold text-primary">{{ $sItem->category->name ?? 'Amakuru' }}</span>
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

  <!-- Mid-Page In-Content Ad between Spotlight & Sports (Mobile only, on laptop ads stay in sidebar) -->
  <div class="my-4 d-block d-lg-none">
    <x-ad-space position="mid-article,sidebar-top" />
  </div>

  <!-- ======================== 3. SPORTS HUB SECTION (IMIKINO & SIPORO) ======================== -->
  @if(isset($sportsArticles) && $sportsArticles->count() > 0)
  <div class="sports-hub-section my-5">
    <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between mb-3 pb-2 border-bottom gap-2">
      <h3 class="fw-bold mb-0 text-dark" style="font-size: clamp(1.15rem, 2vw, 1.35rem); letter-spacing: -0.3px;">Amakuru agezweho mu mikino</h3>
      <a href="{{ route('frontend.category', 'imikino') }}" class="text-decoration-none text-primary fw-bold small flex-shrink-0">
        Soma amakuru yose y'imikino <i class="fa fa-arrow-right ms-1"></i>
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
          </div>
          <div class="card-body p-3 d-flex flex-column">
            <span class="text-uppercase fw-bold text-primary mb-1 d-inline-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">Imikino</span>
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

  <!-- In-Between Sections Ad Banner between Sports & Politics (Mobile only) -->
  <div class="my-4 d-block d-lg-none">
    <x-ad-space position="sidebar-bottom" />
  </div>

  <!-- ======================== 4. POLITICS & ECONOMY SPLIT SHOWCASE ======================== -->
  @if((isset($politicsArticles) && $politicsArticles->count() > 0) || (isset($economyArticles) && $economyArticles->count() > 0))
  <div class="politics-economy-section my-5">
    <div class="row g-4">
      <!-- Politics Column -->
      @if(isset($politicsArticles) && $politicsArticles->count() > 0)
      <div class="col-lg-6">
        <div class="p-4 rounded-4 shadow-sm border bg-white h-100">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.2rem;">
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
              <i class="fa fa-chevron-right text-primary mt-1" style="font-size: 10px;"></i>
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
            <h4 class="fw-bold mb-0 text-dark" style="font-size: 1.2rem;">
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
          Amakuru Mashya Yose
        </h2>
        <span class="text-muted small">Amakuru yose</span>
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
                </div>
                <div class="article-card-body d-flex flex-column flex-grow-1 p-3">
                  @if($article->category)
                  <a href="{{ route('frontend.category', $article->category->slug) }}" class="text-uppercase fw-bold text-primary text-decoration-none mb-1 d-inline-block hover-opacity" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                    {{ $article->category->name }}
                  </a>
                  @endif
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

        <!-- Sidebar Top Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="d-none d-lg-block">
          <x-ad-space position="sidebar-top" />
        </div>

        <!-- Ranked Trending Leaderboard (01 - 06) -->
        <div class="widget shadow-sm border rounded-4 overflow-hidden bg-white">
          <div class="widget-header p-3 bg-light border-bottom d-flex align-items-center justify-content-between">
            <span class="fw-bold text-dark" style="font-size: 0.95rem;">
              Inkuru Zisomwa Cyane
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

        <!-- WhatsApp Community Channel Banner -->
        <div class="card border rounded-4 shadow-sm p-4 bg-white position-relative overflow-hidden">
          <div class="position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge bg-success text-white px-2 py-1"><i class="fab fa-whatsapp me-1"></i> WhatsApp</span>
            </div>
            <h5 class="fw-bold text-dark mb-2" style="font-size: 1.1rem;">Amakuru mu Kiganza Cyawe!</h5>
            <p class="small text-muted mb-3" style="font-size: 0.85rem; line-height: 1.5;">
              Kurikirana amakuru yizewe, yihuse kandi asesenguye ako kanya kuri terefone yawe.
            </p>
            <div class="d-flex flex-column gap-2">
              <a href="https://whatsapp.com/channel/0029Vb7Wwcc7tkj5yPFw4134" target="_blank" rel="noopener nofollow" class="btn btn-success fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2 py-2" style="border-radius: 8px;">
                <i class="fab fa-whatsapp fa-lg"></i> Join our WhatsApp Channel
              </a>
            </div>
          </div>
        </div>

        <!-- Sidebar Bottom Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="d-none d-lg-block">
          <x-ad-space position="sidebar-bottom" />
        </div>

      </div>
    </div><!-- /sidebar col -->

  </div>
</div>

</x-layout>
