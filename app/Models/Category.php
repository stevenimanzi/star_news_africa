<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $guarded = [];

    public function articles(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Article::class);
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('nav_categories'));
        static::deleted(fn () => Cache::forget('nav_categories'));
    }
}
