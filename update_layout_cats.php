<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Reduce the number of primary categories to fit the long new ones
$content = str_replace('$navCategories->take(9);', '$navCategories->take(7);', $content);
$content = str_replace('$navCategories->skip(9);', '$navCategories->skip(7);', $content);

// Update cache buster
$content = preg_replace('/css\/style\.css\?v=\d+/', 'css/style.css?v=' . time(), $content);

file_put_contents($path, $content);
echo "Replaced layout";
