@extends('layouts.app')

@section('title', 'Parenting Tips Blog')

@section('content')

```
<div class="row">
    <!-- Main Posts Section -->
    <div class="col-md-8">

        <h2 class="mb-4">Latest Parenting Tips</h2>

        @foreach ($posts as $post)
            <div class="card mb-4">
                @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="Post Image">
                @endif

                <div class="card-body">
                    <h3 class="h5">{{ $post->title }}</h3>
                    <p>{{ Str::limit(strip_tags($post->content), 150) }}</p>

                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary btn-sm">
                        Read More
                    </a>
                </div>
            </div>
        @endforeach

        <!-- Pagination -->
        <div>
            {{ $posts->links() }}
        </div>
    </div>

    <!-- Sidebar (Categories) -->
    <div class="col-md-4">
        <h4 class="mb-3">Categories</h4>

        <ul class="list-group">
            @foreach ($categories as $category)
                <li class="list-group-item">
                    <a href="{{ route('categories.show', $category->id) }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>
```

@endsection
