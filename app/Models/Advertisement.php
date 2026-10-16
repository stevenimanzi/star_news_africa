<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Advertisement extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::saved(function ($ad) {
            Cache::forget('active_ads_' . $ad->position);
            Cache::forget('active_ad_ids_' . $ad->position);
            if ($ad->isDirty('position') || $ad->wasChanged('position')) {
                Cache::forget('active_ads_' . $ad->getOriginal('position'));
                Cache::forget('active_ad_ids_' . $ad->getOriginal('position'));
            }
        });

        static::deleted(function ($ad) {
            Cache::forget('active_ads_' . $ad->position);
            Cache::forget('active_ad_ids_' . $ad->position);
        });
    }
}
