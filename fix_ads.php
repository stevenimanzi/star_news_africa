<?php
$path = "resources/views/components/ad-space.blade.php";
$content = file_get_contents($path);

// Relax start_date and end_date checking, or remove it entirely since is_active is usually enough
$content = preg_replace('/->where\(function\(\$q\) \{.*?\$q->whereNull\(\'start_date\'\).*?\}\)/s', '', $content);
$content = preg_replace('/->where\(function\(\$q\) \{.*?\$q->whereNull\(\'end_date\'\).*?\}\)/s', '', $content);

file_put_contents($path, $content);
echo "Replaced";
