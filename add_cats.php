<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Category;
use Illuminate\Support\Str;

$cats = ["Ubuhinzi", "Ububanyi n'amahanga"];
foreach ($cats as $c) {
    Category::firstOrCreate(
        ['slug' => Str::slug($c)],
        [
            'name' => $c,
            'color' => '#1A56DB'
        ]
    );
}
echo "Done\n";
