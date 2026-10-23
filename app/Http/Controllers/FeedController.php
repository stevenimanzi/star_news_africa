<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class FeedController extends Controller
{
    /**
     * Primary RSS 2.0 / WebSub Feed for Google News, Bing News, Feed Readers, and Aggregators.
     */
    public function feed(?string $categorySlug = null): Response
    {
        $cacheKey = 'rss_feed_' . ($categorySlug ?? 'all');

        $xml = Cache::remember($cacheKey, 900, function () use ($categorySlug) {
            $query = Article::with(['category', 'author'])->where('status', 'published')->latest('published_at');

            $channelTitle = 'Star News Africa';
            $channelDesc = 'Isoko y\'amakuru yizewe, yihuse kandi asesenguye mu Rwanda, muri Afurika no ku Isi.';
            $channelLink = 'https://starnewsafrica.com';
            $selfLink = 'https://starnewsafrica.com/feed';

            if ($categorySlug) {
                $category = Category::where('slug', $categorySlug)->first();
                if ($category) {
                    $query->where('category_id', $category->id);
                    $channelTitle = 'Star News Africa - ' . $category->name;
                    $channelDesc = 'Amakuru agezweho mu cyiciro cya ' . $category->name . ' kuri Star News Africa.';
                    $channelLink = 'https://starnewsafrica.com/category/' . $category->slug;
                    $selfLink = 'https://starnewsafrica.com/category/' . $category->slug . '/feed';
                }
            }

            $articles = $query->take(50)->get();

            $latestArticle = $articles->first();
            $lastBuildDate = $latestArticle && $latestArticle->published_at
                ? $latestArticle->published_at->tz('UTC')->format('D, d M Y H:i:s \G\M\T')
                : now()->tz('UTC')->format('D, d M Y H:i:s \G\M\T');

            $output = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $output .= '<rss version="2.0"' . "\n";
            $output .= '  xmlns:content="http://purl.org/rss/1.0/modules/content/"' . "\n";
            $output .= '  xmlns:wfw="http://wellformedweb.org/CommentAPI/"' . "\n";
            $output .= '  xmlns:dc="http://purl.org/dc/elements/1.1/"' . "\n";
            $output .= '  xmlns:atom="http://www.w3.org/2005/Atom"' . "\n";
            $output .= '  xmlns:sy="http://purl.org/rss/1.0/modules/syndication/"' . "\n";
            $output .= '  xmlns:slash="http://purl.org/rss/1.0/modules/slash/"' . "\n";
            $output .= '  xmlns:media="http://search.yahoo.com/mrss/">' . "\n";
            $output .= '<channel>' . "\n";
            $output .= '  <title>' . htmlspecialchars($channelTitle, ENT_XML1, 'UTF-8') . '</title>' . "\n";
            $output .= '  <atom:link href="' . $selfLink . '" rel="self" type="application/rss+xml" />' . "\n";
            $output .= '  <atom:link href="https://pubsubhubbub.appspot.com/" rel="hub" />' . "\n";
            $output .= '  <link>' . $channelLink . '</link>' . "\n";
            $output .= '  <description>' . htmlspecialchars($channelDesc, ENT_XML1, 'UTF-8') . '</description>' . "\n";
            $output .= '  <lastBuildDate>' . $lastBuildDate . '</lastBuildDate>' . "\n";
            $output .= '  <language>rw</language>' . "\n";
            $output .= '  <sy:updatePeriod>hourly</sy:updatePeriod>' . "\n";
            $output .= '  <sy:updateFrequency>1</sy:updateFrequency>' . "\n";
            $output .= '  <image>' . "\n";
            $output .= '    <url>https://starnewsafrica.com/images/logo.png</url>' . "\n";
            $output .= '    <title>' . htmlspecialchars($channelTitle, ENT_XML1, 'UTF-8') . '</title>' . "\n";
            $output .= '    <link>' . $channelLink . '</link>' . "\n";
            $output .= '    <width>144</width>' . "\n";
            $output .= '    <height>144</height>' . "\n";
            $output .= '  </image>' . "\n";

            foreach ($articles as $article) {
                $pubDate = ($article->published_at ?? $article->created_at)->tz('UTC')->format('D, d M Y H:i:s \G\M\T');
                $link = 'https://starnewsafrica.com/article/' . e($article->slug);
                $authorName = $article->author->name ?? 'Star News Africa';
                $categoryName = $article->category->name ?? 'Amakuru';
                $rawContent = $article->excerpt ?? strip_tags($article->content);
                $cleanExcerpt = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', trim($rawContent)), 300);

                $imgUrl = null;
                if ($article->featured_image) {
                    $imgUrl = str_starts_with($article->featured_image, 'http')
                        ? $article->featured_image
                        : 'https://starnewsafrica.com/storage/' . ltrim($article->featured_image, '/');
                }

                $output .= '  <item>' . "\n";
                $output .= '    <title>' . htmlspecialchars($article->title, ENT_XML1, 'UTF-8') . '</title>' . "\n";
                $output .= '    <link>' . $link . '</link>' . "\n";
                $output .= '    <guid isPermaLink="true">' . $link . '</guid>' . "\n";
                $output .= '    <dc:creator><![CDATA[' . $authorName . ']]></dc:creator>' . "\n";
                $output .= '    <pubDate>' . $pubDate . '</pubDate>' . "\n";
                $output .= '    <category><![CDATA[' . $categoryName . ']]></category>' . "\n";
                $output .= '    <description><![CDATA[' . $cleanExcerpt . ']]></description>' . "\n";

                if ($imgUrl) {
                    $output .= '    <content:encoded><![CDATA[<p><img src="' . htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') . '" alt="' . htmlspecialchars($article->title, ENT_QUOTES, 'UTF-8') . '" /></p><p>' . $cleanExcerpt . '</p>]]></content:encoded>' . "\n";
                    $output .= '    <media:content url="' . htmlspecialchars($imgUrl, ENT_XML1, 'UTF-8') . '" medium="image" type="image/jpeg">' . "\n";
                    $output .= '      <media:title><![CDATA[' . $article->title . ']]></media:title>' . "\n";
                    $output .= '    </media:content>' . "\n";
                    $output .= '    <media:thumbnail url="' . htmlspecialchars($imgUrl, ENT_XML1, 'UTF-8') . '" />' . "\n";
                    $output .= '    <enclosure url="' . htmlspecialchars($imgUrl, ENT_XML1, 'UTF-8') . '" length="102400" type="image/jpeg" />' . "\n";
                } else {
                    $output .= '    <content:encoded><![CDATA[<p>' . $cleanExcerpt . '</p>]]></content:encoded>' . "\n";
                }

                $output .= '  </item>' . "\n";
            }

            $output .= '</channel>' . "\n";
            $output .= '</rss>';

            return $output;
        });

        return response($xml, 200)->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }
}
