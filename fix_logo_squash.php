<?php
$path = "public/css/style.css";
$content = file_get_contents($path);

// Increase max-width for the scrolled nav-brand so it doesn't squash the logo
$content = preg_replace('/max-width:\s*160px;/', 'max-width: 350px;', $content);

file_put_contents($path, $content);
echo "Replaced max-width";
