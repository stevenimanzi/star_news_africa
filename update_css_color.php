<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Make links fully white
$content = preg_replace('/color:\s*rgba\(255,\s*255,\s*255,\s*0\.88\)\s*!important;/', 'color: #ffffff !important;', $content);

file_put_contents($path, $content);
echo "Replaced CSS color";
