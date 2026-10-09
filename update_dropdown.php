<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Remove the thick border-left colored stripe from dropdown items
$content = preg_replace('/style="border-left:\s*3px\s*solid\s*\{\{\s*\$cat->color\s*\}\};"/', '', $content);
$content = preg_replace('/css\/style\.css\?v=\d+/', 'css/style.css?v=' . time(), $content);

file_put_contents($path, $content);
echo "Replaced dropdown style and cache buster";
