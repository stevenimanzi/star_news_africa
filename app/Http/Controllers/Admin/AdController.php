<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdController extends Controller
{
    public function index()
    {
        $adRequests = \App\Models\AdRequest::latest()->paginate(10, ['*'], 'requests_page');
        $activeAds = \App\Models\Advertisement::latest()->paginate(10, ['*'], 'ads_page');
        return view('admin.ads.index', compact('adRequests', 'activeAds'));
    }

    public function create()
    {
        return view('admin.ads.create');
    }

    public function store(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
            'position' => 'required|in:top-banner,sidebar-top,sidebar-bottom,mid-article,footer-banner',
            'ad_type' => 'required|in:image,video,code',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,mp4,webm,mov|max:30480',
            'link_url' => 'nullable|url', 'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('ads', 'public');
            if ($request->ad_type === 'video') {
                $data['video_path'] = $path;
            } else {
                $data['image_path'] = $path;
            }
        }

        \App\Models\Advertisement::create($data);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement created successfully.');
    }

    public function edit(\App\Models\Advertisement $ad)
    {
        return view('admin.ads.edit', compact('ad'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Advertisement $ad)
    {
        $request->validate([
            'title' => 'required|max:150',
            'position' => 'required|in:top-banner,sidebar-top,sidebar-bottom,mid-article,footer-banner',
            'ad_type' => 'required|in:image,video,code',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp,mp4,webm,mov|max:30480',
            'link_url' => 'nullable|url', 'start_date' => 'nullable|date', 'end_date' => 'nullable|date|after_or_equal:start_date'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('ads', 'public');
            if ($request->ad_type === 'video') {
                $data['video_path'] = $path;
            } else {
                $data['image_path'] = $path;
            }
        }

        $ad->update($data);

        return redirect()->route('admin.ads.index')->with('success', 'Advertisement updated successfully.');
    }

    public function destroy(\App\Models\Advertisement $ad)
    {
        $ad->delete();
        return back()->with('success', 'Advertisement deleted successfully.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No ads selected.');
        }

        \App\Models\Advertisement::whereIn('id', $ids)->delete();
        
        return back()->with('success', 'Selected advertisements deleted successfully.');
    }
}
