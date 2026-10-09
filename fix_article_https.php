<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

// Replace the url() part with hardcoded https://starnewsafrica.com/storage/
$content = preg_replace('/url\(\'storage\/\' \. \$article->featured_image\)/', "'https://starnewsafrica.com/storage/' . \$article->featured_image", $content);

file_put_contents($path, $content);
echo "Replaced";
