<?php
$path = "app/Http/Controllers/Admin/UserController.php";
$content = file_get_contents($path);

// 1. Show all users in index
$content = preg_replace("/where\('email', '!=', 'imanzilabs@gmail.com'\)->/", "", $content);

file_put_contents($path, $content);
echo "Replaced";
