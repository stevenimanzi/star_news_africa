<?php
$path = "resources/views/components/layout.blade.php";
$content = file_get_contents($path);

// Replace hardcoded <x-seo /> with slot
$content = str_replace('<x-seo />', "@if(isset(\$seo))\n    {{ \$seo }}\n@else\n    <x-seo />\n@endif", $content);

file_put_contents($path, $content);
echo "Replaced layout";
