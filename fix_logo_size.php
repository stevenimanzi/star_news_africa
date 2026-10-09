<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Make logos bigger
$content = preg_replace('/(\.top-bar-logo-img\s*\{\s*height:\s*)22px(;)/', '${1}40px$2', $content);
$content = preg_replace('/(\.nav-brand-img\s*\{\s*height:\s*)24px(;)/', '${1}45px$2', $content);
$content = preg_replace('/(\.footer-logo-img\s*\{\s*height:\s*)40px(;)/', '${1}70px$2', $content);

file_put_contents($path, $content);
echo "Replaced CSS";
