<?php
$path = "resources/views/article.blade.php";
$content = file_get_contents($path);

$search = '<div class="ms-auto d-flex gap-2">
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm" style="border-radius:20px;">
              <i class="fab fa-facebook-f"></i> Facebook
            </a>
            <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-dark btn-sm" style="border-radius:20px;">
              <i class="fab fa-x-twitter"></i> Twitter
            </a>
            <a href="https://wa.me/?text={{ urlencode($article->title . \' \' . url()->current()) }}" target="_blank" rel="noopener" class="btn btn-outline-success btn-sm" style="border-radius:20px;">
              <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
          </div>';

$replace = '<div class="ms-auto d-flex gap-2">
            <button onclick="if(navigator.share){ navigator.share({title: \'{{ addslashes($article->title) }}\', url: \'{{ url()->current() }}\'}) } else { prompt(\'Koporora iyi link kugira ngo usangize abandi:\', \'{{ url()->current() }}\'); }" class="btn btn-primary btn-sm fw-bold shadow-sm" style="border-radius:20px;">
              <i class="fa fa-share-nodes me-1"></i> Sangiza abandi inkuru
            </button>
          </div>';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced";
