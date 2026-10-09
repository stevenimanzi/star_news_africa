<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Replace align-items-stretch with align-items-center on the top bar's inner wrapper
$content = str_replace('<div class="d-flex justify-content-between align-items-stretch"', '<div class="d-flex justify-content-between align-items-center"', $content);

file_put_contents($path, $content);
echo "Replaced HTML";
