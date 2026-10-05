<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\VisitorLog;
use App\Models\Article;
use App\Services\GeoLocationService;
use Illuminate\Support\Facades\Cache;

class TrackVisitor
{
    /**
     * Handle an incoming request and track real visitor analytics.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track only successful GET requests to user-facing pages
        if ($request->isMethod('GET') && $response->getStatusCode() < 400) {
            $this->track($request);
        }

        return $response;
    }

    protected function track(Request $request): void
    {
        $path = $request->path();

        // Skip admin, api, health check, livewire, or asset requests
        if ($request->ajax()
            || $request->is('admin*')
            || $request->is('api*')
            || $request->is('up')
            || $request->is('search/ajax*')
            || $request->is('dashboard/realtime*')
            || preg_match('/\.(ico|png|jpg|jpeg|svg|css|js|map|woff|woff2|ttf)$/i', $path)
        ) {
            return;
        }

        $ip = $request->ip();
        $url = $request->fullUrl();

        // Throttle rapid reloads (within 30 seconds for identical IP and URL)
        $throttleKey = 'visitor_hit_' . md5($ip . '_' . $url);
        if (Cache::has($throttleKey)) {
            return;
        }
        Cache::put($throttleKey, true, now()->addSeconds(30));

        try {
            $geo = GeoLocationService::resolve($request);

            // Detect device type
            $userAgent = $request->userAgent() ?? '';
            $device = 'Desktop';
            if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobi))/i', $userAgent)) {
                $device = 'Tablet';
            } elseif (preg_match('/(mobi|ipod|phone|blackberry|opera mini|iemobile)/i', $userAgent)) {
                $device = 'Mobile';
            }

            // Check if this is an article page
            $articleId = null;
            if ($request->routeIs('frontend.article') || str_starts_with($path, 'article/')) {
                $slug = $request->route('slug') ?? basename($path);
                $article = Article::where('slug', $slug)->first();
                if ($article) {
                    $articleId = $article->id;
                    // Increment real view on the article
                    $article->increment('views');
                }
            }

            VisitorLog::create([
                'ip_address' => $ip,
                'session_id' => $request->session()->getId() ?? null,
                'country' => $geo['country'] ?? 'Rwanda',
                'country_code' => $geo['country_code'] ?? 'RW',
                'city' => $geo['city'] ?? 'Kigali',
                'region' => $geo['region'] ?? '',
                'url' => substr($url, 0, 500),
                'route_name' => $request->route()?->getName(),
                'article_id' => $articleId,
                'user_id' => auth()->id() ?? null,
                'device' => $device,
                'user_agent' => substr($userAgent, 0, 1000),
                'referer' => substr($request->headers->get('referer', ''), 0, 500) ?: null,
            ]);
        } catch (\Throwable $e) {
            // Never break user browsing if tracking throws an error
        }
    }
}
