<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Remove drop-shadow from logos
$content = preg_replace('/filter:\s*drop-shadow[^;]+;/', '', $content);

file_put_contents($path, $content);
echo "Removed filters";
