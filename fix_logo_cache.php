<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Add cache buster ?v=2 to logo.png in layout
$content = str_replace("asset('images/logo.png')", "asset('images/logo.png?v=" . time() . "')", $content);

file_put_contents($path, $content);
echo "Replaced";
