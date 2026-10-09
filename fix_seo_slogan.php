<?php
$path = "resources/views/components/seo.blade.php";
$content = file_get_contents($path);

// Replace entire string to avoid weird grammar combinations
$content = preg_replace('/\'Isoko y\\\\\'amakuru yizewe.*?Afurika\.\'/', "'Isoko y\\'amakuru yizewe, kandi abagereraho kugihe'", $content);

file_put_contents($path, $content);
echo "Replaced";
