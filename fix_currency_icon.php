<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Change text-success to text-white for the currency icon (both desktop and mobile)
$content = str_replace('<i class="fa fa-chart-line text-success', '<i class="fa fa-chart-line text-white', $content);

// Update cache buster for good measure (not strictly necessary for HTML changes, but good practice)
$content = preg_replace('/css\/style\.css\?v=\d+/', 'css/style.css?v=' . time(), $content);

file_put_contents($path, $content);
echo "Replaced icons";
