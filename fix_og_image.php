<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

// Force HTTPS absolute URL for the image SEO
$content = preg_replace('/asset\(\'storage\/\' \. \$article->featured_image\)/', 'url(\'storage/\' . $article->featured_image)', $content);

file_put_contents($path, $content);
echo "Replaced";
