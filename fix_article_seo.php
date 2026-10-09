<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

// Wrap x-seo in x-slot name="seo"
$search = '<x-seo 
    :title="$article->title" 
    :description="$article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 150)" 
    :image="$article->featured_image ? (str_starts_with($article->featured_image, \'http\') ? $article->featured_image : \'https://starnewsafrica.com/storage/\' . $article->featured_image) : asset(\'images/default-social.jpg\')" 
    :url="url()->current()"
    type="article"
    :keywords="$article->seo_keywords"
    :isArticle="true"
    :article="$article"
/>';

$replace = '<x-slot name="seo">
<x-seo 
    :title="$article->title" 
    :description="$article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 150)" 
    :image="$article->featured_image ? (str_starts_with($article->featured_image, \'http\') ? $article->featured_image : \'https://starnewsafrica.com/storage/\' . $article->featured_image) : asset(\'images/default-social.jpg\')" 
    :url="url()->current()"
    type="article"
    :keywords="$article->seo_keywords"
    :isArticle="true"
    :article="$article"
/>
</x-slot>';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced article";
