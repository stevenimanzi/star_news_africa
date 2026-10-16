<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleImage;
use App\Models\Category;
use App\Services\NewsletterNotificationService;
use App\Services\SeoPingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $baseQuery = Article::query();

        // Journalists only ever see their own articles
        if (!$isAdmin) {
            $baseQuery->where('user_id', $user->id);
        }

        // Get status counts for filter tabs
        $totalCount = (clone $baseQuery)->count();
        $publishedCount = (clone $baseQuery)->where('status', 'published')->count();
        $pendingCount = (clone $baseQuery)->where('status', 'pending')->count();
        $draftCount = (clone $baseQuery)->where('status', 'draft')->count();

        // Apply filters
        $query = (clone $baseQuery)->with(['category', 'author'])->latest();

        if ($request->filled('status') && in_array($request->status, ['published', 'pending', 'draft'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where('title', 'like', "%{$q}%");
        }

        $articles = $query->paginate(20)->withQueryString();

        return view('admin.articles.index', compact(
            'articles',
            'isAdmin',
            'totalCount',
            'publishedCount',
            'pendingCount',
            'draftCount'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $isAdmin = auth()->user() && auth()->user()->isAdmin();

        return view('admin.articles.create', compact('categories', 'isAdmin'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:300',
            'content' => 'required',
            'seo_keywords' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:20480',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:20480',
            'gallery_captions' => 'nullable|array',
            'existing_gallery_captions' => 'nullable|array',
        ]);

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $data = $request->except(['image', 'is_published', 'gallery_images']);
        $data['slug'] = Str::slug($request->title) . '-' . time();
        $data['user_id'] = $user ? $user->id : (\App\Models\User::first()->id ?? 1);

        if ($isAdmin) {
            // Chief editor can publish directly or save as draft
            $data['status'] = $request->input('is_published') == '1' ? 'published' : 'draft';
            $data['is_featured'] = $request->has('is_featured');
            $data['is_breaking'] = $request->has('is_breaking');
            if ($data['status'] === 'published') {
                $data['published_at'] = now();
            }
        } else {
            // Journalists CANNOT publish directly. Must be approved by Chief Editor.
            $data['status'] = $request->input('is_published') == '1' ? 'pending' : 'draft';
            $data['is_featured'] = false;
            $data['is_breaking'] = false;
            $data['published_at'] = null;
        }

        if ($request->hasFile('image')) {
            $data['featured_image'] = $request->file('image')->store('articles', 'public');
        }

        $article = Article::create($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $file->store('articles/gallery', 'public'),
                    'sort_order' => $i,
                ]);
            }
        }

        if ($article->status === 'published') {
            SeoPingService::pingArticle($article);
            NewsletterNotificationService::notifySubscribers($article);
        }

        $message = $data['status'] === 'pending'
            ? 'Article submitted successfully to Chief Editor for approval.'
            : ($data['status'] === 'published' ? 'Article published successfully.' : 'Article saved as draft.');

        return redirect()->route('admin.articles.index')->with('success', $message);
    }

    public function edit(Article $article)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        // Journalists cannot access articles of other journalists
        if (!$isAdmin && $article->user_id !== $user->id) {
            abort(403, 'Unauthorized action. Journalists can only access their own articles.');
        }

        $categories = Category::orderBy('name')->get();
        $article->load(['images', 'author']);

        return view('admin.articles.edit', compact('article', 'categories', 'isAdmin'));
    }

    public function update(Request $request, Article $article)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        // Journalists cannot edit articles of other journalists
        if (!$isAdmin && $article->user_id !== $user->id) {
            abort(403, 'Unauthorized action. Journalists can only access their own articles.');
        }

        $request->validate([
            'title' => 'required|max:300',
            'content' => 'required',
            'seo_keywords' => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:20480',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:20480',
            'gallery_captions' => 'nullable|array',
            'existing_gallery_captions' => 'nullable|array',
        ]);

        $data = $request->except(['image', 'is_published', 'gallery_images', 'remove_images']);

        if ($isAdmin) {
            // Chief editor can approve/publish or draft
            $data['status'] = $request->input('is_published') == '1' ? 'published' : 'draft';
            $data['is_featured'] = $request->has('is_featured');
            $data['is_breaking'] = $request->has('is_breaking');
            if ($data['status'] === 'published' && !$article->published_at) {
                $data['published_at'] = now();
            }
        } else {
            // Journalists: any changes must be submitted for Chief Editor approval (pending) or kept as draft
            $data['status'] = $request->input('is_published') == '1' ? 'pending' : 'draft';
            unset($data['is_featured'], $data['is_breaking']);
        }

        if ($request->hasFile('image')) {
            $data['featured_image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        if ($request->filled('remove_images')) {
            $imagesToRemove = ArticleImage::where('article_id', $article->id)
                ->whereIn('id', $request->input('remove_images'))
                ->get();

            foreach ($imagesToRemove as $image) {
                Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if ($request->hasFile('gallery_images')) {
            $nextOrder = (int) $article->images()->max('sort_order') + 1;
            foreach ($request->file('gallery_images') as $i => $file) {
                ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $file->store('articles/gallery', 'public'),
                    'sort_order' => $nextOrder + $i,
                ]);
            }
        }

        if ($article->status === 'published') {
            SeoPingService::pingArticle($article);
            NewsletterNotificationService::notifySubscribers($article);
        } else {
            SeoPingService::clearSeoCaches($article);
        }

        $msg = $data['status'] === 'pending'
            ? 'Article updated and submitted to Chief Editor for approval.'
            : ($data['status'] === 'published' ? 'Article updated and published.' : 'Article updated as draft.');

        return redirect()->route('admin.articles.index')->with('success', $msg);
    }

    public function destroy(Article $article)
    {
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        if (!$isAdmin && $article->user_id !== $user->id) {
            abort(403, 'Unauthorized action. Journalists can only delete their own articles.');
        }

        $article->delete();
        SeoPingService::clearSeoCaches($article);

        return back()->with('success', 'Article deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No articles selected.');
        }

        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();

        $query = Article::whereIn('id', $ids);
        if (!$isAdmin) {
            $query->where('user_id', $user->id);
        }

        $query->delete();
        SeoPingService::clearSeoCaches();

        return back()->with('success', 'Selected articles deleted successfully.');
    }

    /**
     * Chief Editor approval action.
     */
    public function approve(Article $article)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403, 'Only the Chief Editor can approve articles for publishing.');
        }

        $article->update([
            'status' => 'published',
            'published_at' => $article->published_at ?? now(),
        ]);

        SeoPingService::pingArticle($article);
        NewsletterNotificationService::notifySubscribers($article);

        return back()->with('success', "Article '{$article->title}' has been approved and published!");
    }

    /**
     * Chief Editor reject action (move back to draft).
     */
    public function reject(Article $article)
    {
        if (!auth()->user() || !auth()->user()->isAdmin()) {
            abort(403, 'Only the Chief Editor can reject articles.');
        }

        $article->update([
            'status' => 'draft',
        ]);

        SeoPingService::clearSeoCaches($article);

        return back()->with('info', "Article '{$article->title}' returned to draft status.");
    }

    /**
     * Handle image upload from rich text editor.
     */
    public function uploadEditorImage(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
        ]);

        $path = $request->file('file')->store('articles/editor', 'public');
        $url = asset('storage/' . $path);

        return response()->json([
            'location' => $url,
        ]);
    }
}
