<?php
// app/Models/BlogPost.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogPost extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'featured_image',
        'author_id',
        'category_id',
        'status',
        'views_count',
        'likes_count',
        'comments_count',
        'shares_count',
        'seo_title',
        'meta_description',
        'schema',
        'reading_time',
        'seo_score',
        'scheduled_at',    // Make sure this is here
        'published_at',    // Make sure this is here
        'is_featured',
        'allow_comments',
        'social_shares'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',   // Make sure this is here
        'published_at' => 'datetime',   // Make sure this is here
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
        'social_shares' => 'array',
        'schema' => 'array',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'comments_count' => 'integer',
        'shares_count' => 'integer',
        'reading_time' => 'integer',
        'seo_score' => 'integer',
    ];
    
    // Add this method to check if dates are being set properly
    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            // \Log::info('BlogPost creating with data:', $model->getAttributes());
        });
        
        static::created(function ($model) {
            // \Log::info('BlogPost created with data:', $model->getAttributes());
        });
    }

    // Relationships
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category()
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(BlogTag::class, 'blog_post_tags', 'blog_post_id', 'blog_tag_id');
    }

    public function comments()
    {
        return $this->hasMany(BlogComment::class);
    }

    public function approvedComments()
    {
        return $this->hasMany(BlogComment::class)->where('status', 'approved');
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('status', 'published')->whereNotNull('published_at');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled')->whereNotNull('scheduled_at');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function scopePopular($query)
    {
        return $query->orderBy('views_count', 'desc');
    }

    // Mutators
    public function setTitleAttribute($value)
    {
        $this->attributes['title'] = $value;
        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value);
        }
        if (empty($this->attributes['seo_title'])) {
            $this->attributes['seo_title'] = $value;
        }
    }

    public function setContentAttribute($value)
    {
        $this->attributes['content'] = $value;
        if (empty($this->attributes['reading_time'])) {
            $this->attributes['reading_time'] = $this->calculateReadingTime($value);
        }
    }

    // Accessors
    public function getExcerptAttribute($value)
    {
        return $value ?: Str::limit(strip_tags($this->content), 160);
    }

    public function getReadingTimeTextAttribute()
    {
        return $this->reading_time . ' min read';
    }

    public function getPublishedDateAttribute()
    {
        return $this->published_at ? $this->published_at->format('M j, Y') : null;
    }

    public function getTimeAgoAttribute()
    {
        return $this->published_at ? $this->published_at->diffForHumans() : null;
    }

    public function getFeaturedImageUrlAttribute()
    {
        return $this->featured_image ? asset('public/' . $this->featured_image) : asset('images/default-blog.jpg');
    }


    /**
     * Post content for display. Internal links that point to a blog post which is
     * not published yet (e.g. scheduled) are shown as plain text, so readers never
     * hit a 404. They become clickable automatically once that post goes live.
     */
    public function getRenderedContentAttribute(): string
    {
        $html = (string) $this->content;
        if ($html === '' || stripos($html, '<a') === false) {
            return $html;
        }

        $pattern = '~<a\s[^>]*href=["\'](?:https?://(?:www\.)?' . preg_quote(request()->getHost() ?: 'localhost', '~')
            . ')?/([a-z0-9][a-z0-9-]*)/?(?:#[^"\']*)?["\'][^>]*>(.*?)</a>~is';
        $pattern = str_replace('(?:www\\.)?www\\.', '(?:www\\.)?', $pattern);

        if (!preg_match_all($pattern, $html, $m)) {
            return $html;
        }

        $hidden = static::query()
            ->whereIn('slug', array_unique($m[1]))
            ->where(function ($q) {
                $q->where('status', '!=', 'published')->orWhereNull('published_at');
            })
            ->pluck('slug')
            ->flip();

        if ($hidden->isEmpty()) {
            return $html;
        }

        return preg_replace_callback($pattern, function ($a) use ($hidden) {
            return isset($hidden[$a[1]]) ? $a[2] : $a[0];
        }, $html);
    }

    // Methods
    public function publish()
    {
        $this->update([
            'status' => 'published',
            'published_at' => now()
        ]);
        
        $this->category->updatePostsCount();
    }

    public function incrementViews()
    {
        $this->increment('views_count');
        $this->category->incrementViewsCount();
    }

    public function updateCommentsCount()
    {
        $this->update([
            'comments_count' => $this->approvedComments()->count()
        ]);
    }

    private function calculateReadingTime($content)
    {
        $wordCount = str_word_count(strip_tags($content));
        return max(1, ceil($wordCount / 200)); // 200 words per minute
    }

    public function calculateSeoScore()
    {
        $score = 0;
        
        // Title length (50-60 chars)
        if (strlen($this->seo_title) >= 50 && strlen($this->seo_title) <= 60) {
            $score += 20;
        }
        
        // Meta description (150-160 chars)
        if (strlen($this->meta_description) >= 150 && strlen($this->meta_description) <= 160) {
            $score += 20;
        }
        
        // Has featured image
        if ($this->featured_image) {
            $score += 15;
        }
        
        // Has excerpt
        if ($this->excerpt) {
            $score += 10;
        }
        
        // Has tags
        if ($this->tags()->count() > 0) {
            $score += 15;
        }
        
        // Content length (min 300 words)
        if (str_word_count(strip_tags($this->content)) >= 300) {
            $score += 20;
        }
        
        $this->update(['seo_score' => $score]);
        return $score;
    }

        public function syncTags($tags)
    {
        $tagIds = [];
        
        foreach ($tags as $tagName) {
            $tag = BlogTag::firstOrCreate(['name' => trim($tagName)]);
            $tagIds[] = $tag->id;
        }
        
        $this->tags()->sync($tagIds);
    }
}