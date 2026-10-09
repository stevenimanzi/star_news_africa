<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);
$search = "{{ \$tr->featured_image ? (str_starts_with(\$tr->featured_image, 'http') ? \$tr->featured_image : asset('images/logo.png')) : asset('images/logo.png') }}";
$replace = "{{ \$tr->featured_image ? (str_starts_with(\$tr->featured_image, 'http') ? \$tr->featured_image : asset('storage/' . \$tr->featured_image)) : asset('images/logo.png') }}";
$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced";
