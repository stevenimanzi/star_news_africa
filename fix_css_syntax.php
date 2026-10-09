<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Fix the syntax error I just caused
$search = ".top-bar-logo-img,\n.nav-brand-img { height: 75px !important; width: auto !important; max-width: 350px !important; flex-shrink: 0; object-fit: contain; margin-left: -10px; }";
$replace = ".top-bar-logo-img { height: 75px !important; width: auto !important; flex-shrink: 0; object-fit: contain; margin-left: -10px; }";

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Fixed CSS syntax";
