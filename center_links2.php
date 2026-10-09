<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Use media query for desktop alignment so mobile menu doesn't get messed up
$search = '.navbar-collapse { flex-wrap: wrap; justify-content: flex-end; align-items: center; }
.navbar-nav { align-items: center; }';
$replace = '.navbar-collapse { flex-wrap: wrap; justify-content: flex-end; }
@media (min-width: 992px) {
    .navbar-collapse { align-items: center; }
    .navbar-nav { align-items: center; height: 100%; }
}';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced CSS";
