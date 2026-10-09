<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Reduce padding on nav links to save horizontal space
$content = preg_replace('/padding:\s*14px\s*13px\s*!important;/', 'padding: 14px 8px !important;', $content);

// Reduce search bar max width
$content = preg_replace('/(\.nav-search-wrap\s*\{[^}]*max-width:\s*)320px(;)/', '${1}240px$2', $content);

// Ensure navbar-collapse handles tight spaces
$content = preg_replace('/(\.nav-search-wrap\s*\{)/', ".navbar-collapse { flex-wrap: wrap; justify-content: flex-end; }\n$1", $content);

file_put_contents($path, $content);
echo "Replaced CSS";
