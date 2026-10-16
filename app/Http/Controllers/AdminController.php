<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use App\Models\AdRequest;
use App\Models\Category;
use App\Models\Subscriber;
use App\Models\VisitorLog;
use App\Services\GeoLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if ($isAdmin) {
            $totalArticles = Article::count();
            $pendingArticles = Article::where('status', 'pending')->count();
            $pendingComments = Comment::where('is_approved', 0)->count();
            $totalUsers = User::count();
            $activeAdRequests = AdRequest::where('status', 'pending')->count();

            // Real Visitor Data
            $totalPageViews = VisitorLog::count();
            $uniqueVisitors = VisitorLog::distinct('ip_address')->count('ip_address');
            $totalViews = $totalPageViews > 0 ? $totalPageViews : (int) Article::sum('views');

            $recentArticles = Article::with(['category', 'author'])->latest()->take(6)->get();

            // Visitor Geography / Location Breakdown
            $topCountries = VisitorLog::select('country', 'country_code', DB::raw('COUNT(*) as visit_count'))
                ->whereNotNull('country')
                ->where('country', '!=', 'Unknown')
                ->groupBy('country', 'country_code')
                ->orderByDesc('visit_count')
                ->take(6)
                ->get()
                ->map(function ($item) use ($totalPageViews) {
                    $item->flag = GeoLocationService::countryFlag($item->country_code);
                    $item->flag_url = GeoLocationService::countryFlagUrl($item->country_code);
                    $item->percentage = $totalPageViews > 0 ? round(($item->visit_count / $totalPageViews) * 100, 1) : 0;
                    return $item;
                });

            $topCities = VisitorLog::select('city', 'country', 'country_code', DB::raw('COUNT(*) as visit_count'))
                ->whereNotNull('city')
                ->where('city', '!=', 'Unknown')
                ->groupBy('city', 'country', 'country_code')
                ->orderByDesc('visit_count')
                ->take(5)
                ->get();

            $recentVisitors = VisitorLog::with('article:id,title,slug')
                ->latest()
                ->take(8)
                ->get()
                ->map(function ($visitor) {
                    $visitor->flag = GeoLocationService::countryFlag($visitor->country_code);
                    $visitor->flag_url = GeoLocationService::countryFlagUrl($visitor->country_code);
                    return $visitor;
                });
        } else {
            // Journalist Desk
            $totalArticles = Article::where('user_id', $user->id)->count();
            $pendingArticles = Article::where('user_id', $user->id)->where('status', 'pending')->count();
            $pendingComments = Comment::where('is_approved', 0)
                ->whereHas('article', fn($q) => $q->where('user_id', $user->id))
                ->count();
            $totalUsers = 1;
            $activeAdRequests = 0;

            $myArticleIds = Article::where('user_id', $user->id)->pluck('id');
            $totalPageViews = VisitorLog::whereIn('article_id', $myArticleIds)->count();
            $uniqueVisitors = VisitorLog::whereIn('article_id', $myArticleIds)->distinct('ip_address')->count('ip_address');
            $totalViews = (int) Article::where('user_id', $user->id)->sum('views');

            $recentArticles = Article::with(['category', 'author'])
                ->where('user_id', $user->id)
                ->latest()
                ->take(6)
                ->get();

            $topCountries = VisitorLog::select('country', 'country_code', DB::raw('COUNT(*) as visit_count'))
                ->whereIn('article_id', $myArticleIds)
                ->whereNotNull('country')
                ->where('country', '!=', 'Unknown')
                ->groupBy('country', 'country_code')
                ->orderByDesc('visit_count')
                ->take(6)
                ->get()
                ->map(function ($item) use ($totalPageViews) {
                    $item->flag = GeoLocationService::countryFlag($item->country_code);
                    $item->flag_url = GeoLocationService::countryFlagUrl($item->country_code);
                    $item->percentage = $totalPageViews > 0 ? round(($item->visit_count / $totalPageViews) * 100, 1) : 0;
                    return $item;
                });

            $topCities = VisitorLog::select('city', 'country', 'country_code', DB::raw('COUNT(*) as visit_count'))
                ->whereIn('article_id', $myArticleIds)
                ->whereNotNull('city')
                ->where('city', '!=', 'Unknown')
                ->groupBy('city', 'country', 'country_code')
                ->orderByDesc('visit_count')
                ->take(5)
                ->get();

            $recentVisitors = VisitorLog::whereIn('article_id', $myArticleIds)
                ->with('article:id,title,slug')
                ->latest()
                ->take(8)
                ->get()
                ->map(function ($visitor) {
                    $visitor->flag = GeoLocationService::countryFlag($visitor->country_code);
                    $visitor->flag_url = GeoLocationService::countryFlagUrl($visitor->country_code);
                    return $visitor;
                });
        }

        // Real Monthly Chart Data (Real data over the last 6 months)
        $chartLabels = [];
        $chartValues = [];
        $chartViews = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');

            $articlesQuery = Article::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year);

            if (!$isAdmin) {
                $articlesQuery->where('user_id', $user->id);
            }

            $chartValues[] = $articlesQuery->count();

            // Real visitor logs for this month
            $logsQuery = VisitorLog::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year);

            if (!$isAdmin) {
                $logsQuery->whereIn('article_id', $myArticleIds);
            }

            $chartViews[] = $logsQuery->count();
        }

        return view('admin.dashboard', compact(
            'isAdmin',
            'totalArticles',
            'pendingArticles',
            'pendingComments',
            'totalUsers',
            'activeAdRequests',
            'totalViews',
            'uniqueVisitors',
            'totalPageViews',
            'recentArticles',
            'topCountries',
            'topCities',
            'recentVisitors',
            'chartLabels',
            'chartValues',
            'chartViews'
        ));
    }

    public function realtimeStats()
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if ($isAdmin) {
            $totalArticles = Article::count();
            $pendingArticles = Article::where('status', 'pending')->count();
            $pendingComments = Comment::where('is_approved', 0)->count();
            $totalUsers = User::count();
            $activeAdRequests = AdRequest::where('status', 'pending')->count();
            $totalPageViews = VisitorLog::count();
            $uniqueVisitors = VisitorLog::distinct('ip_address')->count('ip_address');
            $totalViews = $totalPageViews > 0 ? $totalPageViews : (int) Article::sum('views');
        } else {
            $totalArticles = Article::where('user_id', $user->id)->count();
            $pendingArticles = Article::where('user_id', $user->id)->where('status', 'pending')->count();
            $pendingComments = Comment::where('is_approved', 0)
                ->whereHas('article', fn($q) => $q->where('user_id', $user->id))
                ->count();
            $totalUsers = 1;
            $activeAdRequests = 0;
            $myArticleIds = Article::where('user_id', $user->id)->pluck('id');
            $totalPageViews = VisitorLog::whereIn('article_id', $myArticleIds)->count();
            $uniqueVisitors = VisitorLog::whereIn('article_id', $myArticleIds)->distinct('ip_address')->count('ip_address');
            $totalViews = (int) Article::where('user_id', $user->id)->sum('views');
        }

        return response()->json([
            'totalArticles' => $totalArticles,
            'pendingArticles' => $pendingArticles,
            'pendingComments' => $pendingComments,
            'totalUsers' => $totalUsers,
            'activeAdRequests' => $activeAdRequests,
            'totalViews' => $totalViews,
            'uniqueVisitors' => $uniqueVisitors,
        ]);
    }

    public function search(Request $request)
    {
        $query = trim((string) $request->input('q'));
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $articlesQuery = Article::where(function ($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")->orWhere('content', 'like', "%{$query}%");
        });

        if (!$isAdmin) {
            $articlesQuery->where('user_id', $user->id);
        }

        $articles = $articlesQuery->take(5)->get();
        $categories = $isAdmin ? Category::where('name', 'like', "%{$query}%")->take(5)->get() : collect();
        $users = $isAdmin ? User::where('name', 'like', "%{$query}%")->orWhere('email', 'like', "%{$query}%")->take(5)->get() : collect();

        return view('admin.search', compact('query', 'articles', 'categories', 'users'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = trim((string) $request->input('q'));
        if (empty($query)) {
            return response()->json(['articles' => [], 'categories' => [], 'users' => []]);
        }

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $articlesQuery = Article::where('title', 'like', "%{$query}%");
        if (!$isAdmin) {
            $articlesQuery->where('user_id', $user->id);
        }
        $articles = $articlesQuery->select('id', 'title')->take(4)->get();

        $categories = $isAdmin ? Category::where('name', 'like', "%{$query}%")->select('id', 'name')->take(3)->get() : [];
        $users = $isAdmin ? User::where('name', 'like', "%{$query}%")->select('id', 'name', 'email')->take(3)->get() : [];

        return response()->json([
            'articles' => $articles,
            'categories' => $categories,
            'users' => $users
        ]);
    }

    public function notifications()
    {
        $notifications = auth()->user()->notifications()->paginate(15);
        return view('admin.notifications', compact('notifications'));
    }

    public function markNotificationsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read.');
    }

    public function subscribers()
    {
        if (auth()->check() && !auth()->user()->isAdmin()) {
            abort(403);
        }
        $subscribers = Subscriber::latest()->paginate(50);
        return view('admin.subscribers', compact('subscribers'));
    }
}
