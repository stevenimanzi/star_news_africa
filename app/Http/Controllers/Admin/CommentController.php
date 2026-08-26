<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $comments = \App\Models\Comment::with('article')->latest()->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function update(\Illuminate\Http\Request $request, \App\Models\Comment $comment)
    {
        $request->validate(['action' => 'required|in:approve,reject']);
        
        $comment->update([
            'is_approved' => $request->action === 'approve'
        ]);

        return back()->with('success', 'Comment status updated.');
    }

    public function destroy(\App\Models\Comment $comment)
    {
        $comment->delete();
        return back()->with('success', 'Comment deleted successfully.');
    }

    public function bulkDestroy(\Illuminate\Http\Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No comments selected.');
        }

        \App\Models\Comment::whereIn('id', $ids)->delete();
        
        return back()->with('success', 'Selected comments deleted successfully.');
    }
}
