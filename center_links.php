<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Add align-items: center to navbar-collapse and navbar-nav
$search = '.navbar-collapse { flex-wrap: wrap; justify-content: flex-end; }';
$replace = '.navbar-collapse { flex-wrap: wrap; justify-content: flex-end; align-items: center; }
.navbar-nav { align-items: center; }';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced CSS";
