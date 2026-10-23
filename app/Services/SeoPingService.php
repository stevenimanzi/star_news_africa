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
            'https://starnewsafrica.com/sitemap.xml',
        ]));

        self::dispatchIndexNow($urlList);
        self::dispatchGooglePing();
    }

    /**
     * Dispatch IndexNow ping to api.indexnow.org and bing.com
     */
    public static function dispatchIndexNow(array $urlList): bool
    {
        if (empty($urlList)) {
            return false;
        }

        $payload = [
            'host' => 'starnewsafrica.com',
            'key' => self::INDEXNOW_KEY,
            'keyLocation' => 'https://starnewsafrica.com/' . self::INDEXNOW_KEY . '.txt',
            'urlList' => array_values(array_unique($urlList)),
        ];

        $success = false;

        // Primary: api.indexnow.org (shares with Bing, Yandex, Seznam, Naver)
        try {
            $resp = Http::timeout(4)->post('https://api.indexnow.org/indexnow', $payload);
            if ($resp->successful() || $resp->status() === 200 || $resp->status() === 202) {
                $success = true;
            }
        } catch (\Throwable $e) {
            Log::warning('IndexNow (api.indexnow.org) ping error: ' . $e->getMessage());
        }

        // Secondary direct fallback: bing.com
        try {
            $resp = Http::timeout(4)->post('https://www.bing.com/indexnow', $payload);
            if ($resp->successful() || $resp->status() === 200 || $resp->status() === 202) {
                $success = true;
            }
        } catch (\Throwable $e) {
            Log::warning('IndexNow (bing.com) ping error: ' . $e->getMessage());
        }

        return $success;
    }

    /**
     * Ping Google Sitemap discovery endpoints
     */
    public static function dispatchGooglePing(): void
    {
        try {
            Http::timeout(3)->get('https://www.google.com/ping', [
                'sitemap' => 'https://starnewsafrica.com/news-sitemap.xml',
            ]);
        } catch (\Throwable $e) {}

        try {
            Http::timeout(3)->get('https://www.google.com/ping', [
                'sitemap' => 'https://starnewsafrica.com/sitemap.xml',
            ]);
        } catch (\Throwable $e) {}
    }

    /**
     * Bulk ping for all or latest published articles
     */
    public static function pingAllPublished(int $limit = 100): int
    {
        self::clearSeoCaches();

        $articles = Article::where('status', 'published')
            ->latest('published_at')
            ->take($limit)
            ->get();

        $urlList = [
            'https://starnewsafrica.com/',
            'https://starnewsafrica.com/feed',
            'https://starnewsafrica.com/sitemap.xml',
            'https://starnewsafrica.com/news-sitemap.xml',
            'https://starnewsafrica.com/about',
            'https://starnewsafrica.com/contact',
            'https://starnewsafrica.com/advertise',
        ];

        foreach ($articles as $article) {
            $urlList[] = 'https://starnewsafrica.com/article/' . $article->slug;
            if ($article->category) {
                $urlList[] = 'https://starnewsafrica.com/category/' . $article->category->slug;
            }
        }

        $urlList = array_values(array_unique($urlList));

        self::dispatchIndexNow($urlList);
        self::dispatchGooglePing();

        return count($urlList);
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
