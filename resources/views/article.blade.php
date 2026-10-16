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
              <a href="{{ route('frontend.category', $article->category->slug) }}" class="text-primary text-decoration-none fw-semibold">
                {{ $article->category->name }}
              </a>
            </li>
            @endif
            <li class="breadcrumb-item active text-truncate" style="max-width:200px;" aria-current="page">{{ $article->title }}</li>
          </ol>
        </nav>

        <!-- Article header -->
        <header class="article-header">
          @if($article->category)
          <a href="{{ route('frontend.category', $article->category->slug) }}" class="text-uppercase fw-bold text-primary text-decoration-none d-inline-block mb-2" style="font-size: 0.82rem; letter-spacing: 0.5px;">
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

        <!-- Article body with in-content mixed ad -->
        @php
            $rawContent = $article->content ?? '';
            $inArticleAd = trim(view('components.ad-space', ['position' => 'mid-article'])->render());
            
            if (!empty($inArticleAd)) {
                $pParts = preg_split('/(<\/p>)/i', $rawContent, -1, PREG_SPLIT_DELIM_CAPTURE);
                $pIndex = 0;
                $injected = false;
                $processedContent = '';

                $pTotal = 0;
                for ($k = 1; $k < count($pParts); $k += 2) {
                    $pTotal++;
                }

                $targetIndex = $pTotal >= 3 ? 2 : 1;

                for ($k = 0; $k < count($pParts); $k++) {
                    $processedContent .= $pParts[$k];
                    if (strcasecmp($pParts[$k], '</p>') === 0) {
                        $pIndex++;
                        if ($pIndex === $targetIndex && !$injected) {
                            $processedContent .= '<div class="my-4 in-article-ad w-100">' . $inArticleAd . '</div>';
                            $injected = true;
                        }
                    }
                }

                if (!$injected) {
                    $processedContent .= '<div class="my-4 in-article-ad w-100">' . $inArticleAd . '</div>';
                }
            } else {
                $processedContent = $rawContent;
            }
        @endphp

        <div class="article-body mb-4">
          {!! $processedContent !!}
        </div>

        <!-- Additional Images Gallery -->
        @if($article->images->isNotEmpty())
        <div class="article-gallery mb-4">
  <h6 class="fw-bold mb-3">Andi Mafoto</h6>
  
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

        {{-- Mobile in-content ad banner right after article reading --}}
        <div class="my-4 d-block d-lg-none">
          <x-ad-space position="sidebar-top" />
        </div>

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
            <button type="button" onclick="copyArticleLink('{{ route('frontend.article', $article->slug) }}')" class="btn btn-sm btn-light border fw-bold d-flex align-items-center gap-1 px-3 py-2 shadow-sm" id="copyLinkBtn" style="border-radius: 20px; font-size: 13px;" title="Copy Link">
              <i class="fa fa-link text-secondary" id="copyLinkIcon"></i> <span id="copyLinkText">Copy</span>
            </button>
          </div>
        </div>

        {{-- ================= RELATED ARTICLES / INKURU ZIFITANYE ISANO ================= --}}
        @if(isset($relatedArticles) && $relatedArticles->isNotEmpty())
        <section class="related-articles-section mb-4 pt-2">
          <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
            <h5 class="fw-bold mb-0 text-dark" style="font-size: 1.15rem; letter-spacing: -0.3px;">
              Inkuru Zifitanye Isano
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
                  </div>
                  <div class="card-body p-3 d-flex flex-column">
                    @if($rel->category)
                    <span class="text-uppercase fw-bold text-primary mb-1 d-inline-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                      {{ $rel->category->name }}
                    </span>
                    @endif
                    <h6 class="card-title fw-bold mb-2" style="font-size: 0.92rem; line-height: 1.4; color: #1e293b; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                      {{ $rel->title }}
                    </h6>
                    <div class="mt-auto text-muted small d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                      <span><i class="fa fa-calendar-alt me-1"></i>{{ $rel->published_rwanda_time }}</span>
                    </div>
                  </div>
                </a>
              </div>
            </div>
            @endforeach
          </div>
        </section>
        @endif

        {{-- Mobile In-Content Ad 2 of 2: between Related Articles & Comments --}}
        <div class="my-4 d-block d-lg-none">
          <x-ad-space position="sidebar-bottom,mid-article" />
        </div>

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
        <!-- Sidebar Top Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="d-none d-lg-block">
          <x-ad-space position="sidebar-top" />
        </div>
        <div class="widget mt-4">
          <div class="widget-header">Amakuru agezweho</div>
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
        <!-- Sidebar Bottom Ad (Desktop/Laptop only, on mobile it's in-content) -->
        <div class="mt-4 d-none d-lg-block">
          <x-ad-space position="sidebar-bottom" />
        </div>
      </div>
    </div><!-- /sidebar -->
  </div>
</div>

{{-- READER AUTH MODAL --}}
{{-- READER AUTH MODAL (CLEAN MODERN PURE-WHITE DESIGN) --}}
<style>
  #readerLoginModal .modal-content {
    background: #ffffff !important;
    border-radius: 28px;
    border: none;
    box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.25), 0 0 1px 1px rgba(0, 0, 0, 0.04);
    overflow: hidden;
  }

  .auth-card-title {
    font-size: 26px;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.5px;
  }

  .auth-segment-wrap {
    background: #f1f5f9;
    border-radius: 9999px;
    padding: 3px;
    display: inline-flex;
    align-items: center;
    border: 1px solid #e2e8f0;
  }

  .auth-segment-btn {
    border: none;
    background: transparent;
    padding: 6px 16px;
    font-size: 12.5px;
    font-weight: 600;
    color: #64748b;
    border-radius: 9999px;
    transition: all 0.2s ease;
    cursor: pointer;
    white-space: nowrap;
    line-height: 1.2;
  }

  .auth-segment-btn.active {
    background: #ffffff;
    color: #0f172a;
    font-weight: 700;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  }

  .auth-clean-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #475569;
    margin-bottom: 6px;
  }

  .auth-clean-input-wrap {
    position: relative;
    display: flex;
    align-items: center;
    border-bottom: 2px solid #e2e8f0;
    padding: 4px 0 8px 0;
    transition: border-color 0.25s ease;
  }

  .auth-clean-input-wrap:focus-within {
    border-bottom-color: #0f2b5c;
  }

  .auth-clean-icon {
    color: #94a3b8;
    font-size: 15px;
    width: 20px;
    flex-shrink: 0;
    transition: color 0.2s ease;
  }

  .auth-clean-input-wrap:focus-within .auth-clean-icon {
    color: #0f2b5c;
  }

  .auth-clean-input {
    border: none !important;
    outline: none !important;
    background: transparent !important;
    width: 100%;
    font-size: 14.5px;
    color: #0f172a;
    padding: 0 10px;
    font-family: inherit;
    font-weight: 500;
    box-shadow: none !important;
  }

  .auth-clean-input::placeholder {
    color: #94a3b8;
    font-size: 13px;
    font-weight: 400;
  }

  .auth-clean-input::-ms-reveal,
  .auth-clean-input::-ms-clear,
  input::-ms-reveal,
  input::-ms-clear {
    display: none !important;
    width: 0 !important;
    height: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
  }

  .auth-clean-eye {
    border: none;
    background: transparent;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px 6px;
    font-size: 14px;
    flex-shrink: 0;
    transition: color 0.2s ease;
  }

  .auth-clean-eye:hover {
    color: #0f2b5c;
  }

  .auth-clean-forgot {
    font-size: 12px;
    color: #64748b;
    text-decoration: none;
    transition: color 0.2s;
  }

  .auth-clean-forgot:hover {
    color: #0f2b5c;
    text-decoration: underline;
  }

  .auth-clean-btn {
    width: 100%;
    border-radius: 9999px;
    padding: 13px 24px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    border: none;
    background: #0f2b5c;
    color: #ffffff;
    cursor: pointer;
    transition: all 0.25s ease;
    box-shadow: 0 4px 14px rgba(15, 43, 92, 0.22);
  }

  .auth-clean-btn:hover {
    background: #173b75;
    transform: translateY(-1px);
    box-shadow: 0 8px 22px rgba(15, 43, 92, 0.32);
  }

  .auth-clean-btn:active {
    transform: translateY(0);
  }

  .auth-clean-footer {
    border-top: 1px solid #f1f5f9;
  }

  .auth-clean-switch {
    color: #0f2b5c !important;
    font-weight: 700 !important;
  }

  .auth-clean-switch:hover {
    text-decoration: underline !important;
  }

  .auth-otp-input {
    font-family: 'Courier New', Courier, monospace !important;
    font-size: 28px !important;
    font-weight: 800 !important;
    letter-spacing: 14px !important;
    text-align: center !important;
    padding-left: 18px !important;
    color: #0f2b5c !important;
    background: #f8fafc !important;
    border: 2px dashed #0f2b5c !important;
    border-radius: 12px !important;
    padding-top: 10px !important;
    padding-bottom: 10px !important;
  }

  .auth-otp-input:focus {
    background: #ffffff !important;
    border-style: solid !important;
    box-shadow: 0 0 0 4px rgba(15, 43, 92, 0.12) !important;
  }
</style>

<div class="modal fade" id="readerLoginModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width:440px;">
    <div class="modal-content border-0 position-relative p-4 p-sm-5">
      
      {{-- Close Button --}}
      <button type="button" class="btn-close position-absolute top-0 end-0 m-3 shadow-none" data-bs-dismiss="modal" aria-label="Funga" style="font-size: 12px; z-index: 10;"></button>
      
      {{-- Brand & Header --}}
      <div class="text-center pt-2 mb-3">
        <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" style="height: 42px; object-fit: contain;" class="mb-2">
        <h3 class="auth-card-title mb-1" id="authModalTitle">Injira</h3>
        <p class="text-muted small mb-0" id="authModalSubtitle">Injira muri konti yawe ya Star News</p>
      </div>

      {{-- Segmented Pill Nav --}}
      <div class="d-flex justify-content-center mb-4" id="authSegmentNav">
        <div class="auth-segment-wrap">
          <button type="button" class="auth-segment-btn active" id="login-tab-btn" onclick="switchAuthTab('login')">Injira</button>
          <button type="button" class="auth-segment-btn" id="register-tab-btn" onclick="switchAuthTab('register')">Fungura konti</button>
        </div>
      </div>

      <div class="tab-content">
        {{-- LOGIN TAB --}}
        <div class="tab-pane fade show active" id="loginTab" role="tabpanel">
          <div id="login-error" class="alert alert-danger py-2 small d-none" style="border-radius: 10px;"></div>
          
          <form id="login-form" onsubmit="readerLogin(event)">
            <div class="auth-field-group mb-3">
              <label class="auth-clean-label">Imeli</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-envelope auth-clean-icon"></i>
                <input type="email" name="email" class="auth-clean-input" placeholder="Andika imeli yawe" required autocomplete="email">
              </div>
            </div>

            <div class="auth-field-group mb-2">
              <label class="auth-clean-label">Ijambo banga</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-lock auth-clean-icon"></i>
                <input type="password" name="password" id="loginPasswordInput" class="auth-clean-input" placeholder="Andika ijambo banga" required autocomplete="current-password">
                <button type="button" class="auth-clean-eye" onclick="togglePasswordVisibility('loginPasswordInput', this)" aria-label="Erekana ijambo banga">
                  <i class="fa fa-eye-slash"></i>
                </button>
              </div>
            </div>

            <div class="d-flex justify-content-end mb-4">
              <a href="#" onclick="switchAuthTab('forgot'); return false;" class="auth-clean-forgot">Wibagiwe ijambo banga?</a>
            </div>

            <button type="submit" id="login-submit-btn" class="auth-clean-btn">INJIRA</button>

            <div class="auth-clean-footer text-center mt-4 pt-3">
              <span class="text-muted small">Nta konti ufite?</span>
              <button type="button" class="btn btn-link p-0 ms-1 fw-bold text-decoration-none small auth-clean-switch" onclick="switchAuthTab('register')">Fungura konti</button>
            </div>
          </form>
        </div>

        {{-- REGISTER TAB --}}
        <div class="tab-pane fade" id="registerTab" role="tabpanel">
          <div id="register-error" class="alert alert-danger py-2 small d-none" style="border-radius: 10px;"></div>
          
          <form id="register-form" onsubmit="readerRegister(event)">
            <div class="auth-field-group mb-3">
              <label class="auth-clean-label">Amazina yawe</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-user auth-clean-icon"></i>
                <input type="text" name="name" class="auth-clean-input" placeholder="Andika amazina yawe" required autocomplete="name">
              </div>
            </div>

            <div class="auth-field-group mb-3">
              <label class="auth-clean-label">Imeli</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-envelope auth-clean-icon"></i>
                <input type="email" name="email" class="auth-clean-input" placeholder="Andika imeli yawe" required autocomplete="email">
              </div>
            </div>

            <div class="auth-field-group mb-3">
              <label class="auth-clean-label">Ijambo banga (nibura 8)</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-lock auth-clean-icon"></i>
                <input type="password" name="password" id="registerPasswordInput" class="auth-clean-input" placeholder="Andika ijambo banga (nibura 8)" required minlength="8" autocomplete="new-password">
                <button type="button" class="auth-clean-eye" onclick="togglePasswordVisibility('registerPasswordInput', this)" aria-label="Erekana ijambo banga">
                  <i class="fa fa-eye-slash"></i>
                </button>
              </div>
            </div>

            <div class="auth-field-group mb-4">
              <label class="auth-clean-label">Emeza ijambo banga</label>
              <div class="auth-clean-input-wrap">
                <i class="fa fa-check-circle auth-clean-icon"></i>
                <input type="password" name="password_confirmation" id="registerPasswordConfirmInput" class="auth-clean-input" placeholder="Ongera wandike ijambo banga" required autocomplete="new-password">
                <button type="button" class="auth-clean-eye" onclick="togglePasswordVisibility('registerPasswordConfirmInput', this)" aria-label="Erekana ijambo banga">
                  <i class="fa fa-eye-slash"></i>
                </button>
              </div>
            </div>

            <button type="submit" id="register-submit-btn" class="auth-clean-btn">FUNGURA KONTI</button>

            <div class="auth-clean-footer text-center mt-4 pt-3">
              <span class="text-muted small">Usanzwe ufite konti?</span>
              <button type="button" class="btn btn-link p-0 ms-1 fw-bold text-decoration-none small auth-clean-switch" onclick="switchAuthTab('login')">Injira</button>
            </div>
          </form>
        </div>

        {{-- FORGOT PASSWORD TAB --}}
        <div class="tab-pane fade" id="forgotTab" role="tabpanel">
          <div id="forgot-error" class="alert alert-danger py-2 small d-none" style="border-radius: 10px;"></div>

          <!-- Step 1: Request OTP -->
          <div id="forgot-step1">
            <form id="forgot-step1-form" onsubmit="readerRequestOtp(event)">
              <div class="auth-field-group mb-3">
                <label class="auth-clean-label">Imeli yawe</label>
                <div class="auth-clean-input-wrap">
                  <i class="fa fa-envelope auth-clean-icon"></i>
                  <input type="email" id="forgot-email-input" name="email" class="auth-clean-input" placeholder="Andika imeli yawe ya Star News" required autocomplete="email">
                </div>
              </div>

              <button type="submit" id="forgot-step1-btn" class="auth-clean-btn">OHEREZA KODE (OTP)</button>

              <div class="auth-clean-footer text-center mt-4 pt-3">
                <button type="button" class="btn btn-link p-0 fw-bold text-decoration-none small auth-clean-switch" onclick="switchAuthTab('login')">
                  <i class="fa fa-arrow-left me-1"></i> Subira Kwinjira
                </button>
              </div>
            </form>
          </div>

          <!-- Step 2: Verify OTP Only -->
          <div id="forgot-step2" class="d-none">
            <form id="forgot-step2-form" onsubmit="readerVerifyOtp(event)">
              <div class="auth-field-group mb-4">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="auth-clean-label mb-0">Kode y'imibare 4 (OTP)</label>
                  <span class="text-danger small fw-semibold" style="font-size: 11px;">Iramara iminota 15</span>
                </div>
                <div class="mt-2">
                  <input type="text" id="forgotOtpInput" name="otp" maxlength="4" pattern="[0-9]{4}" inputmode="numeric" class="form-control auth-otp-input w-100" placeholder="----" required autocomplete="one-time-code">
                </div>
                <div class="text-muted small mt-2 text-center" style="font-size: 12.5px;">
                  Andika kode y'imibare 4 yohererejwe kuri imeli yawe.
                </div>
              </div>

              <button type="submit" id="forgot-step2-btn" class="auth-clean-btn">EMEZA KODE (VERIFY OTP)</button>

              <div class="auth-clean-footer text-center mt-4 pt-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-link p-0 text-muted small text-decoration-none" onclick="forgotBackToStep1()">
                  <i class="fa fa-arrow-left me-1"></i> Hindura imeli
                </button>
                <button type="button" class="btn btn-link p-0 fw-bold text-decoration-none small auth-clean-switch" onclick="switchAuthTab('login')">
                  Injira
                </button>
              </div>
            </form>
          </div>

          <!-- Step 3: Enter New Password (ONLY SHOWN IF CORRECT OTP IS ENTERED) -->
          <div id="forgot-step3" class="d-none">
            <form id="forgot-step3-form" onsubmit="readerResetPassword(event)">
              <div class="alert alert-success py-2 small mb-3 text-center" style="border-radius: 8px;">
                <i class="fa fa-check-circle me-1"></i> Kode yemejwe neza! Ubu shyiraho ijambo banga rishya.
              </div>

              <div class="auth-field-group mb-3">
                <label class="auth-clean-label">Ijambo banga rishya (nibura 8)</label>
                <div class="auth-clean-input-wrap">
                  <i class="fa fa-lock auth-clean-icon"></i>
                  <input type="password" id="forgotPasswordInput" name="password" minlength="8" class="auth-clean-input" placeholder="Andika ijambo banga rishya" required autocomplete="new-password">
                  <button type="button" class="auth-clean-eye" onclick="togglePasswordVisibility('forgotPasswordInput', this)" aria-label="Erekana ijambo banga">
                    <i class="fa fa-eye-slash"></i>
                  </button>
                </div>
              </div>

              <div class="auth-field-group mb-4">
                <label class="auth-clean-label">Emeza ijambo banga</label>
                <div class="auth-clean-input-wrap">
                  <i class="fa fa-check-circle auth-clean-icon"></i>
                  <input type="password" id="forgotPasswordConfirmInput" name="password_confirmation" minlength="8" class="auth-clean-input" placeholder="Ongera wandike ijambo banga" required autocomplete="new-password">
                  <button type="button" class="auth-clean-eye" onclick="togglePasswordVisibility('forgotPasswordConfirmInput', this)" aria-label="Erekana ijambo banga">
                    <i class="fa fa-eye-slash"></i>
                  </button>
                </div>
              </div>

              <button type="submit" id="forgot-step3-btn" class="auth-clean-btn">HINDURA IJAMBO BANGA</button>

              <div class="auth-clean-footer text-center mt-4 pt-3 d-flex justify-content-between align-items-center">
                <button type="button" class="btn btn-link p-0 text-muted small text-decoration-none" onclick="forgotBackToStep2()">
                  <i class="fa fa-arrow-left me-1"></i> Subira inyuma
                </button>
                <button type="button" class="btn btn-link p-0 fw-bold text-decoration-none small auth-clean-switch" onclick="switchAuthTab('login')">
                  Injira
                </button>
              </div>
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

function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        if (icon) { icon.classList.remove('fa-eye-slash'); icon.classList.add('fa-eye'); }
    } else {
        input.type = 'password';
        if (icon) { icon.classList.remove('fa-eye'); icon.classList.add('fa-eye-slash'); }
    }
}

function switchAuthTab(tab) {
    const navWrap = document.getElementById('authSegmentNav');
    const loginBtn = document.getElementById('login-tab-btn');
    const registerBtn = document.getElementById('register-tab-btn');
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');
    const forgotTab = document.getElementById('forgotTab');
    const title = document.getElementById('authModalTitle');
    const subtitle = document.getElementById('authModalSubtitle');

    if (tab === 'forgot') {
        if (navWrap) navWrap.classList.add('d-none');
        if (loginTab) loginTab.classList.remove('show', 'active');
        if (registerTab) registerTab.classList.remove('show', 'active');
        if (forgotTab) forgotTab.classList.add('show', 'active');
        if (title) title.textContent = 'Guhindura ijambo banga';
        if (subtitle) subtitle.textContent = 'Kode y\'imibare 4 yohererezwa kuri imeli yawe';
        forgotBackToStep1();
    } else if (tab === 'register') {
        if (navWrap) navWrap.classList.remove('d-none');
        if (loginBtn) loginBtn.classList.remove('active');
        if (registerBtn) registerBtn.classList.add('active');
        if (loginTab) loginTab.classList.remove('show', 'active');
        if (forgotTab) forgotTab.classList.remove('show', 'active');
        if (registerTab) registerTab.classList.add('show', 'active');
        if (title) title.textContent = 'Fungura konti';
        if (subtitle) subtitle.textContent = 'Iyandikishe kugira ngo usangize abandi ibitekerezo';
    } else {
        if (navWrap) navWrap.classList.remove('d-none');
        if (registerBtn) registerBtn.classList.remove('active');
        if (loginBtn) loginBtn.classList.add('active');
        if (registerTab) registerTab.classList.remove('show', 'active');
        if (forgotTab) forgotTab.classList.remove('show', 'active');
        if (loginTab) loginTab.classList.add('show', 'active');
        if (title) title.textContent = 'Injira';
        if (subtitle) subtitle.textContent = 'Injira muri konti yawe ya Star News';
    }
}

function showAuthModal(tab) {
    const el = document.getElementById('readerLoginModal');
    const modal = bootstrap.Modal.getOrCreateInstance(el);
    switchAuthTab(tab === 'register' ? 'register' : 'login');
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
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>TEGEREZA...';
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
    .finally(() => { btn.disabled = false; btn.innerHTML = 'INJIRA'; });
}

function readerRegister(e) {
    e.preventDefault();
    const btn = document.getElementById('register-submit-btn');
    const errBox = document.getElementById('register-error');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>TEGEREZA...';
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
            form.reset();
            const loginErrBox = document.getElementById('login-error');
            loginErrBox.textContent = 'Kwiyandikisha byagenze neza! Ubu ushobora kwinjira.';
            loginErrBox.classList.remove('alert-danger', 'd-none');
            loginErrBox.classList.add('alert-success');
            
            switchAuthTab('login');
        } else {
            const msg = res.errors ? Object.values(res.errors).flat().join(' ') : (res.message || 'Habaye ikosa.');
            errBox.textContent = msg;
            errBox.classList.remove('alert-success', 'd-none');
            errBox.classList.add('alert-danger');
        }
    })
    .finally(() => { btn.disabled = false; btn.innerHTML = 'FUNGURA KONTI'; });
}

function forgotShowAlert(msg, isSuccess = false) {
    const errBox = document.getElementById('forgot-error');
    if (!errBox) return;
    errBox.textContent = msg;
    errBox.classList.remove('d-none', 'alert-danger', 'alert-success');
    errBox.classList.add(isSuccess ? 'alert-success' : 'alert-danger');
}

let currentResetEmail = '';
let currentVerifiedOtp = '';

function forgotBackToStep1() {
    const s1 = document.getElementById('forgot-step1');
    const s2 = document.getElementById('forgot-step2');
    const s3 = document.getElementById('forgot-step3');
    const errBox = document.getElementById('forgot-error');
    if (s1) s1.classList.remove('d-none');
    if (s2) s2.classList.add('d-none');
    if (s3) s3.classList.add('d-none');
    if (errBox) errBox.classList.add('d-none');
}

function forgotBackToStep2() {
    const s1 = document.getElementById('forgot-step1');
    const s2 = document.getElementById('forgot-step2');
    const s3 = document.getElementById('forgot-step3');
    const errBox = document.getElementById('forgot-error');
    if (s1) s1.classList.add('d-none');
    if (s2) s2.classList.remove('d-none');
    if (s3) s3.classList.add('d-none');
    if (errBox) errBox.classList.add('d-none');
}

function readerRequestOtp(e) {
    e.preventDefault();
    const btn = document.getElementById('forgot-step1-btn');
    const emailInput = document.getElementById('forgot-email-input');
    const email = emailInput ? emailInput.value.trim() : '';

    if (!email) return;

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>TEGEREZA...';
    document.getElementById('forgot-error').classList.add('d-none');

    fetch('/reader/forgot-password', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: email })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            currentResetEmail = email;
            document.getElementById('forgot-step1').classList.add('d-none');
            document.getElementById('forgot-step2').classList.remove('d-none');
            document.getElementById('forgot-step3').classList.add('d-none');
            forgotShowAlert(res.message, true);
            const otpIn = document.getElementById('forgotOtpInput');
            if (otpIn) { otpIn.value = ''; otpIn.focus(); }
        } else {
            const msg = res.message || (res.errors ? Object.values(res.errors).flat().join(' ') : 'Habaye ikosa.');
            forgotShowAlert(msg, false);
        }
    })
    .catch(() => forgotShowAlert('Habaye ikosa mu gukoresha interineti. Ongera ugerageze.', false))
    .finally(() => { btn.disabled = false; btn.innerHTML = 'OHEREZA KODE (OTP)'; });
}

function readerVerifyOtp(e) {
    if (e) e.preventDefault();
    const btn = document.getElementById('forgot-step2-btn');
    const otpInput = document.getElementById('forgotOtpInput');
    const otp = otpInput ? otpInput.value.trim() : '';

    if (otp.length !== 4) {
        forgotShowAlert('Nyamuneka andika imibare 4 ya kode neza.', false);
        return;
    }

    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>KWEMEZA...';
    }
    document.getElementById('forgot-error').classList.add('d-none');

    fetch('/reader/verify-otp', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify({ email: currentResetEmail, otp: otp })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            currentVerifiedOtp = otp;
            document.getElementById('forgot-step2').classList.add('d-none');
            document.getElementById('forgot-step3').classList.remove('d-none');
            document.getElementById('forgot-error').classList.add('d-none');
            const passIn = document.getElementById('forgotPasswordInput');
            if (passIn) passIn.focus();
        } else {
            const msg = res.message || (res.errors ? Object.values(res.errors).flat().join(' ') : 'Kode wanditse si yo.');
            forgotShowAlert(msg, false);
        }
    })
    .catch(() => forgotShowAlert('Habaye ikosa. Ongera ugerageze.', false))
    .finally(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = 'EMEZA KODE (VERIFY OTP)';
        }
    });
}

function readerResetPassword(e) {
    e.preventDefault();
    const btn = document.getElementById('forgot-step3-btn');
    const form = document.getElementById('forgot-step3-form');
    const data = Object.fromEntries(new FormData(form));

    data.email = currentResetEmail;
    data.otp = currentVerifiedOtp;

    if (data.password !== data.password_confirmation) {
        forgotShowAlert('Amagambo banga yombi ntabwo ahuye.', false);
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>TEGEREZA...';
    document.getElementById('forgot-error').classList.add('d-none');

    fetch('/reader/reset-password', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            forgotShowAlert(res.message, true);
            setTimeout(() => {
                if (res.redirect && res.redirect.indexOf('/admin') !== -1) {
                    window.location.href = res.redirect;
                } else {
                    onAuthSuccess();
                }
            }, 1000);
        } else {
            const msg = res.message || (res.errors ? Object.values(res.errors).flat().join(' ') : 'Habaye ikosa.');
            forgotShowAlert(msg, false);
            btn.disabled = false;
            btn.innerHTML = 'HINDURA IJAMBO BANGA';
        }
    })
    .catch(() => {
        forgotShowAlert('Habaye ikosa. Ongera ugerageze.', false);
        btn.disabled = false;
        btn.innerHTML = 'HINDURA IJAMBO BANGA';
    });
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
        if (text) text.innerText = 'Copied!';
        if (icon) icon.className = 'fa fa-check text-success';
        if (btn) btn.classList.add('btn-success', 'text-white');
        setTimeout(() => {
            if (text) text.innerText = 'Copy';
            if (icon) icon.className = 'fa fa-link text-secondary';
            if (btn) btn.classList.remove('btn-success', 'text-white');
        }, 2500);
    }

    function fallbackPrompt(link) {
        prompt('Copy link:', link);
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

</script>

</x-layout>