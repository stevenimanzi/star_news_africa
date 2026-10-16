<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SeoPingService
{
    public const INDEXNOW_KEY = 'star982c7a14e9f34086b24df18b95ce';

    /**
     * Flush caches and ping search engines whenever an article is published or modified.
     */
    public static function pingArticle(Article $article): void
    {
        // 1. Immediately invalidate all cached sitemaps & RSS feeds
        self::clearSeoCaches($article);

        // Only ping search engines if article is actually published
        if ($article->status !== 'published') {
            return;
        }

        $articleUrl = 'https://starnewsafrica.com/article/' . $article->slug;
        $categoryUrl = $article->category ? 'https://starnewsafrica.com/category/' . $article->category->slug : null;

        $urlList = array_values(array_filter([
            $articleUrl,
            'https://starnewsafrica.com/',
            $categoryUrl,
            'https://starnewsafrica.com/feed',
            'https://starnewsafrica.com/news-sitemap.xml',
        ]));

        // 2. Dispatch IndexNow ping (Bing, Yandex, Seznam, Naver)
        try {
            Http::timeout(5)->post('https://api.indexnow.org/indexnow', [
                'host' => 'starnewsafrica.com',
                'key' => self::INDEXNOW_KEY,
                'keyLocation' => 'https://starnewsafrica.com/' . self::INDEXNOW_KEY . '.txt',
                'urlList' => $urlList,
            ]);
        } catch (\Throwable $e) {
            Log::warning('IndexNow ping error: ' . $e->getMessage());
        }

        // 3. Ping Google News Sitemap and Standard Sitemap
        try {
            Http::timeout(4)->get('https://www.google.com/ping', [
                'sitemap' => 'https://starnewsafrica.com/news-sitemap.xml',
            ]);
        } catch (\Throwable $e) {}

        try {
            Http::timeout(4)->get('https://www.google.com/ping', [
                'sitemap' => 'https://starnewsafrica.com/sitemap.xml',
            ]);
        } catch (\Throwable $e) {}
    }

    /**
     * Invalidate all sitemap and feed caches
     */
    public static function clearSeoCaches(?Article $article = null): void
    {
        Cache::forget('sitemap_xml_v3');
        Cache::forget('news_sitemap_xml_v3');
        Cache::forget('rss_feed_all');

        if ($article && $article->category) {
            Cache::forget('rss_feed_' . $article->category->slug);
        }
    }
}
