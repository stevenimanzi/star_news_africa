<?php
$file = "public/images/logo.png";
$img = imagecreatefrompng($file);
$width = imagesx($img);
$height = imagesy($img);
// Check top-left pixel color
$rgb = imagecolorat($img, 0, 0);
$colors = imagecolorsforindex($img, $rgb);
echo "Top-left pixel: R=" . $colors['red'] . " G=" . $colors['green'] . " B=" . $colors['blue'] . " A=" . $colors['alpha'] . "\n";
echo "Dimensions: " . $width . "x" . $height . "\n";
