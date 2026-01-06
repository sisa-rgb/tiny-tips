<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Comment;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;



class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'featured_image_thumbnail',
        'status',
        'is_featured',
        'published_at',
    ];

    protected $appends = [
        'featured_image_url',
        'thumbnail_url',
        'reading_time',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            if (empty($post->excerpt) && !empty($post->content)) {
                $post->excerpt = Str::limit(strip_tags($post->content), 200);
            }
        });

        static::updating(function ($post) {
            if ($post->isDirty('title') && !$post->isDirty('slug')) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('content', 'LIKE', "%{$search}%")
              ->orWhereHas('user', function ($q) use ($search) {
                  $q->where('name', 'LIKE', "%{$search}%");
              });
        });
    }

    /*public function getFeaturedImageUrlAttribute(): ?string
    {
        if (!$this->featured_image) {
            return null;
        }

        // If the path starts with 'images/', it's in public directory
        if (str_starts_with($this->featured_image, 'images/')) {
            return asset($this->featured_image);
        }

        // Otherwise, it's in storage
        return asset('storage/' . $this->featured_image);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->featured_image_thumbnail) {
            return $this->featured_image_url;
        }

        // If the path starts with 'images/', it's in public directory
        if (str_starts_with($this->featured_image_thumbnail, 'images/')) {
            return asset($this->featured_image_thumbnail);
        }

        // Otherwise, it's in storage
        return asset('storage/' . $this->featured_image_thumbnail);
    }*/

        public function getFeaturedImageUrlAttribute(): ?string
{
    if (!$this->featured_image) {
        return null;
    }

    // If it’s a static asset in public/images, use asset()
    if (str_starts_with($this->featured_image, 'images/')) {
        return asset($this->featured_image);
    }

    // Otherwise, it’s a storage upload
    return Storage::url($this->featured_image);
}

public function getThumbnailUrlAttribute(): ?string
{
    if (!$this->featured_image_thumbnail) {
        return $this->featured_image_url;
    }

    if (str_starts_with($this->featured_image_thumbnail, 'images/')) {
        return asset($this->featured_image_thumbnail);
    }

    return Storage::url($this->featured_image_thumbnail);
}


    public function getReadingTimeAttribute(): int
    {
        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200));
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function publish(): void
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);
    }
}


