<?php
$path = "resources/views/components/seo.blade.php";
$content = file_get_contents($path);

// Force $image to https if it contains http://
$content = preg_replace('/if\(empty\(\$image\)\) \{ \$image = asset\(\'images\/logo\.png\'\); \}/', "if(empty(\$image)) { \$image = asset('images/logo.png'); }\n\$image = str_replace('http://', 'https://', \$image);", $content);

file_put_contents($path, $content);
echo "Replaced";
