<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Make sure nav-brand-img is big and overrides any limits
$content = preg_replace('/\.nav-brand-img\s*\{[^\}]*\}/', '.nav-brand-img { height: 75px !important; width: auto !important; max-width: 350px !important; flex-shrink: 0; object-fit: contain; margin-left: -10px; }', $content);

file_put_contents($path, $content);
echo "Replaced CSS";
