<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Remove the previous broken CSS
$content = preg_replace('/\.navbar-collapse\s*\{\s*flex-wrap:\s*wrap;\s*justify-content:\s*flex-end;\s*\}/s', '', $content);
$content = preg_replace('/@media\s*\(\s*min-width:\s*992px\s*\)\s*\{\s*\.navbar-collapse\s*\{\s*align-items:\s*center;\s*\}\s*\.navbar-nav\s*\{\s*align-items:\s*center;\s*height:\s*100%;\s*\}\s*\}/s', '', $content);

// Add new bulletproof centering and nowrap
$new_css = "
@media (min-width: 992px) {
    .navbar-collapse { 
        flex-wrap: nowrap !important; 
        align-items: center !important; 
    }
    .navbar-nav { 
        margin-top: auto !important; 
        margin-bottom: auto !important; 
        align-items: center !important;
    }
}
";

$content = preg_replace('/(\/\*\s*={60}\s*GLOBAL NAV SEARCH\s*={60}\s*\*\/)/', '$1' . $new_css, $content);

file_put_contents($path, $content);
echo "Replaced CSS";
