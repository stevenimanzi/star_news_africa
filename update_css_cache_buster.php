<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Add cache buster to style.css
$content = preg_replace('/asset\(\'css\/style\.css\'\)/', 'asset(\'css/style.css?v=' . time() . '\')', $content);
$content = preg_replace('/css\/style\.css\?v=\d+/', 'css/style.css?v=' . time(), $content);

file_put_contents($path, $content);
echo "Replaced CSS cache buster";
