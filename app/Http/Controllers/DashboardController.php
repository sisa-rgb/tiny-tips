<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Get recent published posts
        $recentPosts = Post::published()
            ->with(['user:id,name', 'categories:id,name,slug,color'])
            ->withCount('approvedComments')
            ->latest('published_at')
            ->limit(6)
            ->get();

        // Get user's own posts if they're an author
        $userPosts = [];
        if ($user->isAuthor() || $user->isAdmin()) {
            $userPosts = Post::where('user_id', $user->id)
                ->withCount('comments')
                ->latest()
                ->limit(5)
                ->get();
        }

        return Inertia::render('Dashboard', [
            'recentPosts' => $recentPosts,
            'userPosts' => $userPosts,
        ]);
    }
}
