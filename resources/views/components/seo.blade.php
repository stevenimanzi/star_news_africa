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
    $defaultDesc = 'Isoko y\'amakuru yizewe, yihuse kandi asesenguye mu Rwanda, muri Afurika no ku Isi.';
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
    // Remove query string if present
    $canonical = strtok($canonical, '?');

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

    // 4. Image formatting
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

    // 5. Keywords
    if (empty($keywords)) {
        if ($isArticle && $article && !empty($article->seo_keywords)) {
            $keywords = $article->seo_keywords;
        } else {
            $keywords = "Star News Africa, Amakuru, Rwanda News, Amakuru Agezweho, Kigali News, Africa News, Politiki, Ubukungu, Imikino, Steven IMANZI, Alphonse NKUNDAMAHORO";
        }
    }

    // Dates for Article
    if ($isArticle && $article) {
        $pubIso = ($article->published_at ?? $article->created_at)->tz('UTC')->toIso8601String();
        $modIso = ($article->updated_at ?? $article->published_at ?? $article->created_at)->tz('UTC')->toIso8601String();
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
@else
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
@endif
<meta name="description" content="{{ $description }}">
@if(!empty($keywords))
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta name="author" content="{{ $isArticle && isset($authorName) ? $authorName : 'Star News Africa' }}">
<meta name="publisher" content="Star News Africa">
<meta name="news_keywords" content="{{ $keywords }}">

{{-- ================= Open Graph / Facebook ================= --}}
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

@if($isArticle && $article)
<meta property="article:published_time" content="{{ $pubIso }}">
<meta property="article:modified_time" content="{{ $modIso }}">
<meta property="article:section" content="{{ $categoryName }}">
<meta property="article:author" content="{{ $authorName }}">
<meta property="article:publisher" content="https://starnewsafrica.com">
@endif

{{-- ================= Twitter Card ================= --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@StarNewsAfrica">
<meta name="twitter:creator" content="@StarNewsAfrica">
<meta name="twitter:url" content="{{ $canonical }}">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">

{{-- ================= Structured Data: JSON-LD ================= --}}
@if($isArticle && $article)
{{-- 1. NewsArticle Schema for Google Search, Google News & Discover --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "NewsArticle",
  "mainEntityOfPage": {
    "@@type": "WebPage",
    "@@id": "{{ $canonical }}"
  },
  "headline": {!! json_encode($article->title) !!},
  "description": {!! json_encode($description) !!},
  "image": [
    "{{ $image }}",
    "{{ $image }}",
    "{{ $image }}"
  ],
  "datePublished": "{{ $pubIso }}",
  "dateModified": "{{ $modIso }}",
  "inLanguage": "rw",
  "articleSection": {!! json_encode($categoryName) !!},
  "keywords": {!! json_encode($keywords) !!},
  "wordCount": {{ max(50, str_word_count(strip_tags($article->content))) }},
  "author": {
    "@@type": "Person",
    "name": {!! json_encode($authorName) !!},
    "url": "{{ $authorUrl }}"
  },
  "publisher": {
    "@@type": "NewsMediaOrganization",
    "name": "Star News Africa",
    "url": "https://starnewsafrica.com",
    "logo": {
      "@@type": "ImageObject",
      "url": "https://starnewsafrica.com/images/logo.png",
      "width": 600,
      "height": 120
    },
    "publishingPrinciples": "https://starnewsafrica.com/about",
    "founders": [
      { "@@type": "Person", "name": "Steven IMANZI" },
      { "@@type": "Person", "name": "Alphonse NKUNDAMAHORO" }
    ]
  },
  "speakable": {
    "@@type": "SpeakableSpecification",
    "cssSelector": [".article-title", ".article-excerpt", "h1"]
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
{{-- Category CollectionPage Schema --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "CollectionPage",
  "name": {!! json_encode($fullTitle) !!},
  "description": {!! json_encode($description) !!},
  "url": "{{ $canonical }}",
  "isPartOf": {
    "@@type": "WebSite",
    "name": "Star News Africa",
    "url": "https://starnewsafrica.com/"
  }
}
</script>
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
      "name": {!! json_encode($category->name) !!},
      "item": "{{ $canonical }}"
    }
  ]
}
</script>

@elseif($author)
{{-- Author ProfilePage Schema --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "ProfilePage",
  "mainEntity": {
    "@@type": "Person",
    "name": {!! json_encode($author->name) !!},
    "description": {!! json_encode($author->bio ?? 'Journalist & Contributor at Star News Africa') !!},
    "url": "{{ $canonical }}"
  }
}
</script>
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
      "name": {!! json_encode($author->name) !!},
      "item": "{{ $canonical }}"
    }
  ]
}
</script>

@else
{{-- WebSite & NewsMediaOrganization Schema --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@graph": [
    {
      "@@type": "NewsMediaOrganization",
      "@@id": "https://starnewsafrica.com/#organization",
      "name": "Star News Africa",
      "url": "https://starnewsafrica.com/",
      "logo": {
        "@@type": "ImageObject",
        "url": "https://starnewsafrica.com/images/logo.png",
        "width": 600,
        "height": 120
      },
      "sameAs": [
        "https://twitter.com/StarNewsAfrica",
        "https://facebook.com/StarNewsAfrica"
      ],
      "founders": [
        { "@@type": "Person", "name": "Steven IMANZI" },
        { "@@type": "Person", "name": "Alphonse NKUNDAMAHORO" }
      ],
      "publishingPrinciples": "https://starnewsafrica.com/about",
      "contactPoint": {
        "@@type": "ContactPoint",
        "contactType": "Editorial Newsroom",
        "url": "https://starnewsafrica.com/contact"
      }
    },
    {
      "@@type": "WebSite",
      "@@id": "https://starnewsafrica.com/#website",
      "url": "https://starnewsafrica.com/",
      "name": "Star News Africa",
      "publisher": {
        "@@id": "https://starnewsafrica.com/#organization"
      },
      "potentialAction": {
        "@@type": "SearchAction",
        "target": "https://starnewsafrica.com/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
  ]
}
</script>
@endif
