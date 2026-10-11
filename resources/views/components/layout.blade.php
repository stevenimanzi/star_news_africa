<!DOCTYPE html>
<html lang="rw" class="notranslate" translate="no">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Prevent all browser-native and widget translation UI bars -->
<meta name="google" content="notranslate">
@if(isset($seo))
    {{ $seo }}
@else
    <x-seo />
@endif

<!-- Favicon -->
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon.png') }}">
<link rel="shortcut icon" href="{{ asset('favicon.png') }}">

<!-- Google Fonts: Subset weights for speed -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Noto+Sans:wght@400;600&display=swap" rel="stylesheet">

<!-- Bootstrap 5 -->
<link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<!-- FontAwesome 6 (Deferred) -->
<link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" as="style">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" media="print" onload="this.media='all'">
<noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"></noscript>
<!-- Site CSS -->
<link rel="preload" href="{{ asset('css/style.css?v=1791738799') }}" as="style">
<link rel="stylesheet" href="{{ asset('css/style.css?v=1791738799') }}">

@stack('head')
<style>
/* Completely hide every trace of Google Translate widget, banners, and logos */
iframe.skiptranslate,
iframe[class*="skiptranslate"],
iframe[src*="translate.google"],
iframe.goog-te-banner-frame,
.goog-te-banner-frame,
.goog-te-banner-frame.skiptranslate,
[class*="VIpgJd"],
.goog-te-balloon-frame,
.goog-te-gadget-icon,
.goog-te-gadget-simple,
.goog-te-gadget,
.goog-logo-link,
.goog-te-menu-frame,
#goog-gt-tt,
.goog-tooltip,
.goog-tooltip:hover,
.goog-text-highlight,
body > .skiptranslate:not(#google_translate_element),
body > div.skiptranslate,
body > iframe,
#google_translate_element {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    height: 0px !important;
    width: 0px !important;
    max-height: 0px !important;
    max-width: 0px !important;
    position: absolute !important;
    top: -9999px !important;
    left: -9999px !important;
    pointer-events: none !important;
    clip: rect(0, 0, 0, 0) !important;
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
    z-index: -999999 !important;
}

html, html body, body {
    top: 0px !important;
    margin-top: 0px !important;
    position: static !important;
}

font {
    background-color: transparent !important;
    box-shadow: none !important;
}
</style>
<!-- Hotwire Turbo for SPA navigation -->
<script type="module" src="https://cdn.skypack.dev/@hotwired/turbo"></script>
</head>
<body class="notranslate">

<!-- ===== TOP BAR ===== -->
<div id="top-bar">
  <div class="container-xl">
    <div class="d-flex justify-content-between align-items-center" style="min-height: 38px;">
      <div class="top-bar-left d-flex align-items-center gap-3 h-100">
        <a href="{{ url('/') }}" class="top-bar-logo d-none d-lg-flex align-items-center" aria-label="Star News Africa - Home">
          <img src="{{ asset('images/logo.png?v=1791471037') }}" alt="Star News Africa" class="top-bar-logo-img">
        </a>
        <span class="top-bar-divider d-none d-sm-block"></span>
        <span class="d-flex align-items-center"><i class="fa fa-calendar-alt me-2"></i>{{ date('d/m/Y') }}</span>
        <span class="d-none d-md-flex align-items-center"><i class="fa fa-clock me-2"></i><span id="live-clock"></span></span>
      </div>
      <div class="top-bar-right d-flex align-items-center gap-3 h-100 text-light" style="font-size: 0.85rem; font-weight: 500;">
        <span class="d-none d-lg-flex align-items-center" title="Iteganyagihe"><i class="fa fa-cloud-sun text-warning me-2" style="font-size: 1rem;"></i> Kigali, 24°C</span>
        <span class="top-bar-divider d-none d-lg-block"></span>
        <span class="d-none d-md-flex align-items-center" title="Ivunjisha" style="min-width: 140px;"><i class="fa fa-chart-line text-white me-2"></i> <span id="live-currency-display" style="transition: opacity 0.4s ease-in-out;">Bara...</span></span>
        <span class="top-bar-divider d-none d-md-block"></span>
        <a href="{{ route('frontend.advertise') }}" class="text-white text-decoration-none hover-opacity d-none d-sm-flex"><i class="fa fa-bullhorn me-1"></i> Advertise</a>
        <span class="top-bar-divider d-none d-sm-block"></span>
        <a href="{{ route('frontend.contact') }}" class="text-white text-decoration-none hover-opacity"><i class="fa fa-envelope me-1"></i> Contact Us</a>

        @auth
          @if(auth()->user()->isAdmin() || auth()->user()->isAuthor())
            <a href="{{ route('admin.articles.create') }}" class="btn btn-sm btn-primary ms-2 fw-bold" style="background-color: #e63946; border-color: #e63946;"><i class="fa fa-pen me-1"></i>Andika</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-light ms-2"><i class="fa fa-tachometer-alt me-1"></i>Dashboard</a>
          @else
            <div class="dropdown ms-2">
              <button class="btn btn-sm btn-outline-light dropdown-toggle d-flex align-items-center gap-1" type="button" id="readerDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="border-radius: 50px; padding-left: 10px; padding-right: 12px;">
                <i class="fa fa-user-circle" style="font-size: 1.15rem;"></i>
                <span class="d-none d-md-inline fw-semibold">{{ explode(' ', auth()->user()->name)[0] }}</span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="readerDropdown" style="border-radius: 12px; margin-top: 8px; min-width: 180px;">
                <li>
                  <div class="px-3 py-2 border-bottom mb-1 bg-light text-center" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center text-white mb-1" style="width:40px;height:40px;background:linear-gradient(135deg,#1a56db,#1e3a5f);font-size:18px;font-weight:bold;">
                      {{ mb_strtoupper(mb_substr(auth()->user()->name,0,1,'UTF-8')) }}
                    </div>
                    <div class="fw-bold text-dark small" style="line-height:1.2;">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size: 11px;">Munyabigwi (Reader)</div>
                  </div>
                </li>
                <li>
                  <a class="dropdown-item py-2 text-dark" href="{{ route('frontend.profile') }}"><i class="fa fa-user-circle me-2 text-primary w-15px text-center"></i> Profile</a>
                </li>
                <li><hr class="dropdown-divider my-1"></li>
                <li>
                  <form method="POST" action="{{ route('reader.logout') }}" class="m-0 p-0">
                    @csrf
                    <button type="submit" class="dropdown-item py-2 text-danger fw-bold"><i class="fa fa-sign-out-alt me-2 w-15px text-center"></i> Logout</button>
                  </form>
                </li>
              </ul>
            </div>
          @endif
        @endauth
      </div>
    </div>
  </div>
</div>

@php
    $breakingNews = \App\Models\Article::where('is_breaking', true)->where('status', 'published')->latest()->first();
@endphp
@if($breakingNews)
<!-- ===== BREAKING NEWS TICKER ===== -->
<div id="breaking-bar">
  <div class="container-xl">
    <div class="d-flex align-items-center">
      <span class="breaking-label"><i class="fa fa-bolt me-1"></i>Amakuru Agezweho</span>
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
          <a href="{{ url('/') }}" class="nav-brand" aria-label="Star News Africa - Home">
        <img src="{{ asset('images/logo.png?v=1791471037') }}" alt="Star News Africa" class="nav-brand-img">
      </a>
      <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <div class="d-flex d-lg-none align-items-center justify-content-center text-white py-2 px-3 my-2 rounded" style="background: rgba(255, 255, 255, 0.12); font-size: 0.82rem;">
          <i class="fa fa-chart-line text-white me-2"></i> <span id="live-currency-mobile" style="transition: opacity 0.4s ease-in-out;">Bara...</span>
        </div>
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('frontend.index') ? 'active' : '' }}" href="{{ route('frontend.index') }}">
            Ahabanza
          </a>
        </li>
        @if(isset($navCategories))
          @php $primaryCats = $navCategories->take(7); $moreCats = $navCategories->skip(7); @endphp
          @foreach($primaryCats as $cat)
          <li class="nav-item">
            <a class="nav-link {{ request()->is('category/'.$cat->slug) ? 'active' : '' }}" href="{{ route('frontend.category', $cat->slug) }}" style="--cat-color: {{ $cat->color }}">
              {{ $cat->name }}
            </a>
          </li>
          @endforeach
          @if($moreCats->isNotEmpty())
          <li class="nav-item dropdown nav-item-more">
            <a class="nav-link dropdown-toggle {{ $moreCats->contains(fn($c) => request()->is('category/'.$c->slug)) ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Izindi
            </a>
            <ul class="dropdown-menu shadow-sm">
              @foreach($moreCats as $cat)
              <li>
                <a class="dropdown-item {{ request()->is('category/'.$cat->slug) ? 'active' : '' }}" href="{{ route('frontend.category', $cat->slug) }}" >
                  {{ $cat->name }}
                </a>
              </li>
              @endforeach
            </ul>
          </li>
          @endif
        @endif
      </ul>

      <!-- Global Search -->
      <div class="nav-search-wrap ms-lg-3" id="navSearchWrap">
        <form class="nav-search" role="search" autocomplete="off" action="{{ route('frontend.search') }}" method="GET" onsubmit="return onNavSearchSubmit(event)">
          <i class="fa fa-search nav-search-icon"></i>
          <input type="text" name="q" id="navSearchInput" class="nav-search-input" placeholder="Shakisha amakuru..." oninput="onNavSearchInput()" onfocus="onNavSearchInput()">
          <button type="submit" class="nav-search-submit" aria-label="Shakisha"><i class="fa fa-arrow-right"></i></button>
        </form>
        <div id="navSearchResults" class="nav-search-results"></div>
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
      <div class="row gy-4 g-lg-5">

        <!-- Brand column -->
        <div class="col-lg-3 col-md-6">
          <div class="footer-brand mb-3">
            <img src="{{ asset('images/logo.png?v=1791471037') }}" alt="Star News Africa" class="footer-logo-img">
          </div>
          <p class="footer-about">Star News Africa – Founded by Steven IMANZI & Alphonse NKUNDAMAHORO. Authentic, independent African journalism delivered in real-time.</p>
          <div class="social-links mt-3">
            <a href="#" class="social-btn facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-btn twitter"><i class="fab fa-x-twitter"></i></a>
            <a href="#" class="social-btn instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-btn youtube"><i class="fab fa-youtube"></i></a>
          </div>
        </div>

        <!-- Categories -->
        <div class="col-lg-3 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-th-list me-2"></i>IBYICIRO</h5>
          <ul class="footer-links footer-links-cols">
            @if(isset($navCategories))
              @foreach($navCategories as $cat)
              <li>
                <a href="{{ route('frontend.category', $cat->slug) }}">{{ $cat->name }}</a>
              </li>
              @endforeach
            @endif
          </ul>
        </div>

        <!-- Quick links -->
        <div class="col-lg-2 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-link me-2"></i>Igenamigambi</h5>
          <ul class="footer-links">
            <li><a href="{{ route('frontend.about') }}">About Us</a></li>
            <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
            <li><a href="{{ route('frontend.advertise') }}">Advertise</a></li>
            <li><a href="{{ route('frontend.privacy') }}">Privacy Policy</a></li>
            <li><a href="{{ route('frontend.terms') }}">Terms of Service</a></li>
            
          </ul>
        </div>

        <!-- Newsletter -->
        <div class="col-lg-4 col-md-6">
          <h5 class="footer-heading"><i class="fa fa-envelope me-2"></i>Amakuru ku Imeyili</h5>
          <p class="text-white small mb-3">Andika imeyili yawe kugira ngo uhabwe amakuru buri munsi.</p>
          <form class="footer-newsletter-form" onsubmit="submitFooterNewsletter(event)">
            <i class="fa fa-envelope footer-newsletter-icon"></i>
            <input type="email" id="footerNewsletterEmail" class="footer-newsletter-input" placeholder="imeyili@urugero.com" required>
            <button class="footer-newsletter-submit" id="footerNewsletterBtn" type="submit" aria-label="Iyandikishe">
              <i class="fa fa-paper-plane"></i>
            </button>
          </form>
          <div id="footerNewsletterMessage" style="display: none;" class="small mt-2"></div>
        </div>

      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container-xl">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
        <p class="mb-0">&copy; {{ date('Y') }} Star News Africa</p>
        <p class="mb-0">Designed and Developed by <a href="https://stevenimanzi-46e0f.web.app/" target="_blank" rel="noopener" class="text-white text-decoration-underline fw-semibold">Steven IMANZI</a></p>
        <p class="mb-0"><a href="#" id="scrollTop"><i class="fa fa-arrow-up me-1"></i>Subira Hejuru</a></p>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">
{{--
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'rw', autoDisplay: false}, 'google_translate_element');
}
--}}

/* // We drive the hidden Google Translate <select> directly (rather than
// relying on the widget's own "googtrans" cookie auto-detection, which
// isn't reliably picked up on init) and remember the visitor's choice
// ourselves so it re-applies on every subsequent page load.
//
// Restoring the original text can't be done by re-selecting a blank
// value on the same page - Google's own change handler just snaps the
// <select> back to whatever language is currently active. The only
// reliable revert is a fresh page load with no saved language, so every
// switch (including back to Kinyarwanda) goes through a reload.
function clearGoogleCookie() {
    var domain = location.hostname;
    var expired = 'expires=Thu, 01 Jan 1970 00:00:00 UTC;';
    document.cookie = 'googtrans=; ' + expired + ' path=/;';
    document.cookie = 'googtrans=; ' + expired + ' path=/; domain=' + domain + ';';
}

function setSavedLanguage(langCode) {
    var expired = 'expires=Thu, 01 Jan 1970 00:00:00 UTC;';
    if (!langCode || langCode === 'rw') {
        document.cookie = 'site_lang=; ' + expired + ' path=/;';
    } else {
        document.cookie = 'site_lang=' + langCode + '; path=/; max-age=31536000;';
    }
}

function getSavedLanguage() {
    var match = document.cookie.match(/(?:^|;\s*)site_lang=([^;]*)/);
    return match ? decodeURIComponent(match[1]) : null;
}

// Polls for the widget's <select> to be ready (it loads asynchronously)
// before applying a target language.
function applyGoogleTranslate(targetLang, attempt) {
    attempt = attempt || 0;
    var selectField = document.querySelector('select.goog-te-combo');
    if (selectField && selectField.options && selectField.options.length > 1) {
        if (selectField.value !== targetLang) {
            selectField.value = targetLang;
            selectField.dispatchEvent(new Event('change'));
        }
        return true;
    }
    if (attempt < 40) { // keep trying for ~10s while the widget boots
        setTimeout(function () { applyGoogleTranslate(targetLang, attempt + 1); }, 250);
    }
    return false;
}

function translatePage(langCode) {
    setSavedLanguage(langCode);
    clearGoogleCookie();
    location.reload();
}

// Re-apply a previously chosen language on every page load so it
// persists as the visitor moves around the site.
document.addEventListener('DOMContentLoaded', function () {
    var saved = getSavedLanguage();
    if (saved) {
        applyGoogleTranslate(saved);
    }
});

// Belt-and-braces: Google's widget can re-insert/re-show its banner and
// nudge body/html positioning after our CSS already hid it once. Keep
// forcing it back out of sight so the widget never becomes visible.
// (Scoped narrowly - not a full-subtree observer - so it doesn't fire on
// every unrelated DOM change on the page, e.g. the live clock or search box.)
(function watchGoogleTranslateChrome() {
    var selectors = [
        'iframe.skiptranslate',
        'iframe[class*="skiptranslate"]',
        'iframe[src*="translate.google"]',
        'iframe.goog-te-banner-frame',
        '.goog-te-banner-frame',
        '.goog-te-balloon-frame',
        '#goog-gt-tt',
        '.goog-tooltip',
        '[class*="VIpgJd"]',
        'body > .skiptranslate:not(#google_translate_element)',
        'body > div.skiptranslate',
        'body > iframe'
    ];
    function hideBannerFrames() {
        document.querySelectorAll(selectors.join(',')).forEach(function (el) { 
            try {
                el.style.setProperty('display', 'none', 'important'); 
                el.style.setProperty('visibility', 'hidden', 'important'); 
                el.style.setProperty('height', '0px', 'important');
                el.style.setProperty('width', '0px', 'important');
                el.style.setProperty('opacity', '0', 'important');
                el.style.setProperty('position', 'absolute', 'important');
                el.style.setProperty('top', '-9999px', 'important');
                el.style.setProperty('left', '-9999px', 'important');
                el.style.setProperty('pointer-events', 'none', 'important');
                if (el.parentNode && el.id !== 'google_translate_element') {
                    el.remove();
                }
            } catch(e) {}
        });
    }
    function resetBodyOffset() {
        if (document.body) {
            if (document.body.style.top && document.body.style.top !== '0px') {
                document.body.style.setProperty('top', '0px', 'important');
            }
            if (document.body.style.position && document.body.style.position !== 'static') {
                document.body.style.setProperty('position', 'static', 'important');
            }
        }
        if (document.documentElement && document.documentElement.style.marginTop && document.documentElement.style.marginTop !== '0px') {
            document.documentElement.style.setProperty('margin-top', '0px', 'important');
        }
    }

    hideBannerFrames();
    resetBodyOffset();

    try {
        new MutationObserver(function() {
            hideBannerFrames();
            resetBodyOffset();
        }).observe(document.body, { attributes: true, childList: true, subtree: true });

        new MutationObserver(function () { 
            hideBannerFrames(); 
            resetBodyOffset(); 
        }).observe(document.documentElement, { attributes: true, childList: true });
    } catch(e) {}

    setInterval(function() {
        hideBannerFrames();
        resetBodyOffset();
    }, 150);
})();

 */function submitFooterNewsletter(e) {
    e.preventDefault();
    const btn = document.getElementById('footerNewsletterBtn');
    const msg = document.getElementById('footerNewsletterMessage');
    const email = document.getElementById('footerNewsletterEmail').value;
    
    btn.disabled = true;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i>';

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
            msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> ' + (data.message || 'Habaye ikosa mu kwiyandikisha.');
        }
    })
    .catch(error => {
        msg.style.display = 'block';
        msg.className = 'small mt-2 text-danger fw-bold';
        msg.innerHTML = '<i class="fa fa-exclamation-circle"></i> Habaye ikosa.';
    })
    .finally(() => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fa fa-paper-plane"></i>';
    });
}
</script>
{{-- <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> --}}

<style>
/* Completely hide every trace of Google Translate widget, banners, and logos */
iframe.skiptranslate,
iframe[class*="skiptranslate"],
iframe[src*="translate.google"],
iframe.goog-te-banner-frame,
.goog-te-banner-frame,
.goog-te-banner-frame.skiptranslate,
.VIpgJd-ZVi9od-ORHb-OEVmcd,
.VIpgJd-ZVi9od-ORHb-OEVmcd-ti6hGc,
.VIpgJd-ZVi9od-aZ2wEe-wOHMyf,
.VIpgJd-ZVi9od-aZ2wEe-OiiCO,
.goog-te-balloon-frame,
.goog-te-gadget-icon,
.goog-te-gadget-simple,
.goog-te-menu-frame,
#goog-gt-tt,
.goog-tooltip,
.goog-tooltip:hover,
.goog-text-highlight,
body > .skiptranslate:not(#google_translate_element),
body > div.skiptranslate {
    display: none !important;
    visibility: hidden !important;
    opacity: 0 !important;
    height: 0 !important;
    width: 0 !important;
    max-height: 0 !important;
    position: absolute !important;
    top: -9999px !important;
    left: -9999px !important;
    pointer-events: none !important;
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
    z-index: -9999 !important;
}

html, html body, body {
    top: 0px !important;
    margin-top: 0px !important;
    position: static !important;
}

font {
    background-color: transparent !important;
    box-shadow: none !important;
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

<script>
document.addEventListener("DOMContentLoaded", function() {
    const currencySpan = document.getElementById("live-currency-display");
    if (!currencySpan) return;

    const cacheKey = "sn_currency_rates_v2";
    const cachedData = localStorage.getItem(cacheKey);
    const cacheTime = localStorage.getItem(cacheKey + "_time");
    const now = new Date().getTime();
    
    function startTicker(rates) {
        // Based on 1 USD
        const rwf = rates.RWF;
        const kes = rates.KES;
        const ugx = rates.UGX;
        const eur = rates.EUR;
        const gbp = rates.GBP;
        
        // Formatting numbers nicely
        const formatNumber = (num) => new Intl.NumberFormat("en-US", { maximumFractionDigits: 2 }).format(num);

        const pairs = [
            `1 USD = ${formatNumber(rwf)} RWF`,
            `1 EUR = ${formatNumber(rwf / eur)} RWF`,
            `1 GBP = ${formatNumber(rwf / gbp)} RWF`,
            `1,000 RWF = ${formatNumber(1000 / rwf)} USD`,
            `1,000 RWF = ${formatNumber((1000 / rwf) * kes)} KES`,
            `1,000 RWF = ${formatNumber((1000 / rwf) * ugx)} UGX`
        ];
        
        // Initial set
                const currencySpanMobile = document.getElementById("live-currency-mobile");
        
        // Initial set
        if(currencySpan) currencySpan.innerText = pairs[0];
        if(currencySpanMobile) currencySpanMobile.innerText = pairs[0];
        let idx = 1;
        
        setInterval(() => {
            if(currencySpan) currencySpan.style.opacity = 0;
            if(currencySpanMobile) currencySpanMobile.style.opacity = 0;
            setTimeout(() => {
                if(currencySpan) {
                    currencySpan.innerText = pairs[idx];
                    currencySpan.style.opacity = 1;
                }
                if(currencySpanMobile) {
                    currencySpanMobile.innerText = pairs[idx];
                    currencySpanMobile.style.opacity = 1;
                }
                idx = (idx + 1) % pairs.length;
            }, 400); 
        }, 3000); // 3 seconds interval
    }

    // Cache for 2 hours (7200000 ms) to avoid API limits
    if (cachedData && cacheTime && (now - cacheTime < 7200000)) {
        startTicker(JSON.parse(cachedData));
    } else {
        // Fetch real-time exchange rates (Free Open Exchange API)
        fetch("https://open.er-api.com/v6/latest/USD")
            .then(res => res.json())
            .then(data => {
                if(data && data.rates && data.rates.RWF) {
                    localStorage.setItem(cacheKey, JSON.stringify(data.rates));
                    localStorage.setItem(cacheKey + "_time", now);
                    startTicker(data.rates);
                } else {
                    currencySpan.innerText = "1 USD = 1,350 RWF"; // fallback
                }
            })
            .catch(err => {
                console.error("Exchange rate error:", err);
                currencySpan.innerText = "1 USD = 1,350 RWF"; // fallback
            });
    }
});
// Global Search Live AJAX Handler
let navSearchTimer = null;

function escapeHtml(str) {
    if (!str) return '';
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

function onNavSearchInput() {
    const input = document.getElementById('navSearchInput');
    const resultsBox = document.getElementById('navSearchResults');
    if (!input || !resultsBox) return;

    const query = input.value.trim();

    clearTimeout(navSearchTimer);

    if (query.length < 2) {
        resultsBox.innerHTML = '';
        resultsBox.classList.remove('show');
        return;
    }

    resultsBox.innerHTML = '<div class="nav-search-loading"><i class="fa fa-spinner fa-spin me-2"></i>Birarimo gushakishwa...</div>';
    resultsBox.classList.add('show');

    navSearchTimer = setTimeout(() => {
        fetch(`{{ route('frontend.search.ajax') }}?q=` + encodeURIComponent(query))
            .then(res => res.json())
            .then(data => {
                if (!input.value.trim() || input.value.trim().length < 2) {
                    resultsBox.classList.remove('show');
                    return;
                }

                if ((!data.articles || data.articles.length === 0) && (!data.categories || data.categories.length === 0)) {
                    resultsBox.innerHTML = '<div class="nav-search-empty"><i class="fa fa-info-circle me-1"></i> Nta bisubizo byabonetse kuri "' + escapeHtml(query) + '"</div>';
                    resultsBox.classList.add('show');
                    return;
                }

                let html = '';

                if (data.categories && data.categories.length > 0) {
                    html += '<div class="nav-search-section-title">Ibyiciro</div>';
                    html += '<div class="nav-search-cats">';
                    data.categories.forEach(cat => {
                        html += `<a href="${cat.url}" class="category-badge" style="background:${cat.color}">${escapeHtml(cat.name)}</a>`;
                    });
                    html += '</div>';
                }

                if (data.articles && data.articles.length > 0) {
                    html += '<div class="nav-search-section-title">Inkuru</div>';
                    data.articles.forEach(art => {
                        html += `<a href="${art.url}" class="nav-search-result-item">
                            <img src="${art.image}" alt="${escapeHtml(art.title)}" onerror="this.src='{{ asset('images/logo.png') }}'">
                            <div class="flex-grow-1 min-w-0">
                                <div class="nsr-title">${escapeHtml(art.title)}</div>
                                <div class="nsr-cat">${escapeHtml(art.category || '')} &bull; ${escapeHtml(art.date || '')}</div>
                            </div>
                        </a>`;
                    });
                }

                html += `<a href="{{ route('frontend.search') }}?q=${encodeURIComponent(query)}" class="nav-search-more">Reba ibisubizo byose &rarr;</a>`;

                resultsBox.innerHTML = html;
                resultsBox.classList.add('show');
            })
            .catch(err => {
                console.error('Search fetch error:', err);
                resultsBox.innerHTML = '<div class="nav-search-empty text-danger">Habaye ikosa mu gushakisha. Gerageza nanone.</div>';
                resultsBox.classList.add('show');
            });
    }, 250);
}

function onNavSearchSubmit(e) {
    const input = document.getElementById('navSearchInput');
    if (!input || !input.value.trim()) {
        e.preventDefault();
        input?.focus();
        return false;
    }
    return true;
}

document.addEventListener('click', function(e) {
    const wrap = document.getElementById('navSearchWrap');
    const resultsBox = document.getElementById('navSearchResults');
    if (wrap && !wrap.contains(e.target)) {
        resultsBox?.classList.remove('show');
    }
});
</script>
</body>
</html>

