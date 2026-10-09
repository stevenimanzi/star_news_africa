<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

$replace = '<div class="ms-auto d-flex gap-2">
            <button onclick="if(navigator.share){ navigator.share({title: \'{{ addslashes($article->title) }}\', url: \'{{ url()->current() }}\'}) } else { prompt(\'Koporora iyi link kugira ngo usangize abandi:\', \'{{ url()->current() }}\'); }" class="btn btn-primary text-white btn-sm fw-bold shadow-sm" style="border-radius:20px;">
              <i class="fa fa-share-nodes me-1"></i> Sangiza abandi inkuru
            </button>
          </div>';

$content = preg_replace('/<div class="ms-auto d-flex gap-2">\s*<a href="https:\/\/www\.facebook\.com.*?<\/div>/s', $replace, $content);
file_put_contents($path, $content);
echo "Replaced regex";
