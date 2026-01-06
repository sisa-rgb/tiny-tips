<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
     public function index(Request $request): Response
    {
        $comments = Comment::with(['user:id,name,email', 'post:id,title,slug'])
            ->when($request->status, fn($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Comments/Index', [
            'comments' => $comments,
            'filters' => $request->only('status'),
            'counts' => [
                'pending' => Comment::pending()->count(),
                'approved' => Comment::approved()->count(),
                'all' => Comment::count(),
            ],
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => 'approved']);

        return back()->with('success', 'Comment approved!');
    }

    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => 'rejected']);

        return back()->with('success', 'Comment rejected!');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comment deleted!');
    }

    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['exists:comments,id'],
            'action' => ['required', 'in:approve,reject,delete'],
        ]);

        $comments = Comment::whereIn('id', $validated['ids']);

        match ($validated['action']) {
            'approve' => $comments->update(['status' => 'approved']),
            'reject' => $comments->update(['status' => 'rejected']),
            'delete' => $comments->delete(),
        };

        return back()->with('success', 'Bulk action completed!');
    }
}


    
