<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the production application's database.
     */
    public function run(): void
    {
        // 1. Production Admin User (Chief Editor)
        User::firstOrCreate(
            ['email' => 'admin@starnews.africa'],
            [
                'name' => 'Star News Chief Editor',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        // 2. Official News Categories
        $categories = [
            ['slug'=>'ubuhinzi','name'=>'Ubuhinzi','icon'=>'fa-seedling','color'=>'#16a34a'],
            ['slug'=>'ububanyi-namahanga','name'=>"Ububanyi n'amahanga",'icon'=>'fa-handshake','color'=>'#2563eb'],
            ['slug'=>'imikino','name'=>'Imikino','icon'=>'fa-futbol','color'=>'#3b82f6'],
            ['slug'=>'ubuzima','name'=>'Ubuzima','icon'=>'fa-heartbeat','color'=>'#10b981'],
            ['slug'=>'ubukungu','name'=>'Ubukungu','icon'=>'fa-chart-line','color'=>'#8b5cf6'],
            ['slug'=>'umutekano','name'=>'Umutekano','icon'=>'fa-shield-alt','color'=>'#ef4444'],
            ['slug'=>'ikoranabuhanga','name'=>'Ikoranabuhanga','icon'=>'fa-microchip','color'=>'#0ea5e9'],
            ['slug'=>'amakuru','name'=>'Amakuru','icon'=>'fa-newspaper','color'=>'#1a56db'],
            ['slug'=>'imiyoborere','name'=>'Imiyoborere','icon'=>'fa-landmark-flag','color'=>'#0d9488'],
            ['slug'=>'ibidukikije','name'=>'Ibidukikije','icon'=>'fa-leaf','color'=>'#059669'],
            ['slug'=>'politiki','name'=>'Politiki','icon'=>'fa-landmark','color'=>'#f59e0b'],
            ['slug'=>'imyidagaduro','name'=>'Imyidagaduro','icon'=>'fa-music','color'=>'#ec4899'],
            ['slug'=>'uburezi','name'=>'Uburezi','icon'=>'fa-graduation-cap','color'=>'#06b6d4'],
            ['slug'=>'amatangazo','name'=>'Amatangazo','icon'=>'fa-bullhorn','color'=>'#f97316'],
            ['slug'=>'mu-mahanga','name'=>'Mu Mahanga','icon'=>'fa-earth-africa','color'=>'#6366f1'],
            ['slug'=>'imibereho','name'=>'Imibereho','icon'=>'fa-people-group','color'=>'#14b8a6'],
            ['slug'=>'umuco-n-amateka','name'=>"Umuco n'Amateka",'icon'=>'fa-scroll','color'=>'#a855f7'],
            ['slug'=>'ubutabera','name'=>'Ubutabera','icon'=>'fa-gavel','color'=>'#64748b'],
            ['slug'=>'ubucuruzi','name'=>'Ubucuruzi','icon'=>'fa-briefcase','color'=>'#10b981'],
            ['slug'=>'utuntu-ntundi','name'=>"Utuntu n'tundi",'icon'=>'fa-fire','color'=>'#f59e0b'],
            ['slug'=>'ubworozi','name'=>'Ubworozi','icon'=>'fa-paw','color'=>'#84cc16'],
            ['slug'=>'iyobokamana','name'=>'Iyobokamana','icon'=>'fa-place-of-worship','color'=>'#6366f1'],
        ];

        foreach ($categories as $i => $catData) {
            Category::firstOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'icon' => $catData['icon'],
                    'color' => $catData['color'],
                    'sort_order' => $i + 1
                ]
            );
        }

        // 3. Official Site Settings
        $defaultSettings = [
            'site_name' => 'Star News Africa',
            'site_tagline' => 'Amakuru Yihuse kandi Yizewe',
            'site_email' => 'contact@starnewsafrica.com',
            'site_phone' => '+250 780 000 000',
            'meta_description' => 'Star News Africa - Ikinyamakuru kigezweho kigeza amakuru yihuse kandi yizewe ku banyarwanda n\'abatuye isi yose.',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::firstOrCreate(
                ['setting_key' => $key],
                ['setting_value' => $value]
            );
        }
    }
}
