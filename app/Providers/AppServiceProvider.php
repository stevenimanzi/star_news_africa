<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use App\Models\Category;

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

        View::composer('*', function ($view) {
            $navCategories = Category::orderBy('sort_order')->get();
            $view->with('navCategories', $navCategories);
        });
    }
}
