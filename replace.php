<?php
$content = file_get_contents('resources/views/article.blade.php');

$content = preg_replace('/<span><i class="fa fa-eye"><\/i> \{\{ number_format\(\$article->views\) \}\} abasomyi<\/span>/', '', $content);
$content = preg_replace('/<span class="ms-2"><i class="fa fa-clock text-muted"><\/i>.*?min z\'usoma<\/span>/u', '', $content);
$content = preg_replace(
    '/<small class="text-muted">\s*<i class="fa fa-eye me-1"><\/i>\{\{ number_format\(\$tr->views\) \}\}\s*<\/small>/',
    '<small class="text-muted" style="font-size: 0.75rem;">' . "\n                        " . '<i class="fa fa-user me-1"></i>{{ $tr->author->name ?? \'Star News\' }} &nbsp;&bull;&nbsp; {{ $tr->published_at ? $tr->published_at->format(\'d/m/Y\') : $tr->created_at->format(\'d/m/Y\') }}' . "\n                      " . '</small>',
    $content
);

file_put_contents('resources/views/article.blade.php', $content);
echo "Replaced";
