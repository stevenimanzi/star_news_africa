<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Make logos even bigger
$content = preg_replace('/(\.top-bar-logo-img\s*\{\s*height:\s*)40px(;)/', '${1}60px$2', $content);
$content = preg_replace('/(\.nav-brand-img\s*\{\s*height:\s*)45px(;)/', '${1}65px$2', $content);
$content = preg_replace('/(\.footer-logo-img\s*\{\s*height:\s*)70px(;)/', '${1}95px$2', $content);

file_put_contents($path, $content);
echo "Replaced CSS";
