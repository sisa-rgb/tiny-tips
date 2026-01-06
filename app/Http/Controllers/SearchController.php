<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{public function index(Request $request): Response
    {
        $query = $request->get('q', '');

        $posts = collect();

        if (strlen($query) >= 2) {
            $posts = Post::published()
                ->search($query)
                ->with(['user:id,name', 'categories:id,name,slug,color'])
                ->withCount('approvedComments')
                ->latest('published_at')
                ->paginate(10)
                ->withQueryString();
        }

        return Inertia::render('Search/Index', [
            'query' => $query,
            'posts' => $posts,
        ]);
    }
    
}
