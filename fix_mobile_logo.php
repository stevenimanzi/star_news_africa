<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

$cssToAdd = "
@media (max-width: 991.98px) {
    .nav-brand-img {
        height: 45px !important;
        margin-left: 0 !important;
    }
    .top-bar-logo-img {
        height: 40px !important;
    }
}
";

$content .= $cssToAdd;

file_put_contents($path, $content);
echo "Added mobile media query";
