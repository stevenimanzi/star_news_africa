<?php
$path = "resources/views/components/seo.blade.php";
$content = file_get_contents($path);

$search = "Isoko ryizewe ry\\'amakuru";
$replace = "Isoko y\\'amakuru yizewe, kandi abagereraho kugihe";
$content = str_replace($search, $replace, $content);

file_put_contents($path, $content);
echo "Replaced";
