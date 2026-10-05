<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $query = \App\Models\Article::with('category')->latest();
        
        if (auth()->check() && auth()->user()->isAuthor()) {
            $query->where('user_id', auth()->id());
        }

        $articles = $query->paginate(20);
        return view('admin.articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.articles.create', compact('categories'));
    }
    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required|max:300',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['image', 'is_published', 'gallery_images']);
        $data['slug'] = \Illuminate\Support\Str::slug($request->title) . '-' . time();
        $data['user_id'] = auth()->id() ?? \App\Models\User::first()->id; // Fallback for seeding

        if (auth()->check() && auth()->user()->isAdmin()) {
            $data['status'] = $request->input('is_published') ? 'published' : 'draft';
            $data['is_featured'] = $request->has('is_featured');
            $data['is_breaking'] = $request->has('is_breaking');
        } else {
            $data['status'] = $request->input('is_published') ? 'pending' : 'draft';
        }

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['featured_image'] = $request->file('image')->store('articles', 'public');
        }

        $article = \App\Models\Article::create($data);

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $i => $file) {
                \App\Models\ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $file->store('articles/gallery', 'public'),
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(\App\Models\Article $article)
    {
        if (auth()->check() && auth()->user()->isAuthor() && $article->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = \App\Models\Category::all();
        $article->load('images');
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Article $article)
    {
        $request->validate([
            'title' => 'required|max:300',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'gallery_images.*' => 'nullable|image|max:2048',
        ]);

        if (auth()->check() && auth()->user()->isAuthor() && $article->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->except(['image', 'is_published', 'gallery_images', 'remove_images']);

        if (auth()->check() && auth()->user()->isAdmin()) {
            $data['status'] = $request->input('is_published') ? 'published' : 'draft';
            $data['is_featured'] = $request->has('is_featured');
            $data['is_breaking'] = $request->has('is_breaking');
        } else {
            $data['status'] = $request->input('is_published') ? 'pending' : 'draft';
        }

        if ($data['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $data['featured_image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        if ($request->filled('remove_images')) {
            $imagesToRemove = \App\Models\ArticleImage::where('article_id', $article->id)
                ->whereIn('id', $request->input('remove_images'))
                ->get();

            foreach ($imagesToRemove as $image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
                $image->delete();
            }
        }

        if ($request->hasFile('gallery_images')) {
            $nextOrder = (int) $article->images()->max('sort_order') + 1;
            foreach ($request->file('gallery_images') as $i => $file) {
                \App\Models\ArticleImage::create([
                    'article_id' => $article->id,
                    'image_path' => $file->store('articles/gallery', 'public'),
                    'sort_order' => $nextOrder + $i,
                ]);
            }
        }

        return redirect()->route('admin.articles.index')->with('success', 'Article updated successfully.');
    }

    public function destroy(\App\Models\Article $article)
    {
        if (auth()->check() && auth()->user()->isAuthor() && $article->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $article->delete();
        return back()->with('success', 'Article deleted successfully.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No articles selected.');
        }

        $query = \App\Models\Article::whereIn('id', $ids);
        
        if (auth()->check() && auth()->user()->isAuthor()) {
            $query->where('user_id', auth()->id());
        }
        
        $query->delete();
        
        return back()->with('success', 'Selected articles deleted successfully.');
    }
}
