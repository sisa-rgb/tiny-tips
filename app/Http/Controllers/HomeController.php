<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $featuredPosts = Cache::remember('featured_posts', 3600, function () {
            return Post::published()
                ->featured()
                ->with(['user:id,name,avatar', 'categories:id,name,slug,color'])
                ->latest('published_at')
                ->limit(3)
                ->get();
        });

        $recentPosts = Cache::remember('recent_posts', 600, function () {
            return Post::published()
                ->with(['user:id,name,avatar', 'categories:id,name,slug,color'])
                ->withCount('approvedComments')
                ->latest('published_at')
                ->limit(6)
                ->get();
        });

        $categories = Cache::remember('categories_with_count', 3600, function () {
            return Category::withPostCount()->get();
        });

        return Inertia::render('Home', [
            'featuredPosts' => $featuredPosts,
            'recentPosts' => $recentPosts,
            'categories' => $categories,
        ]);
    }
}



