<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Comment::with('article')->latest();

        // Journalists only see comments on their own articles
        if ($user && !$user->isAdmin()) {
            $query->whereHas('article', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $comments = $query->paginate(20);
        return view('admin.comments.index', compact('comments'));
    }

    public function update(Request $request, Comment $comment)
    {
        $user = auth()->user();
        if ($user && !$user->isAdmin() && $comment->article && $comment->article->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $request->validate(['action' => 'required|in:approve,reject']);
        
        $comment->update([
            'is_approved' => $request->action === 'approve'
        ]);

        return back()->with('success', 'Comment status updated.');
    }

    public function destroy(Comment $comment)
    {
        $user = auth()->user();
        if ($user && !$user->isAdmin() && $comment->article && $comment->article->user_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $comment->delete();
        return back()->with('success', 'Comment deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids)) {
            return back()->with('error', 'No comments selected.');
        }

        $user = auth()->user();
        $query = Comment::whereIn('id', $ids);

        if ($user && !$user->isAdmin()) {
            $query->whereHas('article', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $query->delete();
        
        return back()->with('success', 'Selected comments deleted successfully.');
    }
}
