<?php
$path = "resources/views/advertise.blade.php";
$content = file_get_contents($path);

// Make text white
$content = str_replace('<h3 class="fw-bold mb-4">Tuvugishe</h3>', '<h3 class="fw-bold mb-4 text-white" style="color: white !important;">Tuvugishe</h3>', $content);
$content = str_replace('<p class="mb-4 text-white-50">Vugana n\'itsinda ryacu', '<p class="mb-4" style="color: rgba(255,255,255,0.8) !important;">Vugana n\'itsinda ryacu', $content);

file_put_contents($path, $content);
echo "Replaced";
