<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FrontendController extends Controller
{
    public function index()
    {
        $page = (int) request()->input('page', 1);

        // 1. Hero Article: strictly the newest published article at the top
        $heroArticle = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->latest('published_at')
            ->first();

        // 2. Side Bento Articles (2 latest articles beside hero)
        $sideBentoArticles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->when($heroArticle, fn($q) => $q->where('id', '!=', $heroArticle->id))
            ->latest('published_at')
            ->take(2)
            ->get();

        $bentoIds = array_filter(array_merge(
            $heroArticle ? [$heroArticle->id] : [],
            $sideBentoArticles->pluck('id')->all()
        ));

        // 3. Spotlight Section (CNN-inspired dark showcase: 1 big card + 1 top lead + 4 stacked items)
        $spotlightArticles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->whereNotIn('id', $bentoIds)
            ->latest('published_at')
            ->take(6)
            ->get();

        if ($spotlightArticles->count() < 3) {
            $spotlightArticles = Article::with(['category', 'author'])
                ->where('status', 'published')
                ->latest('published_at')
                ->take(6)
                ->get();
        }

        // 4. Category Showcase: Sports (Imikino)
        $sportsCategory = Category::where('slug', 'imikino')->first();
        $sportsArticles = $sportsCategory
            ? Article::with(['category', 'author'])
                ->where('status', 'published')
                ->where('category_id', $sportsCategory->id)
                ->latest('published_at')
                ->take(4)
                ->get()
            : collect();

        // Politics (Politiki)
        $politicsCategory = Category::where('slug', 'politiki')->first();
        $politicsArticles = $politicsCategory
            ? Article::with(['category', 'author'])
                ->where('status', 'published')
                ->where('category_id', $politicsCategory->id)
                ->latest('published_at')
                ->take(4)
                ->get()
            : collect();

        // Economy (Ubukungu)
        $economyCategory = Category::where('slug', 'ubukungu')->first();
        $economyArticles = $economyCategory
            ? Article::with(['category', 'author'])
                ->where('status', 'published')
                ->where('category_id', $economyCategory->id)
                ->latest('published_at')
                ->take(4)
                ->get()
            : collect();

        // 5. Main Feed: Latest Articles (24 per page)
        $articlesQuery = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->latest('published_at');

        if ($heroArticle) {
            $articlesQuery->where('id', '!=', $heroArticle->id);
        }

        $latestArticles = $articlesQuery->paginate(24);

        // 6. Ranked Trending Articles (Leaderboard #1 to #6)
        $trendingArticles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->orderBy('views', 'desc')
            ->take(6)
            ->get();

        return view('welcome', compact(
            'heroArticle',
            'sideBentoArticles',
            'spotlightArticles',
            'sportsCategory',
            'sportsArticles',
            'politicsCategory',
            'politicsArticles',
            'economyCategory',
            'economyArticles',
            'latestArticles',
            'trendingArticles',
            'page'
        ));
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

        $relatedArticles = Article::with(['category', 'author'])
            ->where('status', 'published')
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->latest('published_at')
            ->take(4)
            ->get();

        if ($relatedArticles->count() < 4) {
            $fallback = Article::with(['category', 'author'])
                ->where('status', 'published')
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->latest('published_at')
                ->take(4 - $relatedArticles->count())
                ->get();
            $relatedArticles = $relatedArticles->concat($fallback);
        }

        $likesCount = \App\Models\Like::where('article_id', $article->id)->count();
        $userLiked = \App\Models\Like::where('article_id', $article->id)->where('ip_address', request()->ip())->exists();
        $userBookmarked = false;

        return view('article', compact('article', 'trendingArticles', 'relatedArticles', 'likesCount', 'userLiked', 'userBookmarked'));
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

        $cleanContent = trim(strip_tags($request->content));
        if (mb_strlen($cleanContent) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Igitekerezo ntigishobora kuba kirimo ubusa.'
            ], 422);
        }

        // Spam link protection: comments containing URLs must be reviewed by moderators first
        $hasLinks = (bool) preg_match('/(https?:\/\/|www\.|\b[a-z0-9.-]+\.(com|org|net|ru|cn|biz|xyz|info)\b)/i', $cleanContent);
        $isApproved = !$hasLinks;

        $comment = \App\Models\Comment::create([
            'article_id' => $id,
            'user_id'    => $user->id,
            'guest_name' => $user->name,
            'guest_email'=> $user->email,
            'content'    => $cleanContent,
            'is_approved'=> $isApproved
        ]);

        $approvedCount = \App\Models\Comment::where('article_id', $id)->where('is_approved', true)->count();

        if (!$isApproved) {
            return response()->json([
                'success' => true,
                'pending' => true,
                'message' => 'Murakoze! Igitekerezo cyawe cyakiriwe. Kubera ko kirimo umurongo w\'urubuga (link), kizabanza gusuzumwa n\'abanditsi mbere yo kujya ahagaragara.',
                'count'   => $approvedCount
            ]);
        }

        return response()->json([
            'success' => true,
            'pending' => false,
            'comment' => [
                'id'         => $comment->id,
                'guest_name' => $comment->guest_name,
                'created_at' => $comment->created_at->format('d/m/Y'),
                'content'    => nl2br(e($comment->content)),
                'initial'    => mb_strtoupper(mb_substr($comment->guest_name, 0, 1, 'UTF-8'))
            ],
            'count'   => $approvedCount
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
        $query = mb_substr(strip_tags(trim($request->get('q', ''))), 0, 100);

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
        $query = mb_substr(strip_tags(trim($request->get('q', ''))), 0, 100);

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
                    'date' => $article->published_rwanda_time,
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

    public function currencyRates()
    {
        $rates = Cache::remember('sn_currency_rates_live', 1800, function () {
            try {
                $response = Http::timeout(4)->get('https://open.er-api.com/v6/latest/USD');
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['rates']['RWF'])) {
                        return $data['rates'];
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Primary currency API failed: ' . $e->getMessage());
            }

            try {
                $response = Http::timeout(4)->get('https://api.exchangerate-api.com/v4/latest/USD');
                if ($response->successful()) {
                    $data = $response->json();
                    if (!empty($data['rates']['RWF'])) {
                        return $data['rates'];
                    }
                }
            } catch (\Throwable $e) {}

            return null;
        });

        $rwf = isset($rates['RWF']) && is_numeric($rates['RWF']) ? (float)$rates['RWF'] : 1478.50;
        $eur = isset($rates['EUR']) && is_numeric($rates['EUR']) ? (float)$rates['EUR'] : 0.8924;
        $gbp = isset($rates['GBP']) && is_numeric($rates['GBP']) ? (float)$rates['GBP'] : 0.7559;
        $kes = isset($rates['KES']) && is_numeric($rates['KES']) ? (float)$rates['KES'] : 129.71;
        $ugx = isset($rates['UGX']) && is_numeric($rates['UGX']) ? (float)$rates['UGX'] : 3994.07;
        $tzs = isset($rates['TZS']) && is_numeric($rates['TZS']) ? (float)$rates['TZS'] : 2637.26;
        $cad = isset($rates['CAD']) && is_numeric($rates['CAD']) ? (float)$rates['CAD'] : 1.4250;

        $format = fn($n, $dec = 0) => number_format($n, $dec, '.', ',');

        $pairs = [
            '1 USD = ' . $format($rwf) . ' RWF',
            '1 EUR = ' . $format($rwf / $eur) . ' RWF',
            '1 GBP = ' . $format($rwf / $gbp) . ' RWF',
            '1 KES = ' . $format($rwf / $kes, 2) . ' RWF',
            '100 UGX = ' . $format(($rwf / $ugx) * 100, 2) . ' RWF',
            '100 TZS = ' . $format(($rwf / $tzs) * 100, 2) . ' RWF',
            '1 CAD = ' . $format($rwf / $cad) . ' RWF',
        ];

        return response()->json([
            'status' => 'success',
            'pairs' => $pairs,
            'rates' => [
                'USD_RWF' => round($rwf, 2),
                'EUR_RWF' => round($rwf / $eur, 2),
                'GBP_RWF' => round($rwf / $gbp, 2),
                'KES_RWF' => round($rwf / $kes, 2),
                'UGX_100_RWF' => round(($rwf / $ugx) * 100, 2),
                'TZS_100_RWF' => round(($rwf / $tzs) * 100, 2),
                'CAD_RWF' => round($rwf / $cad, 2),
            ]
        ]);
    }
}