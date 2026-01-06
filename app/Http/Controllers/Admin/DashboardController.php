<?php

namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;


class DashboardController extends Controller
{
    public function index(): Response
    {
        $stats = [
            'total_posts' => Post::count(),
            'published_posts' => Post::published()->count(),
            'draft_posts' => Post::draft()->count(),
            'total_comments' => Comment::count(),
            'pending_comments' => Comment::pending()->count(),
            'total_users' => User::count(),
            'total_views' => Post::sum('views_count'),
        ];

        $recentPosts = Post::with('user:id,name')
            ->latest()
            ->limit(5)
            ->get(['id', 'title', 'slug', 'status', 'views_count', 'created_at', 'user_id']);

        $recentComments = Comment::with(['user:id,name', 'post:id,title'])
            ->latest()
            ->limit(5)
            ->get();

        $postsPerMonth = Post::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('COUNT(*) as count')
            )
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $topPosts = Post::published()
            ->orderByDesc('views_count')
            ->limit(5)
            ->get(['id', 'title', 'slug', 'views_count']);

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentPosts' => $recentPosts,
            'recentComments' => $recentComments,
            'postsPerMonth' => $postsPerMonth,
            'topPosts' => $topPosts,
        ]);
    }

    //
}
