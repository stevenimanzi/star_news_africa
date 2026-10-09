<?php
$path = "public/css/style.css";
$content = file_get_contents($path);
$content = preg_replace('/padding:\s*14px 8px !important;/', 'padding: 14px 6px !important;', $content);
file_put_contents($path, $content);
echo "Replaced Padding";
