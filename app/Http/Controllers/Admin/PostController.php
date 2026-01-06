<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    public function index(Request $request): Response
    {
        $posts = Post::with(['user:id,name', 'categories:id,name'])
            ->withCount('comments')
            ->when($request->search, fn($q, $s) => $q->search($s))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->when($request->user_id, fn($q, $u) => $q->where('user_id', $u))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $posts,
            'filters' => $request->only(['search', 'status', 'user_id']),
        ]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->imageService->deletePostImage($post->featured_image);
        $this->imageService->deletePostImage($post->featured_image_thumbnail);

        $post->delete();

        return back()->with('success', 'Post deleted successfully!');
    }

    public function toggleFeatured(Post $post): RedirectResponse
    {
        $post->update(['is_featured' => !$post->is_featured]);

        return back()->with('success', 'Post featured status updated!');
    }
    
}
