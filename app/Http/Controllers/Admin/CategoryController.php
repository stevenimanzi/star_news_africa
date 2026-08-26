<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::orderBy('sort_order')->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'color' => 'nullable|max:20',
            'icon' => 'nullable|max:60',
            'sort_order' => 'integer'
        ]);

        $data = $request->all();
        $data['slug'] = \Illuminate\Support\Str::slug($request->name);
        
        \App\Models\Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    public function edit(\App\Models\Category $category)
    {
        $categories = \App\Models\Category::orderBy('sort_order')->paginate(10);
        return view('admin.categories.index', compact('categories', 'category'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Category $category)
    {
        $request->validate([
            'name' => 'required|max:100',
            'color' => 'nullable|max:20',
            'icon' => 'nullable|max:60',
            'sort_order' => 'integer'
        ]);

        $data = $request->all();
        $data['slug'] = \Illuminate\Support\Str::slug($request->name);
        
        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(\App\Models\Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted successfully.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No categories selected.');
        }

        \App\Models\Category::whereIn('id', $ids)->delete();
        
        return back()->with('success', 'Selected categories deleted successfully.');
    }
}
