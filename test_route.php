<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$path = 'articles/MwkZQnzQiHYnpRK4Zfq5Ra5I4b5O3R1mOA360Gs9.jpg';
$file = storage_path('app/public/' . $path);
echo "PATH: " . $file . "\n";
echo "EXISTS: " . (file_exists($file) ? "YES" : "NO") . "\n";
