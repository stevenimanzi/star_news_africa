<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class FrontendController extends Controller
{
    public function index()
    {
        // 1. Hero Article (latest featured published)
        $heroArticle = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        // 2. Latest Articles (excluding hero)
        $articlesQuery = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->latest('published_at');

        if ($heroArticle) {
            $articlesQuery->where('id', '!=', $heroArticle->id);
        }

        $latestArticles = $articlesQuery->paginate(12);

        // 3. Trending Articles (most views)
        $trendingArticles = Article::with('category')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('welcome', compact('heroArticle', 'latestArticles', 'trendingArticles'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $articles = Article::with(['category', 'author'])
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(12);

        $trendingArticles = Article::with('category')
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        return view('category', compact('category', 'articles', 'trendingArticles'));
    }

    public function article($slug)
    {
        $article = Article::with(['category', 'author', 'comments' => function($q) {
            $q->where('is_approved', true)->latest();
        }])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();

        // Increment views
        $article->increment('views');

        $trendingArticles = Article::with('category')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        $likesCount = \App\Models\Like::where('article_id', $article->id)->count();
        $userLiked = \App\Models\Like::where('article_id', $article->id)->where('ip_address', request()->ip())->exists();
        $userBookmarked = auth()->check() ? auth()->user()->bookmarkedArticles()->where('article_id', $article->id)->exists() : false;

        return view('article', compact('article', 'trendingArticles', 'likesCount', 'userLiked', 'userBookmarked'));
    }

    public function like(\Illuminate\Http\Request $request, $id)
    {
        $article = Article::findOrFail($id);
        $ip = $request->ip();

        $like = \App\Models\Like::where('article_id', $id)->where('ip_address', $ip)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            \App\Models\Like::create([
                'article_id' => $id,
                'ip_address' => $ip,
                'user_id' => auth()->id()
            ]);
            $liked = true;
        }

        return response()->json([
            'success' => true,
            'liked' => $liked,
            'likes_count' => \App\Models\Like::where('article_id', $id)->count()
        ]);
    }

    public function comment(\Illuminate\Http\Request $request, $id)
    {
        $request->validate([
            'guest_name' => 'required|string|max:80',
            'guest_email' => 'required|email|max:150',
            'content' => 'required|string|max:1000'
        ]);

        $comment = \App\Models\Comment::create([
            'article_id' => $id,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'content' => $request->content,
            'is_approved' => true // Auto-approve for now, can be configured later
        ]);

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'guest_name' => $comment->guest_name,
                'created_at' => $comment->created_at->format('d/m/Y'),
                'content' => nl2br(e($comment->content)),
                'initial' => mb_strtoupper(mb_substr($comment->guest_name, 0, 1, 'UTF-8'))
            ],
            'count' => \App\Models\Comment::where('article_id', $id)->where('is_approved', true)->count()
        ]);
    }

    // Advertisement Pages
    public function advertise()
    {
        return view('advertise', ['title' => 'Advertise with Us - Star News Africa']);
    }

    public function submitAdRequest(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'budget' => 'required|string',
            'message' => 'required|string',
        ]);

        \App\Models\AdRequest::create($request->all());

        return back()->with('success', 'Your advertising request has been submitted successfully. Our team will contact you shortly.');
    }

    public function bookmark($id)
    {
        if(!auth()->check()) {
            return response()->json(['success' => false, 'message' => 'Please login to save articles.']);
        }
        
        $user = auth()->user();
        if($user->bookmarkedArticles()->where('article_id', $id)->exists()) {
            $user->bookmarkedArticles()->detach($id);
            $bookmarked = false;
        } else {
            $user->bookmarkedArticles()->attach($id);
            $bookmarked = true;
        }
        
        return response()->json(['success' => true, 'bookmarked' => $bookmarked]);
    }

    public function bookmarks()
    {
        $articles = auth()->user()->bookmarkedArticles()->paginate(12);
        return view('bookmarks', compact('articles'));
    }

    public function author($id)
    {
        $author = \App\Models\User::findOrFail($id);
        $articles = \App\Models\Article::with('category')->where('user_id', $id)->where('status', 'published')->latest()->paginate(12);
        
        return view('author', compact('author', 'articles'));
    }
}
