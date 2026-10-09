<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Fix .nav-brand to not shrink
$search = '#primary-nav.nav-scrolled .nav-brand {
    max-width: 350px;
    opacity: 1;
    margin-right: 16px;
}';
$replace = '#primary-nav.nav-scrolled .nav-brand {
    max-width: 350px;
    opacity: 1;
    margin-right: 16px;
    margin-left: 10px;
    flex-shrink: 0;
    min-width: fit-content;
}';

$content = str_replace($search, $replace, $content);

// Also remove the negative margin-left on nav-brand-img
$content = preg_replace('/margin-left:\s*-10px;/', 'margin-left: 0;', $content);

file_put_contents($path, $content);
echo "Replaced CSS";
