<?php
$path = "routes/web.php";
$content = file_get_contents($path);
$content = preg_replace("/Route::post\('\/article\/\{id\}\/bookmark'.*?\n/", "", $content);
$content = preg_replace("/Route::get\('\/bookmarks'.*?\n/", "", $content);
file_put_contents($path, $content);
echo "Replaced";
