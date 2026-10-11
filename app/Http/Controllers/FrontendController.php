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
        $article = Article::with(['category', 'author', 'images', 'comments' => function($q) {
            $q->where('is_approved', true)->latest();
        }])
        ->where('slug', $slug)
        ->where('status', 'published')
        ->firstOrFail();


        $trendingArticles = Article::with('category')
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(5)
            ->get();

        $likesCount = \App\Models\Like::where('article_id', $article->id)->count();
        $userLiked = \App\Models\Like::where('article_id', $article->id)->where('ip_address', request()->ip())->exists();
        $userBookmarked = false;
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
        $user = auth()->user();

        $request->validate([
            'content' => 'required|string|max:1000'
        ]);

        $comment = \App\Models\Comment::create([
            'article_id' => $id,
            'user_id'    => $user->id,
            'guest_name' => $user->name,
            'guest_email'=> $user->email,
            'content'    => $request->content,
            'is_approved'=> true
        ]);

        return response()->json([
            'success' => true,
            'comment' => [
                'id'         => $comment->id,
                'guest_name' => $comment->guest_name,
                'created_at' => $comment->created_at->format('d/m/Y'),
                'content'    => nl2br(e($comment->content)),
                'initial'    => mb_strtoupper(mb_substr($comment->guest_name, 0, 1, 'UTF-8'))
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
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'company' => 'nullable|string|max:255',
            'placement' => 'required|string|max:100',
            'message' => 'required|string',
        ]);

        \App\Models\AdRequest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'placement' => $request->placement,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Thank you! Your advertising inquiry has been submitted successfully. Our commercial team will contact you shortly.');
    }

    

    public function profile()
    {
        return view('profile', [
            'user' => auth()->user()
        ]);
    }

    public function updateProfile(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:150|unique:users,email,'.$user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }
        $user->save();

        return redirect()->back()->with('success', 'Umwirondoro wawe wavuguruwe neza!');
    }

    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (empty($query)) {
            $articles = Article::whereRaw('1 = 0')->paginate(12);
            $categories = collect();
            return view('search', compact('query', 'articles', 'categories'));
        }

        $articles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('content', 'like', "%{$query}%")
                  ->orWhere('seo_keywords', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('name', 'like', "%{$query}%")
            ->orWhere('slug', 'like', "%{$query}%")
            ->take(8)
            ->get();

        return view('search', compact('query', 'articles', 'categories'));
    }

    public function ajaxSearch(Request $request)
    {
        $query = trim($request->get('q', ''));

        if (mb_strlen($query) < 2) {
            return response()->json([
                'articles' => [],
                'categories' => [],
                'total' => 0
            ]);
        }

        $articles = Article::with('category')
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('excerpt', 'like', "%{$query}%")
                  ->orWhere('seo_keywords', 'like', "%{$query}%");
            })
            ->latest('published_at')
            ->take(5)
            ->get()
            ->map(function ($article) {
                $img = $article->featured_image;
                if ($img) {
                    $imgUrl = str_starts_with($img, 'http') ? $img : asset('storage/' . $img);
                } else {
                    $imgUrl = asset('images/logo.png');
                }
                return [
                    'id' => $article->id,
                    'title' => $article->title,
                    'url' => route('frontend.article', $article->slug),
                    'image' => $imgUrl,
                    'category' => $article->category ? $article->category->name : null,
                    'category_color' => $article->category ? $article->category->color : '#0066cc',
                    'date' => ($article->published_at ?? $article->created_at)->format('d/m/Y H:i'),
                ];
            });

        $categories = Category::where('name', 'like', "%{$query}%")
            ->take(4)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'url' => route('frontend.category', $category->slug),
                    'color' => $category->color ?? '#0066cc',
                ];
            });

        return response()->json([
            'articles' => $articles,
            'categories' => $categories,
            'total' => $articles->count() + $categories->count()
        ]);
    }
}