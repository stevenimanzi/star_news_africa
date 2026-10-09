<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$article = \App\Models\Article::where('slug', 'congo-ebola-yishe-abana-barenga-1000-isiga-2000-ari-imfubyi-1791448374')->first();
echo "Featured image: " . ($article->featured_image ?: 'NULL');
