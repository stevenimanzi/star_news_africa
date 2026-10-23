<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Primary XML Sitemap for all canonical URLs and Google/Bing Images
     */
    public function sitemap(): Response
    {
        $xml = Cache::remember('sitemap_xml_v3', 1800, function () {
            $articles = Article::with(['images', 'category'])
                ->where('status', 'published')
                ->latest('published_at')
                ->take(2000)
                ->get();

            $categories = Category::all();
            $authorIds = Article::where('status', 'published')
                ->whereNotNull('user_id')
                ->distinct()
                ->pluck('user_id');
            $authors = User::whereIn('id', $authorIds)->get();

            $latestArticle = $articles->first();
            $homeLastMod = $latestArticle && $latestArticle->updated_at
                ? $latestArticle->updated_at->tz('UTC')->toAtomString()
                : now()->tz('UTC')->toAtomString();

            $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

            // 1. Homepage
            $output .= '  <url>' . "\n";
            $output .= '    <loc>https://starnewsafrica.com/</loc>' . "\n";
            $output .= '    <lastmod>' . $homeLastMod . '</lastmod>' . "\n";
            $output .= '    <changefreq>always</changefreq>' . "\n";
            $output .= '    <priority>1.0</priority>' . "\n";
            $output .= '  </url>' . "\n";

            // 2. Static Editorial Pages
            $staticPages = [
                ['url' => 'https://starnewsafrica.com/about', 'priority' => '0.8', 'freq' => 'monthly'],
                ['url' => 'https://starnewsafrica.com/contact', 'priority' => '0.7', 'freq' => 'monthly'],
                ['url' => 'https://starnewsafrica.com/advertise', 'priority' => '0.7', 'freq' => 'monthly'],
                ['url' => 'https://starnewsafrica.com/privacy', 'priority' => '0.5', 'freq' => 'yearly'],
                ['url' => 'https://starnewsafrica.com/terms', 'priority' => '0.5', 'freq' => 'yearly'],
            ];

            foreach ($staticPages as $page) {
                $output .= '  <url>' . "\n";
                $output .= '    <loc>' . $page['url'] . '</loc>' . "\n";
                $output .= '    <changefreq>' . $page['freq'] . '</changefreq>' . "\n";
                $output .= '    <priority>' . $page['priority'] . '</priority>' . "\n";
                $output .= '  </url>' . "\n";
            }

            // 3. Category Archive Hubs
            foreach ($categories as $cat) {
                $catLatest = $articles->firstWhere('category_id', $cat->id);
                $catLastMod = $catLatest && $catLatest->updated_at
                    ? $catLatest->updated_at->tz('UTC')->toAtomString()
                    : ($cat->updated_at ? $cat->updated_at->tz('UTC')->toAtomString() : $homeLastMod);

                $output .= '  <url>' . "\n";
                $output .= '    <loc>https://starnewsafrica.com/category/' . e($cat->slug) . '</loc>' . "\n";
                $output .= '    <lastmod>' . $catLastMod . '</lastmod>' . "\n";
                $output .= '    <changefreq>daily</changefreq>' . "\n";
                $output .= '    <priority>0.8</priority>' . "\n";
                $output .= '  </url>' . "\n";
            }

            // 4. Author Profiles
            foreach ($authors as $author) {
                $authLatest = $articles->firstWhere('user_id', $author->id);
                $authLastMod = $authLatest && $authLatest->updated_at
                    ? $authLatest->updated_at->tz('UTC')->toAtomString()
                    : $homeLastMod;

                $output .= '  <url>' . "\n";
                $output .= '    <loc>https://starnewsafrica.com/author/' . $author->id . '</loc>' . "\n";
                $output .= '    <lastmod>' . $authLastMod . '</lastmod>' . "\n";
                $output .= '    <changefreq>weekly</changefreq>' . "\n";
                $output .= '    <priority>0.6</priority>' . "\n";
                $output .= '  </url>' . "\n";
            }

            // 5. Published News Articles with Google Images
            foreach ($articles as $article) {
                $lastMod = ($article->updated_at ?? $article->published_at ?? $article->created_at)->tz('UTC')->toAtomString();
                $output .= '  <url>' . "\n";
                $output .= '    <loc>https://starnewsafrica.com/article/' . e($article->slug) . '</loc>' . "\n";
                $output .= '    <lastmod>' . $lastMod . '</lastmod>' . "\n";
                $output .= '    <changefreq>weekly</changefreq>' . "\n";
                $output .= '    <priority>0.9</priority>' . "\n";

                // Primary Featured Image
                if ($article->featured_image) {
                    $imgUrl = str_starts_with($article->featured_image, 'http')
                        ? $article->featured_image
                        : 'https://starnewsafrica.com/storage/' . ltrim($article->featured_image, '/');
                    $output .= '    <image:image>' . "\n";
                    $output .= '      <image:loc>' . htmlspecialchars($imgUrl, ENT_XML1, 'UTF-8') . '</image:loc>' . "\n";
                    $output .= '      <image:title>' . htmlspecialchars($article->title, ENT_XML1, 'UTF-8') . '</image:title>' . "\n";
                    $output .= '    </image:image>' . "\n";
                }

                // Additional Gallery Images (up to 4)
                if ($article->relationLoaded('images') && $article->images->isNotEmpty()) {
                    foreach ($article->images->take(4) as $galleryImg) {
                        if ($galleryImg->image_path) {
                            $gUrl = str_starts_with($galleryImg->image_path, 'http')
                                ? $galleryImg->image_path
                                : 'https://starnewsafrica.com/storage/' . ltrim($galleryImg->image_path, '/');
                            $output .= '    <image:image>' . "\n";
                            $output .= '      <image:loc>' . htmlspecialchars($gUrl, ENT_XML1, 'UTF-8') . '</image:loc>' . "\n";
                            $output .= '      <image:title>' . htmlspecialchars($galleryImg->caption ?? $article->title, ENT_XML1, 'UTF-8') . '</image:title>' . "\n";
                            $output .= '    </image:image>' . "\n";
                        }
                    }
                }

                $output .= '  </url>' . "\n";
            }

            $output .= '</urlset>';
            return $output;
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * Dedicated Google News XML Sitemap (Articles published in the last 48 hours)
     * Follows official Google News sitemap specifications
     */
    public function newsSitemap(): Response
    {
        $xml = Cache::remember('news_sitemap_xml_v3', 900, function () {
            // Google News guidelines: only articles published in the last 48 hours (or fallback to latest 30)
            $since = now()->subHours(48);
            $articles = Article::where('status', 'published')
                ->where('published_at', '>=', $since)
                ->latest('published_at')
                ->get();

            // If few articles in last 48 hours, include the 30 most recent published articles so Google News always has fresh content
            if ($articles->count() < 10) {
                $articles = Article::where('status', 'published')
                    ->latest('published_at')
                    ->take(30)
                    ->get();
            }

            $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $output .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

            foreach ($articles as $article) {
                $pubDate = ($article->published_at ?? $article->created_at)->tz('UTC')->toAtomString();
                $output .= '  <url>' . "\n";
                $output .= '    <loc>https://starnewsafrica.com/article/' . e($article->slug) . '</loc>' . "\n";
                $output .= '    <news:news>' . "\n";
                $output .= '      <news:publication>' . "\n";
                $output .= '        <news:name>Star News Africa</news:name>' . "\n";
                $output .= '        <news:language>rw</news:language>' . "\n";
                $output .= '      </news:publication>' . "\n";
                $output .= '      <news:publication_date>' . $pubDate . '</news:publication_date>' . "\n";
                $output .= '      <news:title>' . htmlspecialchars($article->title, ENT_XML1, 'UTF-8') . '</news:title>' . "\n";
                $output .= '    </news:news>' . "\n";

                if ($article->featured_image) {
                    $imgUrl = str_starts_with($article->featured_image, 'http')
                        ? $article->featured_image
                        : 'https://starnewsafrica.com/storage/' . ltrim($article->featured_image, '/');
                    $output .= '    <image:image>' . "\n";
                    $output .= '      <image:loc>' . htmlspecialchars($imgUrl, ENT_XML1, 'UTF-8') . '</image:loc>' . "\n";
                    $output .= '      <image:title>' . htmlspecialchars($article->title, ENT_XML1, 'UTF-8') . '</image:title>' . "\n";
                    $output .= '    </image:image>' . "\n";
                }

                $output .= '  </url>' . "\n";
            }

            $output .= '</urlset>';
            return $output;
        });

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * Sitemap Index linking all sub-sitemaps
     */
    public function sitemapIndex(): Response
    {
        $latestArticle = Article::where('status', 'published')->latest('updated_at')->first();
        $now = $latestArticle && $latestArticle->updated_at
            ? $latestArticle->updated_at->tz('UTC')->toAtomString()
            : now()->tz('UTC')->toAtomString();

        $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $output .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $output .= '  <sitemap>' . "\n";
        $output .= '    <loc>https://starnewsafrica.com/sitemap.xml</loc>' . "\n";
        $output .= '    <lastmod>' . $now . '</lastmod>' . "\n";
        $output .= '  </sitemap>' . "\n";
        $output .= '  <sitemap>' . "\n";
        $output .= '    <loc>https://starnewsafrica.com/news-sitemap.xml</loc>' . "\n";
        $output .= '    <lastmod>' . $now . '</lastmod>' . "\n";
        $output .= '  </sitemap>' . "\n";
        $output .= '</sitemapindex>';

        return response($output, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
