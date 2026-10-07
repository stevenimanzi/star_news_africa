<x-layout title="{{ $article->title }}">

<x-seo 
    :title="$article->title" 
    :description="$article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 150)" 
    :image="$article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : asset('images/default-social.jpg')" 
    :url="url()->current()"
    type="article"
    :keywords="$article->seo_keywords"
    :isArticle="true"
    :article="$article"
/>

@php
    $articleImgSrc = $article->featured_image ? (str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image)) : null;
@endphp
@if($articleImgSrc)
    @push('head')
        <link rel="preload" as="image" href="{{ $articleImgSrc }}">
    @endpush
@endif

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

          <div class="article-meta">
            <span class="author">
              <i class="fa fa-user-circle fa-lg text-primary"></i>
              @if($article->user_id)
                <a href="{{ route('frontend.author', $article->user_id) }}" class="text-decoration-none fw-bold" style="color: inherit;">{{ $article->author->name ?? 'Star News' }}</a>
              @else
                {{ $article->author->name ?? 'Star News' }}
              @endif
            </span>
            <span><i class="fa fa-calendar-alt"></i> {{ $article->published_at ? $article->published_at->format('d/m/Y') : $article->created_at->format('d/m/Y') }}</span>
            <span><i class="fa fa-eye"></i> {{ number_format($article->views) }} abasomyi</span>
            <span class="ms-2"><i class="fa fa-clock text-muted"></i> ⏱️ {{ $article->reading_time }} min z'usoma</span>
          </div>
        </header>

        <!-- Featured image -->
        @if ($article->featured_image)
        <div class="article-featured-image" id="featuredImgWrap">
          <img src="{{ str_starts_with($article->featured_image, 'http') ? $article->featured_image : asset('storage/' . $article->featured_image) }}" 
               alt="{{ $article->title }}" 
               loading="eager" 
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
          <div class="row g-3">
            @foreach($article->images as $image)
            <div class="col-6 col-md-4">
              <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank" rel="noopener" class="article-gallery-item d-block rounded overflow-hidden">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $article->title }}" loading="lazy">
              </a>
            </div>
            @endforeach
          </div>
        </div>
        @endif

        <!-- Mid-article Ad -->
        <x-ad-space position="mid-article" />

        <div class="d-flex align-items-center gap-3 flex-wrap py-4 border-top border-bottom mb-4">
          <button id="like-btn" class="btn {{ $userLiked ? 'btn-danger text-white' : 'btn-light' }} shadow-sm" style="border-radius:20px; font-weight:600;" onclick="toggleLike({{ $article->id }})" aria-label="Kunda iyi nkuru">
            <i class="fa fa-heart {{ $userLiked ? 'text-white' : 'text-secondary' }} me-2" id="like-icon"></i><span id="likes-count">{{ $likesCount }}</span>
          </button>

          <button id="bookmark-btn" class="btn {{ $userBookmarked ? 'btn-primary text-white' : 'btn-light' }} shadow-sm" style="border-radius:20px; font-weight:600;" onclick="toggleBookmark({{ $article->id }})">
            <i class="fa fa-bookmark {{ $userBookmarked ? 'text-white' : 'text-secondary' }} me-2" id="bookmark-icon"></i> <span id="bookmark-text">{{ $userBookmarked ? 'Byabitswe' : 'Bika Usome Nyuma' }}</span>
          </button>

          <div class="ms-auto d-flex gap-2">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm" style="border-radius:20px;">
              <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="border-radius:20px;">
              <i class="fab fa-x-twitter"></i> Twitter
            </a>
            <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" style="border-radius:20px;">
              <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
          </div>
        </div>

        <!-- ======================== COMMENTS SECTION ======================== -->
        <section class="comments-section border-top pt-4">
          <div class="d-flex align-items-center mb-4">
            <h5 class="fw-bold mb-0 me-3"><span id="comments-count">{{ $article->comments->count() }}</span> Ibitekerezo</h5>
            <button type="button" class="btn btn-light rounded-circle" id="toggle-comments-btn" title="Reba Ibitekerezo" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
              <i class="fa fa-chevron-down" id="toggle-comments-icon"></i>
            </button>
          </div>

          <div id="comments-wrapper" style="display: none;">

            <!-- Modern Comment Input -->
            <div class="d-flex mb-5">
              <div class="me-3">
                <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" style="width: 40px; height: 40px;">
                  <i class="fa fa-user"></i>
                </div>
              </div>
              <div class="flex-grow-1">
                <form id="comment-form" onsubmit="submitComment(event, {{ $article->id }})">
                  <input type="text" id="comment_content" class="form-control border-0 border-bottom border-secondary bg-transparent shadow-none px-0 mb-2 rounded-0" placeholder="Andika icyo utekereza..." required style="resize: none;">

                  <div id="comment-actions" class="d-none justify-content-between align-items-center mt-2">
                    <div class="d-flex gap-2">
                      <input type="text" id="guest_name" class="form-control form-control-sm border-0 border-bottom border-secondary bg-transparent shadow-none rounded-0 px-0" placeholder="Amazina yawe" required style="max-width: 150px;">
                      <input type="email" id="guest_email" class="form-control form-control-sm border-0 border-bottom border-secondary bg-transparent shadow-none rounded-0 px-0" placeholder="Imeyili yawe" required style="max-width: 150px;">
                    </div>
                    <div class="d-flex gap-2">
                      <button type="button" class="btn btn-sm btn-light rounded-pill fw-bold px-3" id="cancel-comment-btn">Kureka</button>
                      <button type="submit" id="submit-btn" class="btn btn-sm btn-primary rounded-pill fw-bold px-3">Ohereza</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>

            <!-- Comments list -->
            <div id="comments-container">
              @if ($article->comments->isEmpty())
                <p class="text-muted py-3" id="no-comments-msg" style="font-size:14px;">
                  Nta gitekerezo kirasohoka. Ba uwa mbere gutanga igitekerezo.
                </p>
              @else
                @foreach ($article->comments as $cm)
                <div class="d-flex gap-3 mb-4 comment-item" id="comment-{{ $cm->id }}">
                  <div class="flex-shrink-0">
                    <div class="rounded-circle shadow-sm" style="width: 40px; height: 40px; background: linear-gradient(135deg, #1a56db, #1e3a5f); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                      {{ mb_strtoupper(mb_substr($cm->guest_name, 0, 1, 'UTF-8')) }}
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center mb-1">
                      <span class="fw-bold text-dark me-2" style="font-size: 14px;">{{ $cm->guest_name }}</span>
                      <span class="text-muted" style="font-size: 12px;">{{ $cm->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mb-0 text-dark" style="font-size: 14.5px; line-height: 1.6;">{!! nl2br(e($cm->content)) !!}</p>
                  </div>
                </div>
                @endforeach
              @endif
            </div>
          </div>
          
        </section>

      </article><!-- /article -->
    </div><!-- /main col -->

    <!-- ======================== SIDEBAR ======================== -->
    <div class="col-xl-4 col-lg-4">
      <div class="sidebar">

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
                <p class="text-muted small">Nta makuru ahari.</p>
            @endif
          </div>
        </div>

      </div>
    </div><!-- /sidebar col -->

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const commentInput = document.getElementById('comment_content');
    const commentActions = document.getElementById('comment-actions');
    const cancelBtn = document.getElementById('cancel-comment-btn');
    const toggleCommentsBtn = document.getElementById('toggle-comments-btn');
    const commentsWrapper = document.getElementById('comments-wrapper');
    const toggleIcon = document.getElementById('toggle-comments-icon');

    // Toggle comments visibility
    toggleCommentsBtn.addEventListener('click', function() {
        if(commentsWrapper.style.display === 'none') {
            commentsWrapper.style.display = 'block';
            toggleIcon.classList.remove('fa-chevron-down');
            toggleIcon.classList.add('fa-chevron-up');
        } else {
            commentsWrapper.style.display = 'none';
            toggleIcon.classList.add('fa-chevron-down');
            toggleIcon.classList.remove('fa-chevron-up');
        }
    });

    // Expand comment input on focus
    commentInput.addEventListener('focus', function() {
        commentActions.classList.remove('d-none');
        commentActions.classList.add('d-flex');
    });

    // Cancel comment button
    cancelBtn.addEventListener('click', function() {
        commentInput.value = '';
        document.getElementById('guest_name').value = '';
        document.getElementById('guest_email').value = '';
        commentActions.classList.add('d-none');
        commentActions.classList.remove('d-flex');
    });
});

function toggleLike(articleId) {
    const btn = document.getElementById('like-btn');
    const icon = document.getElementById('like-icon');
    const countSpan = document.getElementById('likes-count');
    
    fetch(`/article/${articleId}/like`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            countSpan.innerText = data.likes_count;
            if(data.liked) {
                btn.classList.remove('btn-light');
                btn.classList.add('btn-danger', 'text-white');
                icon.classList.remove('text-secondary');
                icon.classList.add('text-white');
            } else {
                btn.classList.add('btn-light');
                btn.classList.remove('btn-danger', 'text-white');
                icon.classList.add('text-secondary');
                icon.classList.remove('text-white');
            }
        }
    })
    .catch(error => console.error('Error:', error));
}

function toggleBookmark(id) {
    const btn = document.getElementById('bookmark-btn');
    const icon = document.getElementById('bookmark-icon');
    const text = document.getElementById('bookmark-text');
    
    fetch(`/article/${id}/bookmark`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            if(data.bookmarked) {
                btn.classList.remove('btn-light');
                btn.classList.add('btn-primary', 'text-white');
                icon.classList.remove('text-secondary');
                icon.classList.add('text-white');
                text.innerText = 'Byabitswe';
            } else {
                btn.classList.add('btn-light');
                btn.classList.remove('btn-primary', 'text-white');
                icon.classList.add('text-secondary');
                icon.classList.remove('text-white');
                text.innerText = 'Bika Usome Nyuma';
            }
        } else if (typeof showToast === 'function') {
            showToast(data.message || 'Ntibyashoboye kubika iyi nkuru.', 'error');
        }
    })
    .catch(error => {
        if (typeof showToast === 'function') {
            showToast('Habaye ikosa. Ongera ugerageze.', 'error');
        }
    });
}

function submitComment(e, articleId) {
    e.preventDefault();
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Kohereza...';

    const data = {
        guest_name: document.getElementById('guest_name').value,
        guest_email: document.getElementById('guest_email').value,
        content: document.getElementById('comment_content').value,
    };

    fetch(`/article/${articleId}/comment`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if(data.success) {
            document.getElementById('comments-count').innerText = data.count;
            
            const noMsg = document.getElementById('no-comments-msg');
            if(noMsg) noMsg.remove();
            
            const container = document.getElementById('comments-container');
            const initial = data.comment.guest_name.charAt(0).toUpperCase();
            
            const html = `
                <div class="d-flex gap-3 mb-4 comment-item new-comment" style="animation: slideIn 0.3s ease-out;">
                  <div class="flex-shrink-0">
                    <div class="rounded-circle shadow-sm" style="width: 40px; height: 40px; background: linear-gradient(135deg, #1a56db, #1e3a5f); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                      ${initial}
                    </div>
                  </div>
                  <div class="flex-grow-1">
                    <div class="d-flex align-items-center mb-1">
                      <span class="fw-bold text-dark me-2" style="font-size: 14px;">${data.comment.guest_name}</span>
                      <span class="badge bg-warning text-dark" style="font-size: 10px;">Kiracyegenzurwa</span>
                    </div>
                    <p class="mb-0 text-dark" style="font-size: 14.5px; line-height: 1.6;">${data.comment.content.replace(/\n/g, '<br>')}</p>
                  </div>
                </div>
            `;
            container.insertAdjacentHTML('afterbegin', html);
            
            // reset form
            document.getElementById('comment_content').value = '';
            document.getElementById('guest_name').value = '';
            document.getElementById('guest_email').value = '';
            document.getElementById('comment-actions').classList.add('d-none');
            document.getElementById('comment-actions').classList.remove('d-flex');
            
            btn.innerHTML = 'Ohereza';
        }
    })
    .catch(error => console.error('Error:', error))
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = 'Ohereza';
    });
}
</script>

</x-layout>

