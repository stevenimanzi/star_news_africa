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
            'image' => 'nullable|image|max:2048'
        ]);

        $data = $request->except(['image', 'is_published']);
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

        \App\Models\Article::create($data);

        return redirect()->route('admin.articles.index')->with('success', 'Article created successfully.');
    }

    public function edit(\App\Models\Article $article)
    {
        if (auth()->check() && auth()->user()->isAuthor() && $article->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = \App\Models\Category::all();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Article $article)
    {
        $request->validate([
            'title' => 'required|max:300',
            'content' => 'required',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048'
        ]);

        if (auth()->check() && auth()->user()->isAuthor() && $article->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $data = $request->except(['image', 'is_published']);
        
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
