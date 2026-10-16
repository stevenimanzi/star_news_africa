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

<!-- RSS Feed & Sitemap Discovery for Search Engines and Google News -->
<link rel="alternate" type="application/rss+xml" title="Star News Africa - Amakuru Mashya RSS" href="{{ url('/feed') }}">
<link rel="sitemap" type="application/xml" title="Sitemap" href="{{ url('/sitemap.xml') }}">

<!-- Progressive Web App (PWA) -->
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="theme-color" content="#1a56db" id="meta-theme-color">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="Star News">

<!-- Instant Zero-Flash Dark Mode Initializer -->
<script>
  (function() {
    try {
      const saved = localStorage.getItem('star_theme');
      if (saved === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
      }
    } catch(e) {}
  })();
</script>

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
<link rel="preload" href="{{ asset('css/style.css?v=1792160000') }}" as="style">
<link rel="stylesheet" href="{{ asset('css/style.css?v=1792160000') }}">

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
        <span class="d-flex align-items-center"><i class="fa fa-calendar-alt me-2"></i>{{ now('Africa/Kigali')->format('d/m/Y') }}</span>
        <span class="d-none d-md-flex align-items-center"><i class="fa fa-clock me-2"></i><span id="live-clock"></span></span>
      </div>
      <div class="top-bar-right d-flex align-items-center gap-3 h-100 text-light" style="font-size: 0.85rem; font-weight: 500;">
        <div class="imigongo-live-card d-none d-md-flex align-items-center" title="Iteganyagihe n'Ivunjisha">
          <div class="imigongo-badge-icon" title="Umuco Nyarwanda - Imigongo">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
              <polygon points="12,2 22,12 12,22 2,12" stroke="#ffffff" stroke-width="2" fill="none"/>
              <polygon points="12,6 18,12 12,18 6,12" stroke="#ffffff" stroke-width="1.5" fill="rgba(255,255,255,0.2)"/>
              <polygon points="12,9 15,12 12,15 9,12" fill="#ffffff"/>
            </svg>
          </div>
          <div class="imigongo-card-content d-flex align-items-center">
            <span class="imigongo-weather d-none d-lg-flex align-items-center" title="Iteganyagihe i Kigali">
              <i class="fa fa-cloud-sun text-warning me-1.5" style="font-size: 0.95rem;"></i>
              <span class="fw-semibold">Kigali, 24°C</span>
            </span>
            <span class="imigongo-card-sep d-none d-lg-block"></span>
            <span class="imigongo-currency d-flex align-items-center" title="Ivunjisha ry'uyu munsi">
              <i class="fa fa-chart-line text-info me-1.5" style="font-size: 0.95rem;"></i>
              <span id="live-currency-display" class="fw-bold" style="transition: opacity 0.4s ease-in-out; min-width: 135px;">1 USD = 1,478 RWF</span>
            </span>
          </div>
        </div>
        <span class="top-bar-divider d-none d-md-block"></span>
        <a href="{{ route('frontend.advertise') }}" class="text-white text-decoration-none hover-opacity d-none d-sm-flex"><i class="fa fa-bullhorn me-1"></i> Advertise</a>
        <span class="top-bar-divider d-none d-sm-block"></span>
        <a href="{{ route('frontend.contact') }}" class="text-white text-decoration-none hover-opacity"><i class="fa fa-envelope me-1"></i> Contact Us</a>
        {{-- Theme Switcher Button (Hidden per request, functionality preserved)
        <span class="top-bar-divider d-none d-sm-block"></span>
        <button type="button" class="btn btn-sm text-white p-0 border-0 d-flex align-items-center" onclick="toggleDarkMode()" id="themeToggleBtn" title="Hindura Urumuri (Dark/Light Mode)" style="background: transparent; font-size: 14px;">
          <i class="fa fa-moon" id="themeToggleIcon"></i>
        </button>
        --}}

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

@if(!empty($breakingNews))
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
        <div class="d-flex d-lg-none align-items-center justify-content-between text-white py-2 px-3 my-2 rounded imigongo-mobile-card" style="font-size: 0.82rem;">
          <div class="d-flex align-items-center gap-2">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" class="flex-shrink-0">
              <polygon points="12,2 22,12 12,22 2,12" stroke="#ffffff" stroke-width="2" fill="none"/>
              <polygon points="12,6 18,12 12,18 6,12" stroke="#ffffff" stroke-width="1.5" fill="rgba(255,255,255,0.2)"/>
              <polygon points="12,9 15,12 12,15 9,12" fill="#ffffff"/>
            </svg>
            <div class="d-flex align-items-center gap-2">
              <span><i class="fa fa-cloud-sun text-warning me-1"></i> Kigali, 24°C</span>
              <span class="opacity-50">|</span>
              <div class="d-flex align-items-center"><i class="fa fa-chart-line text-info me-1.5"></i> <span id="live-currency-mobile" style="transition: opacity 0.4s ease-in-out;">1 USD = 1,478 RWF</span></div>
            </div>
          </div>
          {{-- Theme Switcher Button Mobile (Hidden per request, functionality preserved)
          <button type="button" class="btn btn-sm text-white p-0 border-0 d-flex align-items-center" onclick="toggleDarkMode()" title="Hindura Urumuri">
            <i class="fa fa-moon" id="themeToggleIconMobile"></i>
          </button>
          --}}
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

<!-- Top Ad Banner -->
<div class="container-xl">
  <x-ad-space position="top-banner" />
</div>

<!-- ===== MAIN CONTENT WRAPPER ===== -->
<main id="main-content">
  {{ $slot }}
</main>

<!-- Footer Ad Banner -->
<div class="container-xl">
  <x-ad-space position="footer-banner" />
</div>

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
    const currencySpanMobile = document.getElementById("live-currency-mobile");

    // Real Rwandan market currency pairs (BNR / market benchmark)
    let pairs = [
        "1 USD = 1,478 RWF",
        "1 EUR = 1,656 RWF",
        "1 GBP = 1,955 RWF",
        "1 KES = 11.40 RWF",
        "100 UGX = 37.00 RWF",
        "100 TZS = 56.00 RWF",
        "1 CAD = 1,037 RWF"
    ];

    function updateDisplay(text) {
        if (currencySpan) currencySpan.innerText = text;
        if (currencySpanMobile) currencySpanMobile.innerText = text;
    }

    let idx = 0;
    updateDisplay(pairs[0]);

    setInterval(() => {
        if (currencySpan) currencySpan.style.opacity = "0";
        if (currencySpanMobile) currencySpanMobile.style.opacity = "0";
        setTimeout(() => {
            idx = (idx + 1) % pairs.length;
            updateDisplay(pairs[idx]);
            if (currencySpan) currencySpan.style.opacity = "1";
            if (currencySpanMobile) currencySpanMobile.style.opacity = "1";
        }, 350);
    }, 3000);

    // Fetch live rates from internal backend endpoint
    fetch("{{ route('frontend.currency-rates') }}")
        .then(res => res.json())
        .then(data => {
            if (data && data.pairs && data.pairs.length > 0) {
                pairs = data.pairs;
            }
        })
        .catch(err => {
            // graceful fallback to initial real market rates
        });
});

// Progressive Web App (PWA) Service Worker Registration
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js').catch(function(err) {
            console.log('SW registration skipped or failed:', err);
        });
    });
}

// Dark Mode Toggle Engine
function toggleDarkMode() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const newTheme = isDark ? 'light' : 'dark';
    if (newTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
        document.getElementById('meta-theme-color')?.setAttribute('content', '#0f172a');
        updateThemeToggleIcons('dark');
    } else {
        document.documentElement.removeAttribute('data-theme');
        document.getElementById('meta-theme-color')?.setAttribute('content', '#1a56db');
        updateThemeToggleIcons('light');
    }
    try {
        localStorage.setItem('star_theme', newTheme);
    } catch(e) {}
}

function updateThemeToggleIcons(theme) {
    const icon = document.getElementById('themeToggleIcon');
    const iconMobile = document.getElementById('themeToggleIconMobile');
    const isDark = theme === 'dark';
    if (icon) icon.className = isDark ? 'fa fa-sun text-warning' : 'fa fa-moon text-white';
    if (iconMobile) iconMobile.className = isDark ? 'fa fa-sun text-warning' : 'fa fa-moon text-white';
}

document.addEventListener('DOMContentLoaded', function() {
    const currentTheme = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    updateThemeToggleIcons(currentTheme);
});
</script>
</body>
</html>

