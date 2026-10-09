<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);
$content = preg_replace('/function toggleBookmark.*?Habaye ikosa.*?\}\);\s*\}/s', '', $content);
file_put_contents($path, $content);
echo "Replaced";
