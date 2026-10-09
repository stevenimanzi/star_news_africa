<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

// Find the <x-seo ... /> block and wrap it
$content = preg_replace('/<x-seo[^>]*\/>/s', "<x-slot name=\"seo\">\n$0\n</x-slot>", $content);

file_put_contents($path, $content);
echo "Replaced regex";
