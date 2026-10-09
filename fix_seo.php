<?php
$robots = "User-agent: *\nDisallow: /admin/\nAllow: /\n\nSitemap: https://starnewsafrica.com/sitemap.xml\n";
file_put_contents("public/robots.txt", $robots);

$seo_path = "resources/views/components/seo.blade.php";
$seo = file_get_contents($seo_path);

// Add strong SEO elements
$search = '<title>{{ $title }} | Star News Africa</title>';
$replace = '<title>{{ $title }} | Star News Africa - Amakuru Agezweho mu Rwanda no muri Afurika</title>
<link rel="canonical" href="{{ $url }}">
<meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta name="author" content="Star News Africa">
<meta name="publisher" content="Star News Africa">';

$seo = str_replace($search, $replace, $seo);

// Make sure keywords is populated well
$search2 = '@if(!empty($keywords))';
$replace2 = '@php
if(empty($keywords)) {
    $keywords = "Star News Africa, Amakuru, News in Rwanda, Rwanda Newspaper, Amakuru Agezweho, Rwanda News, Africa News, Politiki, Ubukungu, Imikino";
}
@endphp
@if(!empty($keywords))';

$seo = str_replace($search2, $replace2, $seo);

// Add og:site_name and og:locale
$search3 = '<meta property="og:type" content="{{ $type }}">';
$replace3 = '<meta property="og:site_name" content="Star News Africa">
<meta property="og:locale" content="rw_RW">
<meta property="og:type" content="{{ $type }}">';
$seo = str_replace($search3, $replace3, $seo);

file_put_contents($seo_path, $seo);
echo "Updated robots and SEO";
