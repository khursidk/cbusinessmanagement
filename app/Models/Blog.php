<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Blog extends Model
{
     use HasFactory;

    protected $fillable = [
        'title', 'slug', 'thumbnail', 'category',
        'excerpt', 'content', 'status',
        'meta_title', 'meta_description',
        'user_id', 'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    // Auto-generate slug from title
    public static function generateSlug(string $title): string
    {
        $slug = Str::slug($title);
        $count = static::where('slug', 'LIKE', "{$slug}%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    // Scope: only published
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    // Relationship: author
    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Thumbnail URL helper
    public function getThumbnailUrlAttribute(): string
    {
        return $this->thumbnail
            ? asset('storage/' . $this->thumbnail)
            : asset('assets/img/default-blog.jpg');
    }
}
