<?php
$path = "routes/web.php";
$content = file_get_contents($path);

$sitemap_route = "
Route::get('/sitemap.xml', function () {
    \$articles = \App\Models\Article::where('status', 'published')->latest()->take(500)->get();
    \$categories = \App\Models\Category::all();
    
    \$xml = '<?xml version=\"1.0\" encoding=\"UTF-8\"?>';
    \$xml .= '<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">';
    
    \$xml .= '<url><loc>https://starnewsafrica.com</loc><changefreq>always</changefreq><priority>1.0</priority></url>';
    \$xml .= '<url><loc>https://starnewsafrica.com/advertise</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
    \$xml .= '<url><loc>https://starnewsafrica.com/contact</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
    
    foreach (\$categories as \$cat) {
        \$xml .= '<url><loc>https://starnewsafrica.com/category/' . \$cat->slug . '</loc><changefreq>daily</changefreq><priority>0.8</priority></url>';
    }
    
    foreach (\$articles as \$article) {
        \$xml .= '<url><loc>https://starnewsafrica.com/article/' . \$article->slug . '</loc><lastmod>' . \$article->updated_at->tz('UTC')->toAtomString() . '</lastmod><changefreq>weekly</changefreq><priority>0.9</priority></url>';
    }
    
    \$xml .= '</urlset>';
    
    return response(\$xml, 200)->header('Content-Type', 'text/xml');
});
";

$content = str_replace('Route::get(\'/\', [FrontendController::class, \'index\'])->name(\'frontend.index\');', $sitemap_route . "\nRoute::get('/', [FrontendController::class, 'index'])->name('frontend.index');", $content);

file_put_contents($path, $content);
echo "Added sitemap route";
