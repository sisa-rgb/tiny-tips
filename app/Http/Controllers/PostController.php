<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;



class PostController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    public function index(Request $request): Response
    {
        $posts = Post::published()
            ->with(['user:id,name,avatar', 'categories:id,name,slug,color'])
            ->withCount('approvedComments')
            ->when($request->category, function ($query, $category) {
                $query->whereHas('categories', fn($q) => $q->where('slug', $category));
            })
            ->when($request->search, function ($query, $search) {
                $query->search($search);
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::withPostCount()->get();

        return Inertia::render('Posts/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category']),
        ]);
    }

    public function show(Post $post): Response
    {
        if ($post->status !== 'published' &&
            (!auth()->check() || auth()->id() !== $post->user_id)) {
            abort(404);
        }

        $post->load([
            'user:id,name,avatar,bio',
            'categories:id,name,slug,color',
            'approvedComments' => function ($query) {
                $query->parentComments()
                      ->with(['user:id,name,avatar', 'approvedReplies.user:id,name,avatar'])
                      ->latest();
            },
        ]);

        $post->incrementViews();

        $relatedPosts = Post::published()
            ->whereHas('categories', function ($query) use ($post) {
                $query->whereIn('categories.id', $post->categories->pluck('id'));
            })
            ->where('id', '!=', $post->id)
            ->with(['user:id,name', 'categories:id,name,slug'])
            ->limit(3)
            ->get();

        return Inertia::render('Posts/Show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Post::class);

        $categories = Category::all();

        return Inertia::render('Posts/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $validated = $request->validated();

        if ($request->hasFile('featured_image')) {
            $paths = $this->imageService->uploadPostImage($request->file('featured_image'));
            $validated['featured_image'] = $paths['original'];
            $validated['featured_image_thumbnail'] = $paths['thumbnail'];
        }

        $validated['user_id'] = auth()->id();

        if ($validated['status'] === 'published' && !isset($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        $post = Post::create($validated);

        if (isset($validated['categories'])) {
            $post->categories()->sync($validated['categories']);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post created successfully!');
    }

    public function edit(Post $post): Response
    {
        Gate::authorize('update', $post);

        $categories = Category::all();
        $post->load('categories:id');

        return Inertia::render('Posts/Edit', [
            'post' => $post,
            'categories' => $categories,
            'selectedCategories' => $post->categories->pluck('id'),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $validated = $request->validated();

        if ($request->hasFile('featured_image')) {
            $this->imageService->deletePostImage($post->featured_image);
            $this->imageService->deletePostImage($post->featured_image_thumbnail);

            $paths = $this->imageService->uploadPostImage($request->file('featured_image'));
            $validated['featured_image'] = $paths['original'];
            $validated['featured_image_thumbnail'] = $paths['thumbnail'];
        }

        if ($validated['status'] === 'published' && !$post->published_at) {
            $validated['published_at'] = now();
        }

        $post->update($validated);

        if (isset($validated['categories'])) {
            $post->categories()->sync($validated['categories']);
        }

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $this->imageService->deletePostImage($post->featured_image);
        $this->imageService->deletePostImage($post->featured_image_thumbnail);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post deleted successfully!');
    }
}

