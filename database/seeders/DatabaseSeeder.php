<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@starnews.africa'],
            [
                'name' => 'Star News Editor',
                'password' => bcrypt('password'),
                'role' => 'admin',
            ]
        );

        $categories = [
            ['slug'=>'imikino','name'=>'Imikino','icon'=>'fa-futbol','color'=>'#3b82f6'],
            ['slug'=>'ubuzima','name'=>'Ubuzima','icon'=>'fa-heartbeat','color'=>'#10b981'],
            ['slug'=>'ubukungu','name'=>'Ubukungu','icon'=>'fa-chart-line','color'=>'#8b5cf6'],
            ['slug'=>'umutekano','name'=>'Umutekano','icon'=>'fa-shield-alt','color'=>'#ef4444'],
            ['slug'=>'ikoranabuhanga','name'=>'Ikoranabuhanga','icon'=>'fa-microchip','color'=>'#0ea5e9'],
            ['slug'=>'politiki','name'=>'Politiki','icon'=>'fa-landmark','color'=>'#f59e0b'],
            ['slug'=>'imyidagaduro','name'=>'Imyidagaduro','icon'=>'fa-music','color'=>'#ec4899'],
            ['slug'=>'uburezi','name'=>'Uburezi','icon'=>'fa-graduation-cap','color'=>'#06b6d4'],
            ['slug'=>'amatangazo','name'=>'Amatangazo','icon'=>'fa-bullhorn','color'=>'#f97316'],
            ['slug'=>'mu-mahanga','name'=>'Mu Mahanga','icon'=>'fa-earth-africa','color'=>'#6366f1'],
            ['slug'=>'imibereho','name'=>'Imibereho','icon'=>'fa-people-group','color'=>'#14b8a6'],
            ['slug'=>'umuco-n-amateka','name'=>"Umuco n'Amateka",'icon'=>'fa-scroll','color'=>'#a855f7'],
            ['slug'=>'ubutabera','name'=>'Ubutabera','icon'=>'fa-gavel','color'=>'#64748b'],
        ];

        foreach ($categories as $i => $catData) {
            $category = Category::firstOrCreate(
                ['slug' => $catData['slug']],
                [
                    'name' => $catData['name'],
                    'icon' => $catData['icon'],
                    'color' => $catData['color'],
                    'sort_order' => $i + 1
                ]
            );

            // Create 5 articles for each category
            for ($j = 1; $j <= 5; $j++) {
                // Using placehold.co to generate an image
                // To avoid browser caching the same image, we append random text
                $randomId = rand(1000, 9999);
                $imageUrl = "https://placehold.co/800x450/{$this->randomColor()}/ffffff?text=" . urlencode($category->name . " News " . $j);

                $title = "Amakuru mashya muri {$category->name} - Icyiciro cya {$j}";
                
                Article::create([
                    'category_id' => $category->id,
                    'user_id' => $admin->id,
                    'title' => $title,
                    'slug' => Str::slug($title . '-' . $randomId),
                    'excerpt' => "Incamake y'amakuru agezweho muri {$category->name}. Ibi ni bimwe mu byaranze iki cyumweru...",
                    'content' => "<p>Iyi ni inkuru irambuye yerekana amakuru agezweho muri <strong>{$category->name}</strong>. Muri iyi nkuru turabagezaho amakuru atandukanye yaranze icyumweru.</p><p>Ubu ni uburyo bwo kugerageza urubuga, iyi nyandiko ntabwo ari inkuru y'ukuri, ni inyandiko y'icyitegererezo gusa.</p>",
                    'featured_image' => $imageUrl,
                    'status' => 'published',
                    'is_featured' => ($j === 1) ? true : false,
                    'is_breaking' => ($j === 2) ? true : false,
                    'views' => rand(100, 5000),
                    'published_at' => now()->subDays(rand(0, 30)),
                ]);
            }
        }

        // =====================================
        // Seed Advertisements
        // =====================================
        $adsData = [
            [
                'title' => 'IMANZI Labs Web Development (Top Banner)',
                'position' => 'top-banner',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/970x90/1e3a5f/ffffff?text=IMANZI+Labs+-+Web+Development+Agency',
                'link_url' => 'https://imanzilabs.com',
                'alt_text' => 'IMANZI Labs Web Development Agency',
            ],
            [
                'title' => 'Steven IMANZI - Software Developer (Sidebar Top)',
                'position' => 'sidebar-top',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/300x250/3b82f6/ffffff?text=Steven+IMANZI+-+Software+Developer',
                'link_url' => 'https://stevenimanzi.com',
                'alt_text' => 'Steven IMANZI Software Developer',
            ],
            [
                'title' => 'IMANZI Labs - Premium Web Apps (Mid Article)',
                'position' => 'mid-article',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/728x90/10b981/ffffff?text=Build+Premium+Web+Apps+with+IMANZI+Labs',
                'link_url' => 'https://imanzilabs.com',
                'alt_text' => 'Premium Web Apps',
            ],
            [
                'title' => 'Steven IMANZI Code (Footer Banner)',
                'position' => 'footer-banner',
                'ad_type' => 'code',
                'embed_code' => '<div style="background:#1e293b;color:white;padding:20px;text-align:center;border-radius:8px;"><h3>Hire Steven IMANZI</h3><p>Expert Software Developer ready for your next project!</p><a href="https://stevenimanzi.com" style="display:inline-block;margin-top:10px;background:#3b82f6;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;">Contact Now</a></div>',
                'link_url' => null,
            ],
            [
                'title' => 'IMANZI Labs Video Promo (Sidebar Bottom)',
                'position' => 'sidebar-bottom',
                'ad_type' => 'video',
                'video_path' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'link_url' => 'https://imanzilabs.com',
                'alt_text' => 'IMANZI Labs Promo',
            ],
            [
                'title' => 'Steven IMANZI GIF (Top Banner)',
                'position' => 'top-banner',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/970x90/ef4444/ffffff?text=Steven+IMANZI+-+Fullstack+Developer+(GIF+Placeholder)',
                'link_url' => 'https://stevenimanzi.com',
                'alt_text' => 'Steven IMANZI GIF',
            ],
            [
                'title' => 'IMANZI Labs SEO Services (Mid Article)',
                'position' => 'mid-article',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/728x90/f59e0b/ffffff?text=IMANZI+Labs+-+SEO+%26+Marketing',
                'link_url' => 'https://imanzilabs.com',
                'alt_text' => 'SEO Services',
            ],
            [
                'title' => 'Steven IMANZI Mentorship (Sidebar Top)',
                'position' => 'sidebar-top',
                'ad_type' => 'code',
                'embed_code' => '<a href="https://stevenimanzi.com" target="_blank" style="display:block;background:linear-gradient(135deg, #8b5cf6, #ec4899);color:white;padding:30px 20px;text-align:center;border-radius:8px;text-decoration:none;"><h3>Learn Coding</h3><p>Mentorship with Steven IMANZI</p></a>',
                'link_url' => null,
            ],
            [
                'title' => 'IMANZI Labs Video Ad (Footer Banner)',
                'position' => 'footer-banner',
                'ad_type' => 'video',
                'video_path' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'link_url' => 'https://imanzilabs.com',
                'alt_text' => 'IMANZI Labs Footer Video',
            ],
            [
                'title' => 'Steven IMANZI Mobile Dev (Sidebar Bottom)',
                'position' => 'sidebar-bottom',
                'ad_type' => 'image',
                'image_path' => 'https://placehold.co/300x250/0ea5e9/ffffff?text=Mobile+App+Development+-+Steven+IMANZI',
                'link_url' => 'https://stevenimanzi.com',
                'alt_text' => 'Mobile App Development',
            ],
        ];

        foreach ($adsData as $ad) {
            \App\Models\Advertisement::create([
                'title' => $ad['title'],
                'position' => $ad['position'],
                'ad_type' => $ad['ad_type'],
                'image_path' => $ad['image_path'] ?? null,
                'video_path' => $ad['video_path'] ?? null,
                'link_url' => $ad['link_url'],
                'embed_code' => $ad['embed_code'] ?? null,
                'alt_text' => $ad['alt_text'] ?? null,
                'is_active' => true,
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
            ]);
        }
    }

    private function randomColor()
    {
        $colors = ['1a56db', '1e3a5f', '3b82f6', '10b981', 'ef4444', 'f59e0b', '8b5cf6', 'ec4899'];
        return $colors[array_rand($colors)];
    }
}
