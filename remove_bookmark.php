<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

// 1. Remove the button
$content = preg_replace("/<button id=\"bookmark-btn\".*?<\/button>\s*/s", "", $content);

// 2. Remove the Javascript function
$content = preg_replace("/function toggleBookmark\(id\) \{.*?\n\}\n/s", "", $content);

file_put_contents($path, $content);
echo "Replaced";
