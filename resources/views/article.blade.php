<x-layout title="{{ $article->title }}">

<x-slot name="seo">
<x-seo 
    :title="$article->title" 
    :description="$article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 150)" 
    :image="$article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : 'https://starnewsafrica.com/storage/' . $article->featured_image) : asset('images/default-social.jpg')" 
    :url="route('frontend.article', $article->slug)"
    type="article"
    :keywords="$article->seo_keywords"
    :isArticle="true"
    :article="$article"
/>
</x-slot>

@php
    $articleImgSrc = $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : 'https://starnewsafrica.com/storage/' . $article->featured_image) : null;
@endphp
@if($articleImgSrc)
    @push('head')
        <link rel="preload" as="image" href="{{ $articleImgSrc }}" fetchpriority="high">
    @endpush
@endif

<div id="readingProgressBar" style="position:fixed;top:0;left:0;width:0%;height:3px;background:linear-gradient(90deg,#dc2626,#2563eb);z-index:999999;transition:width 0.1s linear;pointer-events:none;"></div>

<div class="container-xl mt-4">
  <div class="row g-4">

    <!-- ======================== ARTICLE CONTENT ======================== -->
    <div class="col-xl-8 col-lg-8">
      <article class="content-area">

        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-3">
          <ol class="breadcrumb mb-0" style="font-size:12.5px;">
            <li class="breadcrumb-item"><a href="{{ route('frontend.index') }}"><i class="fa fa-home me-1"></i>Ahabanza</a></li>
            @if($article->category)
            <li class="breadcrumb-item">
              <a href="{{ route('frontend.category', $article->category->slug) }}" style="color:{{ $article->category->color }}">
                {{ $article->category->name }}
              </a>
            </li>
            @endif
            <li class="breadcrumb-item active text-truncate" style="max-width:200px;" aria-current="page">{{ $article->title }}</li>
          </ol>
        </nav>

        <!-- ---- TOP BANNER AD ---- -->
        <div class="mb-3">
          <x-ad-space position="mid-article" />
        </div>

        <!-- Article header -->
        <header class="article-header">
          @if($article->category)
          <a href="{{ route('frontend.category', $article->category->slug) }}" class="category-badge mb-2" style="background:{{ $article->category->color }}">
            {{ $article->category->name }}
          </a>
          @endif
          
          @if ($article->is_breaking)
            <span class="badge-breaking ms-2">Amakuru Agezweho</span>
          @endif

          <h1 class="article-title">{{ $article->title }}</h1>

          @if ($article->excerpt)
            <p class="lead text-muted" style="font-size:1.05rem; line-height:1.65; margin-bottom:16px;">{{ $article->excerpt }}</p>
          @endif

          <div class="article-meta d-flex align-items-center flex-wrap gap-2">
            <span class="author">
              <i class="fa fa-user-circle fa-lg text-primary"></i>
              @if($article->user_id)
                <a href="{{ route('frontend.author', $article->user_id) }}" class="text-decoration-none fw-bold" style="color: inherit;">{{ $article->author->name ?? 'Star News' }}</a>
              @else
                {{ $article->author->name ?? 'Star News' }}
              @endif
            </span>
            <span class="d-none d-sm-inline text-muted">&bull;</span>
            <span><i class="fa fa-calendar-alt me-1"></i> {{ $article->published_rwanda_date }} <i class="fa fa-clock ms-2 me-1"></i> {{ $article->published_rwanda_hour }}</span>
            <span class="ms-sm-auto badge bg-light text-secondary border px-2 py-1" style="font-weight: 500; font-size: 0.8rem;">
              <i class="fa fa-book-open text-primary me-1"></i> Iminota {{ $article->reading_time }} yo gusoma
            </span>
          </div>

          {{-- Font Size Adjuster & Reading Controls --}}
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 py-2 my-3 border-top border-bottom text-muted" style="font-size: 0.82rem;">
            <div class="d-flex align-items-center gap-1">
              <span class="me-1 fw-semibold text-secondary"><i class="fa fa-font me-1"></i> Ingano y'inyandiko:</span>
              <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-btn" onclick="setFontSize('sm')" title="Ntoya (15px)" id="btn-font-sm" style="font-size: 11px; border-radius: 4px;">A-</button>
              <button type="button" class="btn btn-sm btn-secondary text-white py-0 px-2 font-btn" onclick="setFontSize('md')" title="Isanzwe (17px)" id="btn-font-md" style="font-size: 13px; border-radius: 4px; font-weight: bold;">A</button>
              <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2 font-btn" onclick="setFontSize('lg')" title="Nini (20px)" id="btn-font-lg" style="font-size: 15px; border-radius: 4px;">A+</button>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span><i class="fa fa-eye me-1 text-primary"></i> {{ number_format($article->views) }} zasomye</span>
            </div>
          </div>

          {{-- Native Audio News Reader Bar (Umva iyi nkuru) --}}
          <div class="audio-reader-box rounded-3 p-3 my-3 shadow-sm border d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3" style="background: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);">
            <div class="d-flex align-items-center gap-3">
              <button type="button" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" id="audioPlayBtn" onclick="toggleAudioReader()" style="width: 44px; height: 44px; flex-shrink: 0;" title="Umva iyi nkuru (Play/Pause)">
                <i class="fa fa-play text-white" id="audioPlayIcon" style="font-size: 15px; margin-left: 2px;"></i>
              </button>
              <div>
                <div class="d-flex align-items-center gap-2">
                  <span class="fw-bold text-dark" style="font-size: 0.92rem;"><i class="fa fa-headphones text-primary me-1"></i> Umva iyi nkuru</span>
                  <span class="badge bg-danger text-white rounded-pill d-none" id="audioLiveBadge" style="font-size: 0.65rem;">IRIMO GUSOMA...</span>
                </div>
                <div class="small text-muted" id="audioStatusText" style="font-size: 0.78rem;">Kanda hano wumve iyi nkuru isomwa mu majwi</div>
              </div>
            </div>

            <div class="d-flex align-items-center gap-2 w-100 w-sm-auto justify-content-end">
              <button type="button" class="btn btn-sm btn-light border py-1 px-2 fw-semibold" id="audioSpeedBtn" onclick="cycleAudioSpeed()" title="Umuvuduko wo gusoma (Speed)" style="font-size: 12px;">
                <span id="audioSpeedText">1.0x</span>
              </button>
              <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 d-none" id="audioStopBtn" onclick="stopAudioReader()" title="Hagarika (Stop)" style="font-size: 12px;">
                <i class="fa fa-stop"></i>
              </button>
            </div>
          </div>
        </header>

        <!-- Featured image -->
        @if ($article->featured_image)
        <div class="article-featured-image" id="featuredImgWrap">
          <img src="{{ str_starts_with($article->featured_image, 'http') ? $article->featured_image : 'https://starnewsafrica.com/storage/' . $article->featured_image }}" 
               alt="{{ $article->title }}" 
               loading="eager" 
               fetchpriority="high"
               decoding="async"
               onerror="document.getElementById('featuredImgWrap').style.display='none'; document.getElementById('featuredFallbackWrap').style.display='flex';">
        </div>
        <div id="featuredFallbackWrap" class="article-featured-image" style="background:#f1f5f9;height:220px;display:none;align-items:center;justify-content:center;border-radius:var(--radius-lg);margin-bottom:28px;">
          <div class="text-center text-muted">
            <i class="fa fa-newspaper fa-4x mb-2 text-secondary opacity-50 d-block"></i>
            <span class="fw-semibold">Star News Africa</span>
          </div>
        </div>
        @else
        <div class="article-featured-image" style="background:#f1f5f9;height:220px;display:flex;align-items:center;justify-content:center;border-radius:var(--radius-lg);margin-bottom:28px;">
          <div class="text-center text-muted">
            <i class="fa fa-newspaper fa-4x mb-2 text-secondary opacity-50 d-block"></i>
            <span class="fw-semibold">Star News Africa</span>
          </div>
        </div>
        @endif

        <!-- Article body -->
        <div class="article-body mb-4">
          {!! $article->content !!}
        </div>

        <!-- Additional Images Gallery -->
        @if($article->images->isNotEmpty())
        <div class="article-gallery mb-4">
  <h6 class="fw-bold mb-3"><i class="fa fa-images me-2 text-primary"></i>Andi Mafoto</h6>
  
  <div id="articleImageCarousel" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="5000">
      @if($article->images->count() > 1)
      <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-3 px-3 py-1 rounded-pill shadow-sm" style="z-index: 4; font-size: 0.78rem;">
        <i class="fa fa-images me-1"></i> <span id="articleImageCarousel_counter">1 / {{ $article->images->count() }}</span>
      </span>
      @endif
    <div class="carousel-indicators">
      @foreach($article->images as $index => $image)
        <button type="button" data-bs-target="#articleImageCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index == 0 ? 'active' : '' }}" aria-current="{{ $index == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
      @endforeach
    </div>
    
    <div class="carousel-inner rounded shadow-sm bg-dark" style="aspect-ratio: 16 / 9; max-height: 480px; overflow: hidden;">
      @foreach($article->images as $index => $image)
      <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">
        <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener" class="d-block w-100">
          <img src="{{ asset('storage/' . $image->image_path) }}" class="d-block w-100" style="width: 100%; height: 100%; aspect-ratio: 16 / 9; max-height: 480px; object-fit: cover;" alt="{{ $image->caption ?? $article->title }}" loading="lazy" decoding="async">
        </a>
        @if(!empty($image->caption))
        <div class="position-absolute bottom-0 start-0 w-100" style="background: linear-gradient(to top, rgba(0,0,0,0.85) 0%, rgba(0,0,0,0.4) 70%, transparent 100%); padding: 30px 15px 15px 15px; pointer-events: none;">
          <p class="mb-0 text-white text-center" style="font-size: 0.95rem; font-weight: 500; text-shadow: 1px 1px 3px #000; margin: 0 auto; max-width: 90%;">{{ $image->caption }}</p>
        </div>
        @endif
      </div>
      @endforeach
    </div>
    
    @if($article->images->count() > 1)
    <button class="carousel-control-prev" type="button" data-bs-target="#articleImageCarousel" data-bs-slide="prev" style="width: 10%; background: linear-gradient(90deg, rgba(0,0,0,0.4), transparent); opacity: 0.8;">
      <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(0,0,0,0.5); backdrop-filter: blur(2px);">
        <i class="fa fa-chevron-left text-white" style="font-size: 18px;"></i>
      </div>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#articleImageCarousel" data-bs-slide="next" style="width: 10%; background: linear-gradient(270deg, rgba(0,0,0,0.4), transparent); opacity: 0.8;">
      <div class="d-flex align-items-center justify-content-center rounded-circle" style="width: 40px; height: 40px; background: rgba(0,0,0,0.5); backdrop-filter: blur(2px);">
        <i class="fa fa-chevron-right text-white" style="font-size: 18px;"></i>
      </div>
      <span class="visually-hidden">Next</span>
    </button>
    @endif
  </div>
</div>
        @endif

        <!-- Mid-article Ad -->
        <x-ad-space position="mid-article" />

        {{-- Social Sharing Bar --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 py-3 border-top border-bottom mb-4">
          <div class="d-flex align-items-center gap-2">
            <button id="like-btn" class="btn {{ $userLiked ? 'btn-danger text-white' : 'btn-light border' }} shadow-sm px-3 py-2" style="border-radius:24px; font-weight:600;" onclick="toggleLike({{ $article->id }})" aria-label="Kunda iyi nkuru">
              <i class="fa fa-heart {{ $userLiked ? 'text-white' : 'text-danger' }} me-2" id="like-icon"></i><span id="likes-count">{{ $likesCount }}</span>
            </button>
          </div>

          <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="small text-muted fw-bold d-none d-md-inline me-1"><i class="fa fa-share-alt me-1"></i> Sangiza:</span>
            
            {{-- WhatsApp Share --}}
            <a href="https://api.whatsapp.com/send?text={{ rawurlencode($article->title . "\n" . route('frontend.article', $article->slug)) }}" target="_blank" rel="noopener nofollow" class="btn btn-sm text-white fw-bold d-flex align-items-center gap-1 px-3 py-2 shadow-sm" style="background-color: #25D366; border-radius: 20px; font-size: 13px;" title="Sangiza kuri WhatsApp">
              <i class="fab fa-whatsapp fs-6"></i> <span class="d-none d-sm-inline">WhatsApp</span>
            </a>

            {{-- Twitter / X Share --}}
            <a href="https://twitter.com/intent/tweet?text={{ rawurlencode($article->title) }}&url={{ rawurlencode(route('frontend.article', $article->slug)) }}" target="_blank" rel="noopener nofollow" class="btn btn-sm btn-dark text-white fw-bold d-flex align-items-center gap-1 px-3 py-2 shadow-sm" style="border-radius: 20px; font-size: 13px;" title="Sangiza kuri X">
              <i class="fab fa-x-twitter"></i> <span class="d-none d-sm-inline">X</span>
            </a>

            {{-- Facebook Share --}}
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ rawurlencode(route('frontend.article', $article->slug)) }}" target="_blank" rel="noopener nofollow" class="btn btn-sm text-white fw-bold d-flex align-items-center gap-1 px-3 py-2 shadow-sm" style="background-color: #1877F2; border-radius: 20px; font-size: 13px;" title="Sangiza kuri Facebook">
              <i class="fab fa-facebook-f"></i> <span class="d-none d-sm-inline">Facebook</span>
            </a>

            {{-- Copy Link Button with Toast Feedback --}}
            <button type="button" onclick="copyArticleLink('{{ route('frontend.article', $article->slug) }}')" class="btn btn-sm btn-light border fw-bold d-flex align-items-center gap-1 px-3 py-2 shadow-sm" id="copyLinkBtn" style="border-radius: 20px; font-size: 13px;" title="Koporora Umurongo">
              <i class="fa fa-link text-secondary" id="copyLinkIcon"></i> <span id="copyLinkText">Koporora</span>
            </button>

            {{-- Native Mobile Share (if supported) --}}
            <button type="button" onclick="nativeShare('{{ addslashes($article->title) }}', '{{ route('frontend.article', $article->slug) }}')" class="btn btn-sm btn-outline-primary fw-bold d-inline-flex d-md-none align-items-center gap-1 px-3 py-2 shadow-sm" style="border-radius: 20px; font-size: 13px;" title="Izindi nzira">
              <i class="fa fa-share-nodes"></i>
            </button>
          </div>
        </div>

        {{-- ================= RELATED ARTICLES / INKURU ZIFITANYE ISANO ================= --}}
        @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
        <section class="related-articles-section mb-4 pt-2">
          <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.15rem; letter-spacing: -0.3px;">
              <i class="fa fa-newspaper text-primary me-2"></i>Inkuru Zifitanye Isano
            </h5>
            @if($article->category)
            <a href="{{ route('frontend.category', $article->category->slug) }}" class="small fw-bold text-decoration-none text-primary">
              Reba izindi mu {{ $article->category->name }} &rarr;
            </a>
            @endif
          </div>

          <div class="row g-3">
            @foreach($relatedArticles as $rel)
            <div class="col-sm-6">
              <div class="card h-100 border-0 shadow-sm rounded-3 overflow-hidden bg-white">
                <a href="{{ route('frontend.article', $rel->slug) }}" class="text-decoration-none text-dark d-flex flex-column h-100">
                  <div class="position-relative" style="height: 160px; overflow: hidden; background: #f1f5f9;">
                    <img src="{{ $rel->featured_image ? (str_starts_with($rel->featured_image, 'http') ? $rel->featured_image : asset('storage/' . $rel->featured_image)) : asset('images/logo.png') }}" 
                         alt="{{ $rel->title }}" 
                         loading="lazy"
                         decoding="async"
                         style="width: 100%; height: 100%; object-fit: cover;"
                         onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
                    @if($rel->category)
                    <span class="position-absolute top-0 start-0 m-2 badge text-white" style="background: {{ $rel->category->color }}; font-size: 0.7rem; font-weight: 700;">
                      {{ $rel->category->name }}
                    </span>
                    @endif
                  </div>
                  <div class="card-body p-3 d-flex flex-column">
                    <h6 class="card-title fw-bold mb-2" style="font-size: 0.92rem; line-height: 1.4; color: #1e293b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                      {{ $rel->title }}
                    </h6>
                    <div class="mt-auto text-muted small d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                      <span><i class="fa fa-calendar-alt me-1"></i>{{ $rel->published_rwanda_time }}</span>
                      <span>&bull;</span>
                      <span><i class="fa fa-clock me-1"></i>{{ $rel->reading_time }} min</span>
                    </div>
                  </div>
                </a>
              </div>
            </div>
            @endforeach
          </div>
        </section>
        @endif

        <!-- COMMENTS SECTION -->
        <section class="comments-section border-top pt-4">
          <div class="d-flex align-items-center mb-4">
            <h5 class="fw-bold mb-0 me-3"><span id="comments-count">{{ $article->comments->count() }}</span> Ibitekerezo</h5>
            <button type="button" class="btn btn-light rounded-circle" id="toggle-comments-btn" title="Reba Ibitekerezo" style="width:40px;height:40px;display:flex;align-items:center;justify-content:center;">
              <i class="fa fa-chevron-down" id="toggle-comments-icon"></i>
            </button>
          </div>

          <div id="comments-wrapper" style="display:none;">

            <!-- Comment Input -->
            <div class="d-flex mb-5">
              <div class="me-3">
                @auth
                  <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width:40px;height:40px;background:linear-gradient(135deg,#1a56db,#1e3a5f);font-size:16px;">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1,'UTF-8')) }}</div>
                @else
                  <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white shadow-sm" style="width:40px;height:40px;"><i class="fa fa-user"></i></div>
                @endauth
              </div>
              <div class="flex-grow-1">
                @auth
                  <form id="comment-form" onsubmit="submitComment(event, {{ $article->id }})">
                    <textarea id="comment_content" class="form-control border-0 border-bottom border-secondary bg-transparent shadow-none px-0 mb-2 rounded-0" rows="1" placeholder="Andika icyo utekereza..." required style="resize:none;overflow:hidden;" oninput="this.style.height='auto';this.style.height=this.scrollHeight+'px'"></textarea>
                    <div id="comment-actions" class="d-none justify-content-end align-items-center gap-2 mt-2">
                      <button type="button" class="btn btn-sm btn-light rounded-pill fw-bold px-3" id="cancel-comment-btn">Kureka</button>
                      <button type="submit" id="submit-btn" class="btn btn-sm btn-primary rounded-pill fw-bold px-4">Ohereza</button>
                    </div>
                  </form>
                @else
                  <div class="border-bottom border-secondary pb-2 text-muted" style="cursor:pointer;" onclick="showAuthModal('login')">
                    Injira kugira ngo utange igitekerezo...
                  </div>
                  <p class="mt-2 mb-0 small text-muted">
                    <a href="#" onclick="showAuthModal('login');return false;" class="text-primary fw-bold">Injira</a>
                    cyangwa
                    <a href="#" onclick="showAuthModal('register');return false;" class="text-primary fw-bold">Fungura konti</a>
                    kugira ngo utange igitekerezo.
                  </p>
                @endauth
              </div>
            </div>

            <!-- Comments list -->
            <div id="comments-container">
              @if($article->comments->isEmpty())
                <p class="text-muted py-3" id="no-comments-msg" style="font-size:14px;">Nta gitekerezo kirasohoka. Ba uwa mbere gutanga igitekerezo.</p>
              @else
                @foreach($article->comments as $cm)
                <div class="d-flex gap-3 mb-4 comment-item" id="comment-{{ $cm->id }}">
                  <div class="flex-shrink-0">
                    <div class="rounded-circle shadow-sm" style="width:40px;height:40px;background:linear-gradient(135deg,#1a56db,#1e3a5f);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">{{ mb_strtoupper(mb_substr($cm->guest_name,0,1,'UTF-8')) }}</div>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center mb-1">
                      <span class="fw-bold text-dark me-2" style="font-size:14px;">{{ $cm->guest_name }}</span>
                      <span class="text-muted" style="font-size:12px;">{{ $cm->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 text-dark" style="font-size:14.5px;line-height:1.6;">{!! nl2br(e($cm->content)) !!}</p>
                  </div>
                </div>
                @endforeach
              @endif
            </div>
          </div>
        </section>

      </article>
    </div><!-- /main col -->

    <!-- SIDEBAR -->
    <div class="col-xl-4 col-lg-4">
      <div class="sidebar">
        <x-ad-space position="sidebar-top" />
        <div class="widget mt-4">
          <div class="widget-header"><i class="fa fa-fire"></i> Amakuru agezweho</div>
          <div class="widget-body">
            @if(isset($trendingArticles) && $trendingArticles->count() > 0)
              @foreach($trendingArticles as $ti => $tr)
                <div class="d-flex align-items-start gap-3 mb-3 pb-3 {{ $ti < count($trendingArticles)-1 ? 'border-bottom' : '' }}">
                  <div class="flex-1 min-w-0">
                    <div class="article-list-img mb-1" style="width:100%;height:200px;">
                      <a href="{{ route('frontend.article', $tr->slug) }}">
                        <img src="{{ $tr->featured_image ? (str_starts_with($tr->featured_image,'http') ? $tr->featured_image : asset('storage/'.$tr->featured_image)) : asset('images/logo.png') }}" alt="{{ $tr->title }}" loading="lazy" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">
                      </a>
                    </div>
                    <h6 style="font-size:.8rem;font-weight:700;margin:0 0 3px;line-height:1.35;">
                      <a href="{{ route('frontend.article', $tr->slug) }}" class="text-dark">{{ $tr->title }}</a>
                    </h6>
                    <small class="text-muted" style="font-size:0.75rem;">
                      <i class="fa fa-user me-1"></i>{{ $tr->author->name ?? 'Star News' }} &nbsp;&bull;&nbsp; {{ ($tr->published_at ?? $tr->created_at)->format('d/m/Y H:i') }}
                    </small>
                  </div>
                </div>
              @endforeach
            @else
              <p class="text-muted small">Nta makuru ahari.</p>
            @endif
          </div>
        </div>
      </div>
    </div><!-- /sidebar -->
  </div>
</div>

{{-- READER AUTH MODAL --}}
<style>
  .auth-input-group .form-control {
    border-radius: 12px;
    border: 1.5px solid #e2e8f0;
    background-color: #f8fafc;
    padding: 12px 16px 12px 48px;
    font-size: 15px;
    transition: all 0.2s ease;
    box-shadow: none;
  }
  .auth-input-group .form-control:focus {
    border-color: #1a56db;
    background-color: #fff;
    box-shadow: 0 0 0 4px rgba(26, 86, 219, 0.1);
  }
  .auth-input-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 16px;
    pointer-events: none;
    transition: color 0.2s ease;
  }
  .auth-input-group .form-control:focus ~ .auth-input-icon,
  .auth-input-group .form-control:not(:placeholder-shown) ~ .auth-input-icon {
    color: #1a56db;
  }
  .auth-btn-submit {
    border-radius: 12px;
    background: linear-gradient(135deg, #1a56db, #1e3a5f);
    border: none;
    padding: 14px;
    font-size: 16px;
    font-weight: 600;
    transition: transform 0.2s, box-shadow 0.2s;
  }
  .auth-btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(26, 86, 219, 0.25);
  }
  .auth-tabs-container {
    background: #f1f5f9;
    border-radius: 14px;
    padding: 6px;
    display: flex;
    margin-bottom: 24px;
  }
  .auth-tabs-container .nav-link {
    border-radius: 10px;
    color: #64748b;
    font-weight: 600;
    padding: 10px 0;
    transition: all 0.2s;
  }
  .auth-tabs-container .nav-link.active {
    background: #fff;
    color: #1a56db;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  }
</style>

<div class="modal fade" id="readerLoginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
    <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
      
      {{-- Header --}}
      <div class="modal-header border-0 pb-0 position-relative bg-white pt-4 px-4 flex-column align-items-center">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" style="font-size: 12px;"></button>
        <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" style="height: 55px; margin-bottom: 12px;">
        <h5 class="fw-bold text-dark mb-1">Ikaze kuri Star News</h5>
        <p class="text-muted small mb-0">Isoko y'amakuru yizewe</p>
      </div>

      <div class="modal-body px-4 pb-5 pt-4">
        
        {{-- Custom Tabs --}}
        <div class="auth-tabs-container">
          <ul class="nav nav-pills w-100 flex-nowrap m-0" id="authTabs" role="tablist">
            <li class="nav-item flex-fill text-center" role="presentation">
              <button class="nav-link w-100 active" id="login-tab-btn" data-bs-toggle="tab" data-bs-target="#loginTab" type="button" role="tab">Injira</button>
            </li>
            <li class="nav-item flex-fill text-center" role="presentation">
              <button class="nav-link w-100" id="register-tab-btn" data-bs-toggle="tab" data-bs-target="#registerTab" type="button" role="tab">Fungura konti</button>
            </li>
          </ul>
        </div>

        <div class="tab-content">
          {{-- LOGIN --}}
          <div class="tab-pane fade show active" id="loginTab" role="tabpanel">
            <div id="login-error" class="alert alert-danger py-2 small d-none" style="border-radius: 8px;"></div>
            <form id="login-form" onsubmit="readerLogin(event)">
              <div class="mb-3 position-relative auth-input-group">
                <input type="email" name="email" class="form-control" placeholder="Imeyili yawe" required>
                <i class="fa fa-envelope auth-input-icon"></i>
              </div>
              <div class="mb-4 position-relative auth-input-group">
                <input type="password" name="password" class="form-control" placeholder="Ijambo banga" required>
                <i class="fa fa-lock auth-input-icon"></i>
              </div>
              <button type="submit" id="login-submit-btn" class="btn btn-primary w-100 auth-btn-submit text-white">Injira</button>
            </form>
          </div>

          {{-- REGISTER --}}
          <div class="tab-pane fade" id="registerTab" role="tabpanel">
            <div id="register-error" class="alert alert-danger py-2 small d-none" style="border-radius: 8px;"></div>
            <form id="register-form" onsubmit="readerRegister(event)">
              <div class="mb-3 position-relative auth-input-group">
                <input type="text" name="name" class="form-control" placeholder="Amazina yawe" required>
                <i class="fa fa-user auth-input-icon"></i>
              </div>
              <div class="mb-3 position-relative auth-input-group">
                <input type="email" name="email" class="form-control" placeholder="Imeyili yawe" required>
                <i class="fa fa-envelope auth-input-icon"></i>
              </div>
              <div class="mb-3 position-relative auth-input-group">
                <input type="password" name="password" class="form-control" placeholder="Ijambo banga (nibura 8)" required minlength="8">
                <i class="fa fa-lock auth-input-icon"></i>
              </div>
              <div class="mb-4 position-relative auth-input-group">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Emeza ijambo banga" required>
                <i class="fa fa-check-circle auth-input-icon"></i>
              </div>
              <button type="submit" id="register-submit-btn" class="btn btn-primary w-100 auth-btn-submit text-white">Fungura konti</button>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<script>
const IS_LOGGED_IN = {{ auth()->check() ? 'true' : 'false' }};
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function showAuthModal(tab) {
    const el = document.getElementById('readerLoginModal');
    const modal = new bootstrap.Modal(el);
    if (tab === 'register') {
        document.getElementById('register-tab-btn').click();
    } else {
        document.getElementById('login-tab-btn').click();
    }
    modal.show();
}

function onAuthSuccess() {
    bootstrap.Modal.getInstance(document.getElementById('readerLoginModal'))?.hide();
    location.reload();
}

function readerLogin(e) {
    e.preventDefault();
    const btn = document.getElementById('login-submit-btn');
    const errBox = document.getElementById('login-error');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Tegereza...';
    errBox.classList.add('d-none');

    const data = Object.fromEntries(new FormData(document.getElementById('login-form')));
    fetch('/reader/login', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            if (res.redirect) { window.location.href = res.redirect; return; }
            onAuthSuccess();
        } else {
            errBox.textContent = res.message;
            errBox.classList.remove('d-none');
        }
    })
    .finally(() => { btn.disabled = false; btn.innerHTML = 'Injira'; });
}

function readerRegister(e) {
    e.preventDefault();
    const btn = document.getElementById('register-submit-btn');
    const errBox = document.getElementById('register-error');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Tegereza...';
    errBox.classList.add('d-none');

    const form = document.getElementById('register-form');
    const data = Object.fromEntries(new FormData(form));
    fetch('/reader/register', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            // Show success message in the login tab and switch to it
            form.reset();
            const loginErrBox = document.getElementById('login-error');
            loginErrBox.textContent = 'Kwiyandikisha Byagenze neza! Ubu ushobora kwinjira.';
            loginErrBox.classList.remove('alert-danger', 'd-none');
            loginErrBox.classList.add('alert-success');
            
            // Switch to login tab
            document.getElementById('login-tab-btn').click();
        } else {
            const msg = res.errors ? Object.values(res.errors).flat().join(' ') : (res.message || 'Habaye ikosa.');
            errBox.textContent = msg;
            errBox.classList.remove('alert-success', 'd-none');
            errBox.classList.add('alert-danger');
        }
    })
    .finally(() => { btn.disabled = false; btn.innerHTML = 'Fungura konti'; });
}

document.addEventListener('DOMContentLoaded', function() {
    // 1. Hook up #articleImageCarousel slide counter
    const articleCarousel = document.getElementById('articleImageCarousel');
    if (articleCarousel) {
        articleCarousel.addEventListener('slid.bs.carousel', function (e) {
            const counter = document.getElementById('articleImageCarousel_counter');
            const total = articleCarousel.querySelectorAll('.carousel-item').length;
            if (counter) counter.innerText = (e.to + 1) + ' / ' + total;
        });
    }

    // 2. Auto-bundle multiple images inside article content into a unified carousel with Next/Back buttons
    const articleBody = document.querySelector('.article-body');
    if (articleBody) {
        let carouselCounter = 1;

        function buildCarouselFromImgs(imgs, targetNode) {
            if (!imgs || imgs.length <= 1) return;

            const carouselId = 'contentCarousel_' + (carouselCounter++);
            let indicatorsHtml = '';
            let slidesHtml = '';

            imgs.forEach((img, i) => {
                const active = i === 0 ? 'active' : '';
                const src = img.getAttribute('src');
                const alt = img.getAttribute('alt') || '';
                const fig = img.closest('figure');
                const figcaption = fig ? (fig.querySelector('figcaption')?.textContent?.trim() || '') : '';
                const caption = figcaption || img.getAttribute('data-caption') || img.getAttribute('title') || alt || '';

                indicatorsHtml += `<button type="button" data-bs-target="#${carouselId}" data-bs-slide-to="${i}" class="${active}" aria-label="Ifoto ${i + 1}"></button>`;

                slidesHtml += `
                    <div class="carousel-item ${active}" style="height: 100%;">
                        <a href="${src}" target="_blank" rel="noopener" class="d-block w-100 h-100 text-center">
                            <img src="${src}" class="d-block w-100" style="width: 100%; height: 100%; aspect-ratio: 16 / 9; max-height: 520px; object-fit: cover;" alt="${alt}" loading="lazy">
                        </a>
                        ${(caption && caption.length > 0) ? `
                        <div class="carousel-caption-overlay position-absolute bottom-0 start-0 w-100" style="background: linear-gradient(to top, rgba(0,0,0,0.92) 0%, rgba(0,0,0,0.55) 70%, transparent 100%); padding: 30px 16px 14px 16px; pointer-events: none; z-index: 2;">
                            <p class="mb-0 text-white text-center" style="font-size: 0.88rem; font-weight: 500; text-shadow: 0 1px 3px rgba(0,0,0,0.9); margin: 0 auto; max-width: 95%;">
                                <i class="fa fa-camera me-2 text-warning opacity-90" style="font-size: 0.85rem;"></i>${caption}
                            </p>
                        </div>` : ''}
                    </div>
                `;
            });

            const carouselWrapper = document.createElement('div');
            carouselWrapper.className = 'article-content-carousel my-4 position-relative';
            carouselWrapper.innerHTML = `
                <div id="${carouselId}" class="carousel slide position-relative" data-bs-ride="carousel" data-bs-interval="5000">
                    <span class="badge bg-dark bg-opacity-75 text-white position-absolute top-0 end-0 m-3 px-3 py-1 rounded-pill shadow-sm" style="z-index: 4; font-size: 0.78rem;">
                        <i class="fa fa-images me-1"></i> <span id="${carouselId}_counter">1 / ${imgs.length}</span>
                    </span>
                    <div class="carousel-indicators" style="margin-bottom: 6px; z-index: 2;">
                        ${indicatorsHtml}
                    </div>
                    <div class="carousel-inner rounded shadow-sm bg-dark" style="aspect-ratio: 16 / 9; max-height: 520px; overflow: hidden;">
                        ${slidesHtml}
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#${carouselId}" data-bs-slide="prev" style="width: 10%; background: linear-gradient(90deg, rgba(0,0,0,0.4), transparent); opacity: 0.9; z-index: 3;" aria-label="Ibanjirije">
                        <div class="d-flex align-items-center justify-content-center rounded-circle shadow" style="width: 44px; height: 44px; background: rgba(0,0,0,0.65); backdrop-filter: blur(4px);">
                            <i class="fa fa-chevron-left text-white" style="font-size: 18px;"></i>
                        </div>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#${carouselId}" data-bs-slide="next" style="width: 10%; background: linear-gradient(270deg, rgba(0,0,0,0.4), transparent); opacity: 0.9; z-index: 3;" aria-label="Iyakurikiyeho">
                        <div class="d-flex align-items-center justify-content-center rounded-circle shadow" style="width: 44px; height: 44px; background: rgba(0,0,0,0.65); backdrop-filter: blur(4px);">
                            <i class="fa fa-chevron-right text-white" style="font-size: 18px;"></i>
                        </div>
                    </button>
                </div>
            `;

            targetNode.parentNode.replaceChild(carouselWrapper, targetNode);

            const cEl = document.getElementById(carouselId);
            if (cEl && window.bootstrap && window.bootstrap.Carousel) {
                new bootstrap.Carousel(cEl, { interval: 5000, ride: 'carousel' });
                cEl.addEventListener('slid.bs.carousel', function (e) {
                    const cnt = document.getElementById(carouselId + '_counter');
                    if (cnt) cnt.innerText = (e.to + 1) + ' / ' + imgs.length;
                });
            }
        }

        // 1. Find paragraphs containing multiple img tags
        const allParagraphs = Array.from(articleBody.querySelectorAll('p'));
        allParagraphs.forEach(p => {
            const imgs = Array.from(p.querySelectorAll('img'));
            if (imgs.length > 1) {
                buildCarouselFromImgs(imgs, p);
            }
        });

        // Find consecutive paragraphs each containing only an image
        const pTags = Array.from(articleBody.querySelectorAll('p'));
        let group = [];
        pTags.forEach(p => {
            const pImgs = p.querySelectorAll('img');
            const pText = p.textContent.trim();
            if (pImgs.length === 1 && pText === '') {
                group.push({ p: p, img: pImgs[0] });
            } else {
                if (group.length > 1) {
                    const gImgs = group.map(g => g.img);
                    const anchor = group[0].p;
                    for (let k = 1; k < group.length; k++) {
                        group[k].p.remove();
                    }
                    buildCarouselFromImgs(gImgs, anchor);
                }
                group = [];
            }
        });
        if (group.length > 1) {
            const gImgs = group.map(g => g.img);
            const anchor = group[0].p;
            for (let k = 1; k < group.length; k++) {
                group[k].p.remove();
            }
            buildCarouselFromImgs(gImgs, anchor);
        }
    }
    const toggleBtn = document.getElementById('toggle-comments-btn');
    const commentsWrapper = document.getElementById('comments-wrapper');
    const toggleIcon = document.getElementById('toggle-comments-icon');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const isHidden = commentsWrapper.style.display === 'none';
            commentsWrapper.style.display = isHidden ? 'block' : 'none';
            toggleIcon.classList.toggle('fa-chevron-down', !isHidden);
            toggleIcon.classList.toggle('fa-chevron-up', isHidden);
        });
    }

    const commentInput = document.getElementById('comment_content');
    const commentActions = document.getElementById('comment-actions');
    if (commentInput) {
        commentInput.addEventListener('focus', function() {
            commentActions.classList.remove('d-none');
            commentActions.classList.add('d-flex');
        });
        document.getElementById('cancel-comment-btn')?.addEventListener('click', function() {
            commentInput.value = '';
            commentInput.style.height = 'auto';
            commentActions.classList.add('d-none');
            commentActions.classList.remove('d-flex');
        });
    }
});

function toggleLike(articleId) {
    if (!IS_LOGGED_IN) { showAuthModal('login'); return; }
    const btn = document.getElementById('like-btn');
    const icon = document.getElementById('like-icon');
    const countSpan = document.getElementById('likes-count');
    fetch(`/article/${articleId}/like`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            countSpan.innerText = data.likes_count;
            if (data.liked) {
                btn.classList.replace('btn-light','btn-danger'); btn.classList.add('text-white');
                icon.classList.replace('text-secondary','text-white');
            } else {
                btn.classList.replace('btn-danger','btn-light'); btn.classList.remove('text-white');
                icon.classList.replace('text-white','text-secondary');
            }
        }
    });
}

function submitComment(e, articleId) {
    e.preventDefault();
    if (!IS_LOGGED_IN) { showAuthModal('login'); return; }
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';
    const content = document.getElementById('comment_content').value;
    fetch(`/article/${articleId}/comment`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ content })
    })
    .then(async r => {
        const data = await r.json().catch(() => ({}));
        if (!r.ok) {
            if (r.status === 429) {
                alert('Watanze ibitekerezo byinshi vuba. Tegereza gato mbere yo kongera.');
            } else {
                alert(data.message || 'Habaye ikibazo, ongera ugerageze.');
            }
            return;
        }
        if (data.success) {
            if (data.pending) {
                alert(data.message);
            } else if (data.comment) {
                document.getElementById('comments-count').innerText = data.count;
                document.getElementById('no-comments-msg')?.remove();
                const container = document.getElementById('comments-container');
                const html = `
                  <div class="d-flex gap-3 mb-4 comment-item" style="animation:slideIn 0.3s ease-out;">
                    <div class="flex-shrink-0">
                      <div class="rounded-circle shadow-sm" style="width:40px;height:40px;background:linear-gradient(135deg,#1a56db,#1e3a5f);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;">${data.comment.guest_name.charAt(0).toUpperCase()}</div>
                    </div>
                    <div class="flex-grow-1">
                      <div class="d-flex align-items-center mb-1">
                        <span class="fw-bold text-dark me-2" style="font-size:14px;">${data.comment.guest_name}</span>
                        <span class="text-muted" style="font-size:12px;">Ubu ubu</span>
                      </div>
                      <p class="mb-0 text-dark" style="font-size:14.5px;line-height:1.6;">${data.comment.content.replace(/\n/g,'<br>')}</p>
                    </div>
                  </div>`;
                container.insertAdjacentHTML('afterbegin', html);
            }
            document.getElementById('comment_content').value = '';
            document.getElementById('comment_content').style.height = 'auto';
            document.getElementById('comment-actions').classList.add('d-none');
            document.getElementById('comment-actions').classList.remove('d-flex');
        }
    })
    .catch(err => {
        alert('Habaye ikibazo mu kohereza igitekerezo.');
    })
    .finally(() => { btn.disabled = false; btn.innerHTML = 'Ohereza'; });
}

// ==========================================
// Reading Progress Bar
// ==========================================
window.addEventListener('scroll', function() {
    const article = document.querySelector('article.content-area');
    if (!article) return;
    const rect = article.getBoundingClientRect();
    const scrollTop = window.scrollY || document.documentElement.scrollTop;
    const articleTop = rect.top + scrollTop;
    const articleHeight = article.offsetHeight;
    const windowHeight = window.innerHeight;
    
    const scrolled = scrollTop - articleTop;
    const scrollable = articleHeight - windowHeight;
    let percent = 0;
    if (scrollable > 0) {
        percent = Math.min(100, Math.max(0, (scrolled / scrollable) * 100));
    }
    const bar = document.getElementById('readingProgressBar');
    if (bar) bar.style.width = percent + '%';
}, { passive: true });

// ==========================================
// Font Size Adjuster Controls
// ==========================================
function setFontSize(size) {
    const body = document.querySelector('.article-body');
    if (!body) return;
    
    document.querySelectorAll('.font-btn').forEach(b => {
        b.classList.remove('btn-secondary', 'text-white');
        b.classList.add('btn-outline-secondary');
    });

    if (size === 'sm') {
        body.style.fontSize = '15px';
        body.style.lineHeight = '1.75';
        const b = document.getElementById('btn-font-sm');
        if (b) { b.classList.remove('btn-outline-secondary'); b.classList.add('btn-secondary', 'text-white'); }
    } else if (size === 'lg') {
        body.style.fontSize = '20px';
        body.style.lineHeight = '1.95';
        const b = document.getElementById('btn-font-lg');
        if (b) { b.classList.remove('btn-outline-secondary'); b.classList.add('btn-secondary', 'text-white'); }
    } else {
        body.style.fontSize = '17px';
        body.style.lineHeight = '1.85';
        const b = document.getElementById('btn-font-md');
        if (b) { b.classList.remove('btn-outline-secondary'); b.classList.add('btn-secondary', 'text-white'); }
        size = 'md';
    }
    try {
        localStorage.setItem('star_article_font_size', size);
    } catch(e) {}
}

document.addEventListener('DOMContentLoaded', function() {
    try {
        const saved = localStorage.getItem('star_article_font_size');
        if (saved) setFontSize(saved);
    } catch(e) {}
});

// ==========================================
// Copy Link & Native Share
// ==========================================
function copyArticleLink(url) {
    const btn = document.getElementById('copyLinkBtn');
    const text = document.getElementById('copyLinkText');
    const icon = document.getElementById('copyLinkIcon');
    
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(showSuccess).catch(() => fallbackPrompt(url));
    } else {
        fallbackPrompt(url);
    }

    function showSuccess() {
        if (text) text.innerText = 'Wakoporowe!';
        if (icon) icon.className = 'fa fa-check text-success';
        if (btn) btn.classList.add('btn-success', 'text-white');
        setTimeout(() => {
            if (text) text.innerText = 'Koporora';
            if (icon) icon.className = 'fa fa-link text-secondary';
            if (btn) btn.classList.remove('btn-success', 'text-white');
        }, 2500);
    }

    function fallbackPrompt(link) {
        prompt('Koporora umurongo w\'iyi nkuru:', link);
    }
}

function nativeShare(title, url) {
    if (navigator.share) {
        navigator.share({
            title: title,
            url: url
        }).catch(() => {});
    } else {
        copyArticleLink(url);
    }
}

// ==========================================
// Native Web Speech Audio News Reader
// ==========================================
let synth = ('speechSynthesis' in window) ? window.speechSynthesis : null;
let audioUtterance = null;
let isAudioPlaying = false;
let isAudioPaused = false;
let audioSpeed = 1.0;

function toggleAudioReader() {
    if (!synth) {
        alert('Mudasobwa cyangwa telefoni yawe ntabwo ishyigikiye gusoma mu majwi (Speech synthesis not supported).');
        return;
    }

    if (isAudioPlaying && !isAudioPaused) {
        synth.pause();
        isAudioPaused = true;
        updateAudioUI('paused');
        return;
    }

    if (isAudioPaused) {
        synth.resume();
        isAudioPaused = false;
        updateAudioUI('playing');
        return;
    }

    // Extract article text
    const title = document.querySelector('.article-title')?.innerText || '';
    const lead = document.querySelector('.lead')?.innerText || '';
    const bodyText = document.querySelector('.article-body')?.innerText || '';
    const fullText = (title + '. ' + lead + '. ' + bodyText).trim();

    if (!fullText) return;

    synth.cancel();
    audioUtterance = new SpeechSynthesisUtterance(fullText);
    audioUtterance.rate = audioSpeed;
    
    // Attempt best available regional/language voice
    const voices = synth.getVoices();
    const voice = voices.find(v => v.lang.startsWith('sw') || v.lang.startsWith('rw') || v.lang.startsWith('en'));
    if (voice) audioUtterance.voice = voice;

    audioUtterance.onstart = function() {
        isAudioPlaying = true;
        isAudioPaused = false;
        updateAudioUI('playing');
    };

    audioUtterance.onend = function() {
        isAudioPlaying = false;
        isAudioPaused = false;
        updateAudioUI('stopped');
    };

    audioUtterance.onerror = function() {
        isAudioPlaying = false;
        isAudioPaused = false;
        updateAudioUI('stopped');
    };

    synth.speak(audioUtterance);
}

function stopAudioReader() {
    if (synth) synth.cancel();
    isAudioPlaying = false;
    isAudioPaused = false;
    updateAudioUI('stopped');
}

function cycleAudioSpeed() {
    const speeds = [1.0, 1.25, 1.5, 0.85];
    const idx = speeds.indexOf(audioSpeed);
    audioSpeed = speeds[(idx + 1) % speeds.length];
    const speedText = document.getElementById('audioSpeedText');
    if (speedText) speedText.innerText = audioSpeed + 'x';
    if (audioUtterance && isAudioPlaying) {
        const wasPlaying = !isAudioPaused;
        stopAudioReader();
        if (wasPlaying) toggleAudioReader();
    }
}

function updateAudioUI(state) {
    const playIcon = document.getElementById('audioPlayIcon');
    const statusText = document.getElementById('audioStatusText');
    const liveBadge = document.getElementById('audioLiveBadge');
    const stopBtn = document.getElementById('audioStopBtn');

    if (state === 'playing') {
        if (playIcon) playIcon.className = 'fa fa-pause text-white';
        if (statusText) statusText.innerText = 'Irimo gusoma iyi nkuru...';
        if (liveBadge) liveBadge.classList.remove('d-none');
        if (stopBtn) stopBtn.classList.remove('d-none');
    } else if (state === 'paused') {
        if (playIcon) playIcon.className = 'fa fa-play text-white';
        if (statusText) statusText.innerText = 'Yahagaze akanya gato (Paused)';
        if (liveBadge) liveBadge.classList.add('d-none');
    } else {
        if (playIcon) playIcon.className = 'fa fa-play text-white';
        if (statusText) statusText.innerText = 'Kanda hano wumve iyi nkuru isomwa mu majwi';
        if (liveBadge) liveBadge.classList.add('d-none');
        if (stopBtn) stopBtn.classList.add('d-none');
    }
}

window.addEventListener('beforeunload', function() {
    if (synth) synth.cancel();
});
</script>

</x-layout>