<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

$content = str_replace("min-width: fit-content;", "min-width: 0;", $content);

file_put_contents($path, $content);
echo "Replaced CSS";
