<?php
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Str;

$category = Category::where('name', 'like', '%Umutekano%')->first() 
    ?? Category::where('name', 'like', '%Imibereho%')->first() 
    ?? Category::first();

$user = User::where('role', 'admin')->first() ?? User::first();

$title = "Gatsibo: Umwana w’imyaka 13 yagwiriwe n’ikirombe ahaburira ubuzima";
$slug = Str::slug($title) . '-' . time();

$content = "<p>Mu murenge wa Kageyo w’akarere ka Gatsibo haravugwa urupfu rw’Umwana w’imyaka 13 y’Amavuko, wagwiriwe n’ikirombe yagiyemo gucukura amabuye y’agaciro mu buryo butemewe n'Amategeko, kuko Company yahakoreraga yari yarahafunze ariko abantu bagakomeza kujyamo rwihishwa.</p>"
    . "<p>Ibi byabaye mu gitondo cya tariki 4 ukwakira, ni bwo NSABIMANA Didier w’imyaka 13 y'Amavuko wigaga mu mwaka wa 5 w’amashuri abanza wo mu Kagari ka Nyagisozi mu murenge wa Kageyo, yibese ababyeyi ajya mu kirombe abitwa imparata bacukuramo Amabuye ya gasegereti rwihishwa, akigeramo ikirombe kiramugwira ahita ahasiga ubuzima nk’uko bamwe mu bari kuri iki kirombe babigarukaho.</p>"
    . "<p>Aya makuru kandi yemwejwe n’umuyobozi w’umudugudu wa Rukira BIZIMANA Thiciane asobanura uburyo bamenyemo amakuru.</p>"
    . "<p>Ibi kandi bishimangirwa n’Umuvugizi wa Polisi y’u Rwanda mu Ntara y’Iburasirazuba, SSP Hamdun Twizeyimana, aho yahamirije Radio Ishingiro amakuru y’urupfu rw’uyu mwana.<br>Cyakora aboneraho gusaba Ababyeyi kwita ku bana ariko kandi no gutangira Amakuru ku gihe.</p>"
    . "<p>Iki kirombe uyu mwana yaguyemo ntikemewe, kuko abahakoreraga byemewe n’Amategeko bavuze ko gasegereti zashizemo baragifunga ariko abitwa imparata baca ruhinga bakajyamo rwihishwa ugize ngo arakomye bakamuzibisha iterabwoba n’ibikangisho.</p>";

$article = Article::create([
    'title' => $title,
    'slug' => $slug,
    'content' => $content,
    'category_id' => $category ? $category->id : 1,
    'user_id' => $user ? $user->id : 1,
    'featured_image' => 'articles/gatsibo_ikirombe.jpeg',
    'status' => 'published',
    'is_featured' => 1,
    'is_breaking' => 1,
    'published_at' => now(),
    'seo_keywords' => 'Gatsibo, ikirombe, Kageyo, Nyagisozi, Polisi yu Rwanda, amakuru, amabuye yagaciro, umutekano'
]);

echo "ARTICLE_CREATED_ID:" . $article->id . "\n";
