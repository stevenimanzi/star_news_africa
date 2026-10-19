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
        // 1. Insert or update Ibidukikije
        Category::updateOrCreate(
            ['slug' => 'ibidukikije'],
            [
                'name' => 'Ibidukikije',
                'icon' => 'fa-leaf',
                'color' => '#059669',
                'sort_order' => 10,
            ]
        );

        // 2. Adjust subsequent categories' sort_order
        $orderMap = [
            'amakuru' => 8,
            'imiyoborere' => 9,
            'ibidukikije' => 10,
            'politiki' => 11,
            'imyidagaduro' => 12,
            'uburezi' => 13,
            'amatangazo' => 14,
            'mu-mahanga' => 15,
            'imibereho' => 16,
            'umuco-n-amateka' => 17,
            'ubutabera' => 18,
            'ubucuruzi' => 19,
            'utuntu-ntundi' => 20,
            'ubworozi' => 21,
            'iyobokamana' => 22,
        ];

        foreach ($orderMap as $slug => $order) {
            Category::where('slug', $slug)->update(['sort_order' => $order]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Category::where('slug', 'ibidukikije')->delete();
    }
};
