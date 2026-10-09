<?php
$html = file_get_contents("https://starnewsafrica.com/article/congo-ebola-yishe-abana-barenga-1000-isiga-2000-ari-imfubyi-1791448374");
preg_match('/<meta property="og:image" content="(.*?)"/', $html, $matches);
echo "OG Image: " . ($matches[1] ?? 'NOT FOUND');
