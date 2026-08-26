<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalArticles = \App\Models\Article::count();
        $pendingComments = \App\Models\Comment::where('is_approved', 0)->count();
        $totalUsers = \App\Models\User::count();
        $activeAdRequests = \App\Models\AdRequest::where('status', 'pending')->count();
        $totalViews = \App\Models\Article::sum('views');
        
        $recentArticles = \App\Models\Article::with('category')->latest()->take(5)->get();

        // Chart Data (Articles created and views per month for the last 6 months)
        $chartLabels = [];
        $chartValues = [];
        $chartViews = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $chartLabels[] = $date->format('M Y');
            
            $articlesQuery = \App\Models\Article::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year);
                
            $chartValues[] = $articlesQuery->count();
            $chartViews[] = $articlesQuery->sum('views');
        }

        return view('admin.dashboard', compact(
            'totalArticles',
            'pendingComments',
            'totalUsers',
            'activeAdRequests',
            'recentArticles',
            'chartLabels',
            'chartValues',
            'chartViews',
            'totalViews'
        ));
    }

    public function realtimeStats()
    {
        return response()->json([
            'totalArticles' => \App\Models\Article::count(),
            'pendingComments' => \App\Models\Comment::where('is_approved', 0)->count(),
            'totalUsers' => \App\Models\User::count(),
            'activeAdRequests' => \App\Models\AdRequest::where('status', 'pending')->count(),
            'totalViews' => \App\Models\Article::sum('views')
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        $articles = \App\Models\Article::where('title', 'like', "%{$query}%")->orWhere('content', 'like', "%{$query}%")->take(5)->get();
        $categories = \App\Models\Category::where('name', 'like', "%{$query}%")->take(5)->get();
        $users = \App\Models\User::where('name', 'like', "%{$query}%")->orWhere('email', 'like', "%{$query}%")->take(5)->get();
        
        return view('admin.search', compact('query', 'articles', 'categories', 'users'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = $request->input('q');
        if (empty($query)) {
            return response()->json(['articles' => [], 'categories' => [], 'users' => []]);
        }
        
        $articles = \App\Models\Article::where('title', 'like', "%{$query}%")->select('id', 'title')->take(3)->get();
        $categories = \App\Models\Category::where('name', 'like', "%{$query}%")->select('id', 'name')->take(3)->get();
        $users = \App\Models\User::where('name', 'like', "%{$query}%")->select('id', 'name', 'email')->take(3)->get();
        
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
        $subscribers = \App\Models\Subscriber::latest()->paginate(50);
        return view('admin.subscribers', compact('subscribers'));
    }
}
