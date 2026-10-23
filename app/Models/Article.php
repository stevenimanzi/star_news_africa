<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;
    
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'subscribers_notified_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function ($article) {
            \Illuminate\Support\Facades\Cache::forget('home_hero_article_id');
            \Illuminate\Support\Facades\Cache::forget('trending_article_ids_5');
            \Illuminate\Support\Facades\Cache::forget('breaking_news_ticker_id');
            try {
                \App\Services\SeoPingService::pingArticle($article);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('SEO ping error on save: ' . $e->getMessage());
            }
        });

        static::deleted(function ($article) {
            \Illuminate\Support\Facades\Cache::forget('home_hero_article_id');
            \Illuminate\Support\Facades\Cache::forget('trending_article_ids_5');
            \Illuminate\Support\Facades\Cache::forget('breaking_news_ticker_id');
            try {
                \App\Services\SeoPingService::clearSeoCaches($article);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('SEO cache clear error on delete: ' . $e->getMessage());
            }
        });
    }

    public function bookmarkedByUsers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function images()
    {
        return $this->hasMany(ArticleImage::class)->orderBy('sort_order');
    }
    
    public function getReadingTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->content));
        $minutes = ceil($wordCount / 200);
        return max(1, $minutes);
    }

    public function getPublishedRwandaTimeAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->copy()->timezone('Africa/Kigali')->format('d/m/Y H:i') : '';
    }

    public function getPublishedRwandaDateAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->copy()->timezone('Africa/Kigali')->format('d/m/Y') : '';
    }

    public function getPublishedRwandaHourAttribute(): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->copy()->timezone('Africa/Kigali')->format('H:i') : '';
    }

    public function formatRwandaTime(string $format = 'd/m/Y H:i'): string
    {
        $dt = $this->published_at ?? $this->created_at;
        return $dt ? $dt->copy()->timezone('Africa/Kigali')->format($format) : '';
    }
}
