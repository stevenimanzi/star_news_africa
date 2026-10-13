<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use App\Models\Category;
use App\Models\Article;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        if (!app()->environment('local')) {
            URL::forceScheme('https');
            URL::forceRootUrl(config('app.url', 'https://starnewsafrica.com'));
        }

        // Fast in-memory request memoization: queries run exactly ONCE per HTTP request across all sub-views
        View::composer('*', function ($view) {
            static $navCategories = null;
            static $breakingNews = null;

            if ($navCategories === null) {
                $navCategories = Category::orderBy('sort_order')->get();
            }

            if ($breakingNews === null) {
                $breakingNews = Article::where('is_breaking', true)
                    ->where('status', 'published')
                    ->latest('published_at')
                    ->first(['id', 'title', 'slug', 'published_at']);
            }

            $view->with('navCategories', $navCategories);
            $view->with('breakingNews', $breakingNews);
        });
    }
}
