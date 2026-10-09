<?php
$path = "resources/views/pages/about.blade.php";
$content = file_get_contents($path);

$content = str_replace("isoko ryizewe cyane ry'amakuru", "isoko y'amakuru yizewe, kandi abagereraho kugihe", $content);

file_put_contents($path, $content);
echo "Replaced";
