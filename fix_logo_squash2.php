<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Add object-fit: contain if missing
if (strpos($content, 'object-fit: contain;') === false) {
    // Actually it's better to just regex replace
}
$content = preg_replace('/(\.nav-brand-img\s*\{[^\}]*)(\})/', '$1 object-fit: contain; $2', $content);

file_put_contents($path, $content);
echo "Added object-fit";
