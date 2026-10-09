<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Normal state (unscrolled): wider padding
$content = preg_replace('/#primary-nav \.nav-link\s*\{[^}]*padding:\s*14px 6px !important;/', "#primary-nav .nav-link {\n    padding: 14px 16px !important;", $content);

// Scrolled state: tighter padding
$new_css = "
#primary-nav.nav-scrolled .nav-link {
    padding: 14px 6px !important;
}
";
$content = preg_replace('/(\/\*\s*={60}\s*GLOBAL NAV SEARCH\s*={60}\s*\*\/)/', $new_css . "\n$1", $content);

file_put_contents($path, $content);
echo "Replaced CSS spacing";
