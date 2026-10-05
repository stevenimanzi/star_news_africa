<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TrendingNewsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@starnews.africa')->first();
        if (!$admin) {
            $admin = User::firstOrCreate(
                ['email' => 'admin@starnews.africa'],
                [
                    'name' => 'Star News Editor',
                    'password' => bcrypt('password'),
                    'role' => 'admin',
                ]
            );
        }

        $newsData = [
            'Imikino' => [
                'image' => 'banners/imikino_banner_1789334674076.jpg',
                'articles' => [
                    ['title' => 'Rayon Sports yatsinze APR FC mu mukino wa shampiyona (Trending)', 'is_breaking' => true],
                    ['title' => 'Amavubi yiteguye neza umukino wo gushaka itike y\'igikombe cya Afurika', 'is_breaking' => false],
                    ['title' => 'Tour du Rwanda 2026: Abasiganwa bageze i Musanze mu byishimo byinshi', 'is_breaking' => false],
                    ['title' => 'BK Arena igiye kwakira imikino ya BAL (Basketball Africa League) ikomeye', 'is_breaking' => true],
                ]
            ],
            'Ubuzima' => [
                'image' => 'banners/ubuzima_banner_1789334684381.jpg',
                'articles' => [
                    ['title' => 'Minisante yatangije ubukangurambaga bushya bwo kurwanya Malariya', 'is_breaking' => true],
                    ['title' => 'Ibitaro bya CHUK byungutse imashini nshya zipima indwara zikomeye', 'is_breaking' => false],
                    ['title' => 'RBC irashishikariza abaturage gukomeza kwipimisha indwara zitandura', 'is_breaking' => false],
                    ['title' => 'Ikigo cy\'Igihugu cy\'Ubuzima (RBC) cyatangaje ko indwara y\'ibihaha igenda igabanuka', 'is_breaking' => true],
                ]
            ],
            'Ubukungu' => [
                'image' => 'banners/ubukungu_banner_1789334695076.jpg',
                'articles' => [
                    ['title' => 'Ikigega cy\'Imari (IMF) cyatangaje ko ubukungu bw\'u Rwanda buzakomeza kuzamuka', 'is_breaking' => true],
                    ['title' => 'Banki Nkuru y\'u Rwanda (BNR) yatangaje ingamba nshya zo kugenzura ifaranga', 'is_breaking' => false],
                    ['title' => 'Kigali Innovation City: Abashoramari bakomeje kwiyongera mu ikoranabuhanga', 'is_breaking' => false],
                    ['title' => 'Inama y\'Ubukungu ku rwego rw\'Afurika irimo kubera i Kigali muri KCC', 'is_breaking' => true],
                ]
            ],
            'Umutekano' => [
                'image' => 'banners/umutekano_banner_1789334751127.jpg',
                'articles' => [
                    ['title' => 'Polisi y\'u Rwanda yongeye gukangurira abashoferi kwirinda impanuka (Gerayo Amahoro)', 'is_breaking' => true],
                    ['title' => 'Ubufatanye bw\'inzego z\'umutekano n\'abaturage mu kubungabunga amahoro', 'is_breaking' => false],
                    ['title' => 'Abapolisi bashya basoje amahugurwa mu ishuri rya Gishari', 'is_breaking' => false],
                    ['title' => 'Ingabo z\'u Rwanda (RDF) zikomeje ibikorwa byo kubungabunga amahoro', 'is_breaking' => true],
                ]
            ],
            'Ikoranabuhanga' => [
                'image' => 'banners/ikoranabuhanga_banner_1789334766118.jpg',
                'articles' => [
                    ['title' => 'Irembo ryavuguruye imbuga zaryo kugira ngo serivisi zihute kurushaho', 'is_breaking' => true],
                    ['title' => 'U Rwanda rwihaye intego nshya mu gukwirakwiza internet ya 5G mu gihugu hose', 'is_breaking' => false],
                    ['title' => 'Abanyeshuri bo muri Kaminuza y\'u Rwanda bakoze porogaramu ihuza abahinzi n\'amasoko', 'is_breaking' => false],
                    ['title' => 'Inama Nyafurika y\'Ikoranabuhanga izabera i Kigali mu kwezi gutaha', 'is_breaking' => true],
                ]
            ],
            'Politiki' => [
                'image' => 'banners/politiki_banner_1789334780620.jpg',
                'articles' => [
                    ['title' => 'Inteko Ishinga Amategeko yatoye itegeko rishya rigenga amatora', 'is_breaking' => true],
                    ['title' => 'Perezida wa Repubulika yakiriye abayobozi batandukanye mu rwego rwa dipolomasi', 'is_breaking' => false],
                    ['title' => 'Inama y\'Abaminisitiri yemeje imishinga y\'amategeko igamije iterambere', 'is_breaking' => false],
                    ['title' => 'Umwiherero w\'Abayobozi Bakuru b\'Igihugu watangiye i Gabiro', 'is_breaking' => true],
                ]
            ],
            'Imyidagaduro' => [
                'image' => 'banners/ubuhanzi_banner_1789335529066.jpg',
                'articles' => [
                    ['title' => 'Igitaramo gikomeye cya Kigali Fiesta kizitabirwa n\'abahanzi bakomeye (Trending)', 'is_breaking' => true],
                    ['title' => 'Umuhanzi Bruce Melodie yasohoye indirimbo nshya yakunzwe na benshi', 'is_breaking' => false],
                    ['title' => 'Iserukiramuco rya sinema rya Mashariki ryatangiye i Kigali', 'is_breaking' => false],
                    ['title' => 'Abaririmbyi b\'indirimbo zihimbaza Imana bateguye igitaramo gikomeye muri BK Arena', 'is_breaking' => true],
                ]
            ],
        ];

        foreach ($newsData as $catName => $data) {
            $category = Category::where('name', $catName)->first();
            
            if ($category) {
                foreach ($data['articles'] as $index => $articleData) {
                    $randomId = rand(1000, 9999);
                    $title = $articleData['title'];
                    
                    Article::create([
                        'category_id' => $category->id,
                        'user_id' => $admin->id,
                        'title' => $title,
                        'slug' => Str::slug($title . '-' . $randomId),
                        'excerpt' => "Incamake y'iyi nkuru itangaje: " . $title . " - Wakomeza gusoma iyi nkuru kugira ngo umenye byinshi.",
                        'content' => "<p>Iyi ni inkuru irambuye yerekana amakuru agezweho mu Rwanda cyane cyane muri <strong>{$category->name}</strong>. Abantu benshi ku mbuga nkoranyambaga barimo kuganira kuri iyi ngingo kuko iri muzigezweho (Trending).</p><p>Komeza gukurikira <strong>Star News Africa</strong> kugira ngo ukomeze kumenya amakuru agezweho mu Rwanda no mu mahanga.</p>",
                        'featured_image' => $data['image'],
                        'status' => 'published',
                        'is_featured' => ($index === 0) ? true : false,
                        'is_breaking' => $articleData['is_breaking'],
                        'views' => rand(500, 15000), // higher views since trending
                        'published_at' => now()->subHours(rand(1, 48)),
                    ]);
                }
            }
        }
    }
}
