<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<x-seo />

<!-- Favicon -->
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

<!-- Google Fonts: Outfit + Noto Sans -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Noto+Sans:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<!-- FontAwesome 6 -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<!-- Site CSS (Original Design) -->
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<!-- Hotwire Turbo for SPA navigation -->
<script type="module" src="https://cdn.skypack.dev/@hotwired/turbo"></script>
</head>
<body>

<!-- ===== TOP BAR ===== -->
<div id="top-bar">
  <div class="container-xl">
    <div class="d-flex justify-content-between align-items-stretch" style="min-height: 38px;">
      <div class="top-bar-left d-flex align-items-center gap-3 h-100">
        <span class="d-flex align-items-center"><i class="fa fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}</span>
        <span class="d-none d-md-flex align-items-center"><i class="fa fa-clock me-2"></i><span id="live-clock"></span></span>
      </div>
      <div class="top-bar-right d-flex align-items-center gap-2 h-100">
        <a href="#" target="_blank" rel="noopener" class="social-icon" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
        <a href="#" target="_blank" rel="noopener" class="social-icon" aria-label="X / Twitter"><i class="fab fa-x-twitter"></i></a>
        <a href="#" target="_blank" rel="noopener" class="social-icon" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
        <a href="#" target="_blank" rel="noopener" class="social-icon" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
        
        <!-- Language Switcher -->
        <div class="dropdown d-inline-block ms-3">
            <a href="#" class="dropdown-toggle text-white text-decoration-none" data-bs-toggle="dropdown">
                <i class="fa fa-globe me-1"></i>Language
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 120px;">
                <li><a class="dropdown-item" href="#" onclick="translatePage('en'); return false;">English</a></li>
                <li><a class="dropdown-item" href="#" onclick="translatePage('fr'); return false;">Français</a></li>
                <li><a class="dropdown-item" href="#" onclick="translatePage('sw'); return false;">Swahili</a></li>
                <li><a class="dropdown-item" href="#" onclick="translatePage('rw'); return false;">Kinyarwanda</a></li>
            </ul>
        </div>
        
        <!-- Hidden Google Translate Element -->
        <div id="google_translate_element" style="display: none;"></div>

        @auth
          <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light ms-2"><i class="fa fa-tachometer-alt me-1"></i>Dashboard</a>
        @endauth
      </div>
    </div>
  </div>
</div>

<!-- ===== MASTHEAD ===== -->
<header id="masthead" class="bg-white py-3 border-bottom shadow-sm">
  <div class="container-xl">
    <div class="row align-items-center">
      <!-- Logo Section -->
      <div class="col-12 col-lg-3 text-center text-lg-start mb-3 mb-lg-0">
        <a href="{{ url('/') }}" class="site-logo d-inline-block text-decoration-none">
          <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" style="height: 65px; object-fit: contain;">
        </a>
      </div>
      
      <!-- Top Banner Ad (Leaderboard) -->
      <div class="col-12 col-lg-9 d-flex justify-content-center justify-content-lg-end">
        <div class="masthead-campaign w-100" style="max-width: 728px;">
          <x-ad-space position="top-banner" />
        </div>
      </div>
    </div>
  </div>
</header>

@php
    $breakingNews = \App\Models\Article::where('is_breaking', true)->where('status', 'published')->latest()->first();
@endphp
@if($breakingNews)
<!-- ===== BREAKING NEWS TICKER ===== -->
<div id="breaking-bar">
  <div class="container-xl">
    <div class="d-flex align-items-center">
      <span class="breaking-label"><i class="fa fa-bolt me-1"></i>Breaking News</span>
      <div class="ticker-wrap">
        <div class="ticker-content"><a href="{{ route('frontend.article', $breakingNews->slug) }}" class="text-white text-decoration-none">{{ $breakingNews->title }}</a></div>
      </div>
    </div>
  </div>
</div>
@endif

<!-- ===== PRIMARY NAVIGATION ===== -->
<nav id="primary-nav" class="navbar navbar-expand-lg sticky-top" style="z-index: 1030;">
  <div class="container-xl">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('frontend.index') ? 'active' : '' }}" href="{{ route('frontend.index') }}">
            <i class="fa fa-home me-1"></i>Ikaze
          </a>
        </li>
        @if(isset($navCategories))
          @foreach($navCategories as $cat)
          <li class="nav-item">
            <a class="nav-link {{ request()->is('category/'.$cat->slug) ? 'active' : '' }}" href="{{ route('frontend.category', $cat->slug) }}" style="--cat-color: {{ $cat->color }}">
              <i class="fa {{ $cat->icon }} me-1"></i>{{ $cat->name }}
            </a>
          </li>
          @endforeach
        @endif
      </ul>
      
      <!-- Advertise Button -->
      <div class="d-none d-lg-flex align-items-center ms-3">
        <a href="{{ route('frontend.advertise') }}" class="btn btn-sm text-white rounded-pill px-4 py-2 fw-bold btn-advertise" style="background-color: var(--accent); box-shadow: 0 4px 14px rgba(230, 57, 70, 0.3);">
          <i class="fa fa-bullhorn me-1"></i> Saba kwamamaza hano
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- ===== MAIN CONTENT WRAPPER ===== -->
<main id="main-content">
  {{ $slot }}
</main>

<!-- ===== FOOTER ===== -->
<footer id="site-footer">
  <div class="footer-top">
    <div class="container-xl">
      <div class="row gy-4">

        <!-- Brand column -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-brand mb-3">
            <span class="logo-name">Star News Africa</span>
          </div>
          <p class="footer-about">Amakuru y'ukuri buri gihe. Tubagezaho amakuru y'isi yose hano akiri umwimerere.</p>
          <div class="social-links mt-3">
            <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-btn twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Categories -->
        <div class="col-lg-2 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-th-list me-2"></i>Inzego</h5>
          <ul class="footer-links">
            @if(isset($navCategories))
              @foreach($navCategories as $cat)
              <li>
                <a href="{{ route('frontend.category', $cat->slug) }}"><i class="fa {{ $cat->icon }} me-2" style="color:{{ $cat->color }}"></i>{{ $cat->name }}</a>
              </li>
              @endforeach
            @endif
          </ul>
        </div>

        <!-- Quick links -->
        <div class="col-lg-2 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-link me-2"></i>Igenamigambi</h5>
          <ul class="footer-links">
            <li><a href="{{ route('frontend.about') }}"><i class="fa fa-info-circle me-2"></i>Abo Turi Bo</a></li>
            <li><a href="{{ route('frontend.contact') }}"><i class="fa fa-phone me-2"></i>Twandikire</a></li>
            <li><a href="{{ route('frontend.advertise') }}"><i class="fa fa-ad me-2"></i>Amatangazo</a></li>
            <li><a href="{{ route('frontend.privacy') }}"><i class="fa fa-shield-alt me-2"></i>Amabwiriza</a></li>
            <li><a href="{{ route('frontend.terms') }}"><i class="fa fa-file-contract me-2"></i>Amategeko</a></li>
            <li><a href="{{ route('login') }}"><i class="fa fa-lock me-2"></i>Login</a></li>
          </ul>
        </div>

        <!-- Newsletter -->
        <div class="col-lg-5 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-envelope me-2"></i>Newsletter</h5>
          <p class="text-white small mb-3">Enter your email to receive daily news updates.</p>
          <form onsubmit="submitFooterNewsletter(event)">
            <div class="input-group mb-2">
              <input type="email" id="footerNewsletterEmail" class="form-control" placeholder="email@example.com" required>
              <button class="btn btn-primary" id="footerNewsletterBtn" type="submit"><i class="fa fa-paper-plane me-1"></i>Subscribe</button>
            </div>
          </form>
          <div id="footerNewsletterMessage" style="display: none;" class="small mt-2"></div>
        </div>

      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container-xl">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0">&copy; {{ date('Y') }} Star News Africa | Powered by IMANZI Labs.</p>
        <p class="mb-0 d-none d-md-block">Designed & Developed by Steven IMANZI</p>
        <p class="mb-0"><a href="#" id="scrollTop"><i class="fa fa-arrow-up me-1"></i>Subira Hejuru</a></p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'rw', autoDisplay: false}, 'google_translate_element');
}

function translatePage(langCode) {
    var selectField = document.querySelector('select.goog-te-combo');
    if (selectField) {
        selectField.value = langCode;
        selectField.dispatchEvent(new Event('change'));
    }
}

function submitFooterNewsletter(e) {
    e.preventDefault();
    const btn = document.getElementById('footerNewsletterBtn');
    const msg = document.getElementById('footerNewsletterMessage');
    const email = document.getElementById('footerNewsletterEmail').value;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i>Wait...';
    
    fetch('{{ route('frontend.subscribe') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
        },
        body: JSON.stringify({ email: email })
    })
    .then(response => response.json())
    .then(data => {
        msg.style.display = 'block';
        if(data.success) {
            msg.className = 'small mt-2 text-success fw-bold';
            msg.innerHTML = '<i class="fa fa-check-circle"></i> ' + data.message;
            document.getElementById('footerNewsletterEmail').value = '';
        } else {
            msg.className = 'small mt-2 text-danger fw-bold';
            msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + (data.message || 'Error subscribing.');
        }
    })
    .catch(error => {
        msg.style.display = 'block';
        msg.className = 'small mt-2 text-danger fw-bold';
        msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> An error occurred.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane me-1"></i>Subscribe';
    });
}
</script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<style>
/* Hide the Google Translate Top Bar and Tooltips */
.goog-te-banner-frame.skiptranslate, .goog-te-gadget-icon {
    display: none !important;
}
body {
    top: 0px !important; 
}
#goog-gt-tt {
    display: none !important;
    top: 0px !important;
}
.goog-tooltip skiptranslate {
    display: none !important;
    top: 0px !important;
}
.goog-tooltip:hover {
    display: none !important;
}
</style>

<script src="{{ asset('js/main.js') }}"></script>
<script>
// Live clock fallback if main.js is missing
function updateClock() {
  const now = new Date();
  const el = document.getElementById('live-clock');
  if (el) el.textContent = now.toLocaleTimeString('rw-RW');
}
setInterval(updateClock, 1000);
updateClock();
</script>
</body>
</html>
