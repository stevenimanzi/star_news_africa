<?php
$file = "/home/u100369957/domains/starnewsafrica.com/public_html/public/images/logo.png";
$img = imagecreatefrompng($file);

if (!$img) {
    die("Failed to load image");
}

$width = imagesx($img);
$height = imagesy($img);

$out = imagecreatetruecolor($width, $height);
imagesavealpha($out, true);
$trans_color = imagecolorallocatealpha($out, 0, 0, 0, 127);
imagefill($out, 0, 0, $trans_color);

// Loop through pixels
for ($x = 0; $x < $width; $x++) {
    for ($y = 0; $y < $height; $y++) {
        $rgb = imagecolorat($img, $x, $y);
        $colors = imagecolorsforindex($img, $rgb);
        
        // If it's white or very close to white (e.g. > 240, 240, 240)
        if ($colors["red"] > 240 && $colors["green"] > 240 && $colors["blue"] > 240) {
            // make it transparent
            imagesetpixel($out, $x, $y, $trans_color);
        } else {
            // copy original pixel
            $color = imagecolorallocatealpha($out, $colors["red"], $colors["green"], $colors["blue"], $colors["alpha"]);
            imagesetpixel($out, $x, $y, $color);
        }
    }
}

imagepng($out, $file);
imagedestroy($img);
imagedestroy($out);
echo "Background removed successfully\n";
