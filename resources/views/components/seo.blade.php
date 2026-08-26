@props([
    'title' => 'Star News Africa',
    'description' => 'Your trusted source for news and insights across the African continent.',
    'image' => '',
    'url' => '',
    'type' => 'website',
    'isArticle' => false,
    'article' => null
])
@php
if(empty($image)) { $image = asset('images/default-social.jpg'); }
if(empty($url)) { $url = url()->current(); }
@endphp
<title>{{ $title }} | Star News Africa</title>
<meta name="description" content="{{ $description }}">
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
