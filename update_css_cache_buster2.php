<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Update cache buster for style.css
$content = preg_replace('/css\/style\.css\?v=\d+/', 'css/style.css?v=' . time(), $content);

file_put_contents($path, $content);
echo "Replaced CSS cache buster";
