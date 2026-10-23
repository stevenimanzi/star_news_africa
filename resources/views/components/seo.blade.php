@props([
    'title' => null,
    'description' => null,
    'image' => null,
    'url' => null,
    'type' => 'website',
    'isArticle' => false,
    'article' => null,
    'category' => null,
    'author' => null,
    'keywords' => null,
    'noindex' => false,
])

@php
    $siteName = 'Star News Africa';
    $siteUrl = 'https://starnewsafrica.com';
    $defaultDesc = 'Isoko y\'amakuru yizewe, yihuse kandi asesenguye mu Rwanda, muri Afurika no ku Isi. Politiki, Ubukungu, Imikino, Ibidukikije n\'Ikoranabuhanga.';
    $defaultSocialImg = 'https://starnewsafrica.com/images/logo.png';

    // 1. Title formatting
    if ($isArticle && $article) {
        $pageTitle = $title ?? $article->title;
        $fullTitle = $pageTitle . ' - ' . $siteName;
    } elseif ($category) {
        $pageTitle = $title ?? ('Amakuru ya ' . $category->name);
        $fullTitle = $pageTitle . ' - ' . $siteName;
    } elseif ($author) {
        $pageTitle = $title ?? $author->name;
        $fullTitle = $pageTitle . ' - ' . $siteName;
    } elseif ($title) {
        if (str_contains($title, $siteName)) {
            $fullTitle = $title;
        } else {
            $fullTitle = $title . ' - ' . $siteName;
        }
    } else {
        $fullTitle = $siteName . ' - Amakuru Agezweho mu Rwanda no muri Afurika';
    }

    // 2. Canonical URL formatting: always HTTPS, never WWW, no tracking query params
    if ($url) {
        $canonical = $url;
    } else {
        $canonical = url()->current();
    }
    // Clean up canonical
    $canonical = preg_replace('/^http:\/\/www\./i', 'https://', $canonical);
    $canonical = preg_replace('/^https:\/\/www\./i', 'https://', $canonical);
    $canonical = preg_replace('/^http:\/\//i', 'https://', $canonical);
    $canonical = strtok($canonical, '?');

    // Detect if current page is homepage or specific static pages
    $canonicalPath = trim(parse_url($canonical, PHP_URL_PATH) ?? '', '/');
    $isHome = empty($canonicalPath);
    $isAbout = ($canonicalPath === 'about');
    $isContact = ($canonicalPath === 'contact');
    $isAdvertise = ($canonicalPath === 'advertise');
    $isPrivacy = ($canonicalPath === 'privacy');
    $isTerms = ($canonicalPath === 'terms');
    $isStaticPage = ($isAbout || $isContact || $isAdvertise || $isPrivacy || $isTerms);

    // 3. Description formatting
    if (empty($description)) {
        if ($isArticle && $article) {
            $rawText = strip_tags($article->excerpt ?? $article->content);
            $rawText = preg_replace('/\s+/', ' ', trim($rawText));
            $description = \Illuminate\Support\Str::limit($rawText, 160);
        } elseif ($category) {
            $description = 'Soma amakuru agezweho, amashusho n\'isesengura byo mu cyiciro cya ' . $category->name . ' kuri Star News Africa.';
        } elseif ($author) {
            $description = 'Inkuru n\'isesengura byanditswe na ' . $author->name . ' ku rubuga rwa Star News Africa.';
        } else {
            $description = $defaultDesc;
        }
    }
    $description = htmlspecialchars(trim(strip_tags($description)), ENT_QUOTES, 'UTF-8');

    // 4. Image formatting & Multi-ratio Discover Image Array
    $articleImages = [];
    if (empty($image)) {
        if ($isArticle && $article && $article->featured_image) {
            $image = str_starts_with($article->featured_image, 'http')
                ? $article->featured_image
                : 'https://starnewsafrica.com/storage/' . ltrim($article->featured_image, '/');
        } else {
            $image = $defaultSocialImg;
        }
    }
    $image = preg_replace('/^http:\/\//i', 'https://', $image);

    if ($isArticle && $article) {
        $articleImages[] = $image;
        if ($article->relationLoaded('images') && $article->images->isNotEmpty()) {
            foreach ($article->images->take(4) as $extraImg) {
                if ($extraImg->image_path) {
                    $extraUrl = str_starts_with($extraImg->image_path, 'http')
                        ? $extraImg->image_path
                        : 'https://starnewsafrica.com/storage/' . ltrim($extraImg->image_path, '/');
                    $articleImages[] = preg_replace('/^http:\/\//i', 'https://', $extraUrl);
                }
            }
        }
        $articleImages = array_values(array_unique($articleImages));
    }

    // 5. Keywords
    if (empty($keywords)) {
        if ($isArticle && $article && !empty($article->seo_keywords)) {
            $keywords = $article->seo_keywords;
        } else {
            $keywords = "Star News Africa, Amakuru, Rwanda News, Amakuru Agezweho, Kigali News, Africa News, Politiki, Imiyoborere, Ibidukikije, Ubukungu, Imikino, Steven IMANZI, Alphonse NKUNDAMAHORO";
        }
    }

    // Dates & entity info for Article
    if ($isArticle && $article) {
        $pubDateObj = $article->published_at ?? $article->created_at;
        $modDateObj = $article->updated_at ?? $article->published_at ?? $article->created_at;
        $pubIso = $pubDateObj ? $pubDateObj->tz('UTC')->toIso8601String() : now()->tz('UTC')->toIso8601String();
        $modIso = $modDateObj ? $modDateObj->tz('UTC')->toIso8601String() : $pubIso;
        $pubYear = $pubDateObj ? $pubDateObj->format('Y') : date('Y');
        $authorName = $article->author->name ?? 'Star News Africa';
        $authorUrl = $article->user_id ? route('frontend.author', $article->user_id) : $siteUrl;
        $categoryName = $article->category->name ?? 'Amakuru';
        $categoryUrl = $article->category ? route('frontend.category', $article->category->slug) : $siteUrl;
    }
@endphp

{{-- ================= Primary Meta Tags ================= --}}
<title>{{ $fullTitle }}</title>
<link rel="canonical" href="{{ $canonical }}">
@if($noindex)
<meta name="robots" content="noindex, follow">
<meta name="googlebot" content="noindex, follow">
<meta name="bingbot" content="noindex, follow">
@else
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
@endif
<meta name="description" content="{{ $description }}">
@if(!empty($keywords))
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="author" content="{{ $isArticle && isset($authorName) ? $authorName : 'Star News Africa' }}">
<meta name="publisher" content="Star News Africa">

{{-- ================= Multilingual & Hreflang Canonical Tags ================= --}}
<meta http-equiv="content-language" content="rw">
<link rel="alternate" hreflang="rw" href="{{ $canonical }}">
<link rel="alternate" hreflang="rw-RW" href="{{ $canonical }}">
<link rel="alternate" hreflang="x-default" href="{{ $canonical }}">

{{-- ================= News Publisher & Syndication Metadata ================= --}}
<meta name="news_keywords" content="{{ $keywords }}">
<meta name="syndication-source" content="{{ $canonical }}">
<meta name="original-source" content="{{ $canonical }}">
<meta name="rating" content="general">
<meta name="referrer" content="no-referrer-when-downgrade">
<meta name="revisit-after" content="1 days">

{{-- ================= Search Engine Verification Tags ================= --}}
@if(config('services.google.site_verification'))
<meta name="google-site-verification" content="{{ config('services.google.site_verification') }}">
@endif
@if(config('services.bing.site_verification'))
<meta name="msvalidate.01" content="{{ config('services.bing.site_verification') }}">
@endif
@if(config('services.yandex.site_verification'))
<meta name="yandex-verification" content="{{ config('services.yandex.site_verification') }}">
@endif

{{-- ================= Open Graph / Facebook / LinkedIn / WhatsApp ================= --}}
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="rw_RW">
<meta property="og:locale:alternate" content="en_US">
<meta property="og:type" content="{{ $isArticle ? 'article' : 'website' }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:secure_url" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="675">
<meta property="og:image:alt" content="{{ $fullTitle }}">
<meta property="og:image:type" content="image/jpeg">

@if($isArticle && $article)
<meta property="article:published_time" content="{{ $pubIso }}">
<meta property="article:modified_time" content="{{ $modIso }}">
<meta property="article:section" content="{{ $categoryName }}">
<meta property="article:author" content="{{ $authorName }}">
<meta property="article:publisher" content="https://starnewsafrica.com">
@endif

{{-- ================= Twitter / X Card ================= --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@StarNewsAfrica">
<meta name="twitter:creator" content="@StarNewsAfrica">
<meta name="twitter:url" content="{{ $canonical }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<meta name="twitter:image:alt" content="{{ $fullTitle }}">

{{-- ================= Structured Data: JSON-LD ================= --}}
@if($isArticle && $article)
{{-- 1. NewsArticle Schema for Google Search, Google News & Discover --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": ["NewsArticle", "ReportageNewsArticle"],
  "mainEntityOfPage": {
    "@@type": "WebPage",
    "@@id": "{{ $canonical }}"
  },
  "headline": {!! json_encode($article->title) !!},
  "name": {!! json_encode($article->title) !!},
  "description": {!! json_encode($description) !!},
  "image": {!! json_encode($articleImages) !!},
  "datePublished": "{{ $pubIso }}",
  "dateModified": "{{ $modIso }}",
  "inLanguage": "rw",
  "articleSection": {!! json_encode($categoryName) !!},
  "keywords": {!! json_encode($keywords) !!},
  "wordCount": {{ max(50, str_word_count(strip_tags($article->content))) }},
  "isAccessibleForFree": "True",
  "copyrightYear": "{{ $pubYear }}",
  "copyrightHolder": {
    "@@type": "NewsMediaOrganization",
    "name": "Star News Africa",
    "url": "https://starnewsafrica.com"
  },
  "author": [
    {
      "@@type": "Person",
      "name": {!! json_encode($authorName) !!},
      "url": "{{ $authorUrl }}",
      "jobTitle": "News Reporter & Journalist",
      "worksFor": {
        "@@type": "NewsMediaOrganization",
        "name": "Star News Africa",
        "url": "https://starnewsafrica.com"
      }
    }
  ],
  "publisher": {
    "@@type": "NewsMediaOrganization",
    "@@id": "https://starnewsafrica.com/#organization",
    "name": "Star News Africa",
    "url": "https://starnewsafrica.com",
    "logo": {
      "@@type": "ImageObject",
      "url": "https://starnewsafrica.com/images/logo.png",
      "width": 600,
      "height": 120
    },
    "publishingPrinciples": "https://starnewsafrica.com/about",
    "sameAs": [
      "https://twitter.com/StarNewsAfrica",
      "https://facebook.com/StarNewsAfrica",
      "https://www.youtube.com/@StarNewsAfrica",
      "https://www.instagram.com/starnewsafrica"
    ],
    "founders": [
      { "@@type": "Person", "name": "Steven IMANZI" },
      { "@@type": "Person", "name": "Alphonse NKUNDAMAHORO" }
    ]
  },
  "speakable": {
    "@@type": "SpeakableSpecification",
    "cssSelector": [
      "h1.article-title",
      ".article-lead",
      ".article-excerpt",
      "h1"
    ]
  }
}
</script>

{{-- 2. BreadcrumbList Schema for Google Search SERP Breadcrumbs --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@@type": "ListItem",
      "position": 1,
      "name": "Ahabanza",
      "item": "https://starnewsafrica.com/"
    },
    {
      "@@type": "ListItem",
      "position": 2,
      "name": {!! json_encode($categoryName) !!},
      "item": "{{ $categoryUrl }}"
    },
    {
      "@@type": "ListItem",
      "position": 3,
      "name": {!! json_encode($article->title) !!},
      "item": "{{ $canonical }}"
    }
  ]
}
</script>

@elseif($category)
{{-- Category CollectionPage Schema & Breadcrumbs --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "CollectionPage",
      "@@id": "{{ $canonical }}#webpage",
      "url": "{{ $canonical }}",
      "name": {!! json_encode($fullTitle) !!},
      "description": {!! json_encode($description) !!},
      "inLanguage": "rw",
      "isPartOf": {
        "@@type": "WebSite",
        "@@id": "https://starnewsafrica.com/#website",
        "name": "Star News Africa",
        "url": "https://starnewsafrica.com/"
      }
    },
    {
      "@@type": "BreadcrumbList",
      "@@id": "{{ $canonical }}#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Ahabanza",
          "item": "https://starnewsafrica.com/"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": {!! json_encode($category->name) !!},
          "item": "{{ $canonical }}"
        }
      ]
    }
  ]
}
</script>

@elseif($author)
{{-- Author ProfilePage Schema & Breadcrumbs --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "ProfilePage",
      "@@id": "{{ $canonical }}#profile",
      "url": "{{ $canonical }}",
      "name": {!! json_encode($author->name) !!},
      "mainEntity": {
        "@@type": "Person",
        "name": {!! json_encode($author->name) !!},
        "description": {!! json_encode($author->bio ?? 'Journalist & Contributor at Star News Africa') !!},
        "url": "{{ $canonical }}",
        "worksFor": {
          "@@type": "NewsMediaOrganization",
          "name": "Star News Africa",
          "url": "https://starnewsafrica.com"
        }
      }
    },
    {
      "@@type": "BreadcrumbList",
      "@@id": "{{ $canonical }}#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Ahabanza",
          "item": "https://starnewsafrica.com/"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": {!! json_encode($author->name) !!},
          "item": "{{ $canonical }}"
        }
      ]
    }
  ]
}
</script>

@elseif($isStaticPage)
{{-- Static Page Schema (AboutPage, ContactPage, WebPage) & Breadcrumbs --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "{{ $isAbout ? 'AboutPage' : ($isContact ? 'ContactPage' : 'WebPage') }}",
      "@@id": "{{ $canonical }}#webpage",
      "url": "{{ $canonical }}",
      "name": {!! json_encode($fullTitle) !!},
      "description": {!! json_encode($description) !!},
      "isPartOf": {
        "@@type": "WebSite",
        "@@id": "https://starnewsafrica.com/#website",
        "name": "Star News Africa",
        "url": "https://starnewsafrica.com/"
      }
    },
    {
      "@@type": "BreadcrumbList",
      "@@id": "{{ $canonical }}#breadcrumb",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Ahabanza",
          "item": "https://starnewsafrica.com/"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": {!! json_encode($pageTitle ?? 'Page') !!},
          "item": "{{ $canonical }}"
        }
      ]
    }
  ]
}
</script>

@else
{{-- WebSite, NewsMediaOrganization & SiteNavigationElement Schema (Homepage) --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "NewsMediaOrganization",
      "@@id": "https://starnewsafrica.com/#organization",
      "name": "Star News Africa",
      "alternateName": ["Star News", "Star News Rwanda", "Star News Africa Ltd"],
      "url": "https://starnewsafrica.com/",
      "logo": {
        "@@type": "ImageObject",
        "@@id": "https://starnewsafrica.com/#logo",
        "url": "https://starnewsafrica.com/images/logo.png",
        "contentUrl": "https://starnewsafrica.com/images/logo.png",
        "caption": "Star News Africa",
        "width": 600,
        "height": 120
      },
      "image": "https://starnewsafrica.com/images/logo.png",
      "sameAs": [
        "https://twitter.com/StarNewsAfrica",
        "https://facebook.com/StarNewsAfrica",
        "https://www.youtube.com/@StarNewsAfrica",
        "https://www.instagram.com/starnewsafrica"
      ],
      "founders": [
        { "@@type": "Person", "name": "Steven IMANZI" },
        { "@@type": "Person", "name": "Alphonse NKUNDAMAHORO" }
      ],
      "publishingPrinciples": "https://starnewsafrica.com/about",
      "contactPoint": [
        {
          "@@type": "ContactPoint",
          "contactType": "Editorial Newsroom",
          "email": "contact@starnewsafrica.com",
          "url": "https://starnewsafrica.com/contact",
          "availableLanguage": ["rw", "en", "fr"]
        }
      ]
    },
    {
      "@@type": "WebSite",
      "@@id": "https://starnewsafrica.com/#website",
      "url": "https://starnewsafrica.com/",
      "name": "Star News Africa",
      "alternateName": "Star News",
      "description": "Isoko y'amakuru yizewe, yihuse kandi asesenguye mu Rwanda, muri Afurika no ku Isi.",
      "publisher": {
        "@@id": "https://starnewsafrica.com/#organization"
      },
      "inLanguage": "rw",
      "potentialAction": {
        "@@type": "SearchAction",
        "target": {
          "@@type": "EntryPoint",
          "urlTemplate": "https://starnewsafrica.com/search?q={search_term_string}"
        },
        "query-input": "required name=search_term_string"
      }
    },
    {
      "@@type": "SiteNavigationElement",
      "@@id": "https://starnewsafrica.com/#navigation",
      "name": "Menu Nyunguzi",
      "hasPart": [
        {
          "@@type": "WebPage",
          "name": "Amakuru",
          "url": "https://starnewsafrica.com/category/amakuru"
        },
        {
          "@@type": "WebPage",
          "name": "Imiyoborere",
          "url": "https://starnewsafrica.com/category/imiyoborere"
        },
        {
          "@@type": "WebPage",
          "name": "Ibidukikije",
          "url": "https://starnewsafrica.com/category/ibidukikije"
        },
        {
          "@@type": "WebPage",
          "name": "Politiki",
          "url": "https://starnewsafrica.com/category/politiki"
        },
        {
          "@@type": "WebPage",
          "name": "Ubukungu",
          "url": "https://starnewsafrica.com/category/ubukungu"
        },
        {
          "@@type": "WebPage",
          "name": "Imikino",
          "url": "https://starnewsafrica.com/category/imikino"
        },
        {
          "@@type": "WebPage",
          "name": "Ikoranabuhanga",
          "url": "https://starnewsafrica.com/category/ikoranabuhanga"
        },
        {
          "@@type": "WebPage",
          "name": "Imyidagaduro",
          "url": "https://starnewsafrica.com/category/imyidagaduro"
        }
      ]
    }
  ]
}
</script>
@endif
