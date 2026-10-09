<?php
$path = "app/Http/Controllers/FrontendController.php";
$content = file_get_contents($path);

// Replace the line that calls findBookmark
$content = preg_replace('/\$userBookmarked = \$this->findBookmark.*?;\s*/s', '$userBookmarked = false;' . "\n", $content);

file_put_contents($path, $content);
echo "Replaced";
