@props([
    'title' => 'Star News Africa',
    'description' => 'Isoko y\'amakuru yizewe, kandi abagereraho kugihe',
    'image' => '',
    'url' => '',
    'type' => 'website',
    'isArticle' => false,
    'article' => null,
    'keywords' => ''
])
@php
if(empty($image)) { $image = asset('images/logo.png'); }
$image = str_replace('http://', 'https://', $image);
if(empty($url)) { $url = url()->current(); }
@endphp
<title>{{ $title }} | Star News Africa - Amakuru Agezweho mu Rwanda no muri Afurika</title>
<link rel="canonical" href="{{ $url }}">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="author" content="Star News Africa">
<meta name="publisher" content="Star News Africa">
<meta name="description" content="{{ $description }}">
@php
if(empty($keywords)) {
    $keywords = "Star News Africa, Amakuru, News in Rwanda, Rwanda Newspaper, Amakuru Agezweho, Rwanda News, Africa News, Politiki, Ubukungu, Imikino";
}
@endphp
@if(!empty($keywords))
<meta name="keywords" content="{{ $keywords }}">
@endif
<meta property="og:site_name" content="Star News Africa">
<meta property="og:locale" content="rw_RW">
<meta property="og:type" content="{{ $type }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="twitter:card" content="summary_large_image">
<meta property="twitter:url" content="{{ $url }}">
<meta property="twitter:title" content="{{ $title }}">
<meta property="twitter:description" content="{{ $description }}">
<meta property="twitter:image" content="{{ $image }}">
@if($isArticle && $article)
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "NewsArticle",
  "headline": "{{ $title }}",
  "image": ["{{ $image }}"],
  "datePublished": "{{ $article->created_at->toIso8601String() }}",
  "dateModified": "{{ $article->updated_at->toIso8601String() }}",
  "author": [{"@@type": "Person", "name": "{{ $article->author->name ?? 'Star News Editor' }}"}]
}
</script>
@else
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "WebSite",
  "name": "Star News Africa",
  "url": "{{ url('/') }}"
}
</script>
@endif
