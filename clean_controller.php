<?php
$path = "app/Http/Controllers/FrontendController.php";
$content = file_get_contents($path);

// Wiping `public function bookmark(Request $request, $id)` until the end of the method
$content = preg_replace('/public function bookmark.*?return response.*?\}\s*\}/s', '', $content);
$content = preg_replace('/public function bookmarks.*?view\(\'bookmarks\'.*?\}\s*\}/s', '', $content);
$content = preg_replace('/public function findBookmark.*?\}\s*\}/s', '', $content);

file_put_contents($path, $content);
echo "Cleaned";
