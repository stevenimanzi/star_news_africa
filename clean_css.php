<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Clean up top-bar-logo-img and nav-brand-img
$content = preg_replace('/\/\* A soft white outline.*?\n\.top-bar-logo-img \{.*?\n\.top-bar-logo-img \{[^}]*\}/s', '', $content);
// Now we manually re-insert them cleanly
$clean_css = "
.top-bar-logo-img {
    height: 75px !important;
    width: auto !important;
    flex-shrink: 0;
    object-fit: contain;
    margin-left: -10px;
}
";
$content = str_replace('.top-bar-logo:hover {
    opacity: 0.85;
}', '.top-bar-logo:hover {
    opacity: 0.85;
}' . "\n" . $clean_css, $content);

file_put_contents($path, $content);
echo "Cleaned";
