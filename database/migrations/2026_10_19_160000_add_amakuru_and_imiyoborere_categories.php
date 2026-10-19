<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Category;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Ensure primary 7 categories have sort_order 1 to 7
        $orderMap = [
            'ubuhinzi' => 1,
            'ububanyi-namahanga' => 2,
            'imikino' => 3,
            'ubuzima' => 4,
            'ubukungu' => 5,
            'umutekano' => 6,
            'ikoranabuhanga' => 7,
            'amakuru' => 8,
            'imiyoborere' => 9,
            'politiki' => 10,
            'imyidagaduro' => 11,
            'uburezi' => 12,
            'amatangazo' => 13,
            'mu-mahanga' => 14,
            'imibereho' => 15,
            'umuco-n-amateka' => 16,
            'ubutabera' => 17,
            'ubucuruzi' => 18,
            'utuntu-ntundi' => 19,
            'ubworozi' => 20,
            'iyobokamana' => 21,
        ];

        // 2. Insert or update Amakuru
        Category::updateOrCreate(
            ['slug' => 'amakuru'],
            [
                'name' => 'Amakuru',
                'icon' => 'fa-newspaper',
                'color' => '#1a56db',
                'sort_order' => 8,
            ]
        );

        // 3. Insert or update Imiyoborere
        Category::updateOrCreate(
            ['slug' => 'imiyoborere'],
            [
                'name' => 'Imiyoborere',
                'icon' => 'fa-landmark-flag',
                'color' => '#0d9488',
                'sort_order' => 9,
            ]
        );

        // 4. Update existing categories' sort_order according to orderMap
        foreach ($orderMap as $slug => $order) {
            Category::where('slug', $slug)->update(['sort_order' => $order]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Category::whereIn('slug', ['amakuru', 'imiyoborere'])->delete();
    }
};
