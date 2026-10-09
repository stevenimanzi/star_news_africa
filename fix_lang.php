<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Set lang to rw instead of dynamically generated locale (which defaults to 'en')
$content = preg_replace('/<html lang=".*?"/', '<html lang="rw"', $content);

file_put_contents($path, $content);
echo "Replaced lang";
