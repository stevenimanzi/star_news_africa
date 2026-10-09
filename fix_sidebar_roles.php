<?php
$path = "resources/views/admin/layout.blade.php";
$content = file_get_contents($path);

// Replace strict role checks with isAdmin()
$content = str_replace(
    "@if(auth()->check() && auth()->user()->role === 'admin')",
    "@if(auth()->check() && auth()->user()->isAdmin())",
    $content
);

file_put_contents($path, $content);
echo "Replaced";
