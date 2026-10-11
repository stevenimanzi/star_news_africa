<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

use App\Http\Controllers\FrontendController;


Route::get('/sitemap.xml', function () {
    $articles = \App\Models\Article::where('status', 'published')->latest()->take(500)->get();
    $categories = \App\Models\Category::all();
    
    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    
    $xml .= '<url><loc>https://starnewsafrica.com</loc><changefreq>always</changefreq><priority>1.0</priority></url>';
    $xml .= '<url><loc>https://starnewsafrica.com/advertise</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
    $xml .= '<url><loc>https://starnewsafrica.com/contact</loc><changefreq>monthly</changefreq><priority>0.5</priority></url>';
    
    foreach ($categories as $cat) {
        $xml .= '<url><loc>https://starnewsafrica.com/category/' . $cat->slug . '</loc><changefreq>daily</changefreq><priority>0.8</priority></url>';
    }
    
    foreach ($articles as $article) {
        $xml .= '<url><loc>https://starnewsafrica.com/article/' . $article->slug . '</loc><lastmod>' . $article->updated_at->tz('UTC')->toAtomString() . '</lastmod><changefreq>weekly</changefreq><priority>0.9</priority></url>';
    }
    
    $xml .= '</urlset>';
    
    return response($xml, 200)->header('Content-Type', 'text/xml');
});

Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/category/{slug}', [FrontendController::class, 'category'])->name('frontend.category');
Route::get('/article/{slug}', [FrontendController::class, 'article'])->name('frontend.article');
Route::get('/author/{id}', [FrontendController::class, 'author'])->name('frontend.author');

// Global site search
Route::get('/search', [FrontendController::class, 'search'])->name('frontend.search');
Route::get('/search/ajax', [FrontendController::class, 'ajaxSearch'])->name('frontend.search.ajax');

// Real-time live currency rates
Route::get('/api/currency-rates', [FrontendController::class, 'currencyRates'])->name('frontend.currency-rates');

// Interactions
Route::post('/subscribe', [\App\Http\Controllers\NewsletterController::class, 'store'])->name('frontend.subscribe');
Route::middleware('auth')->group(function () {
    Route::post('/article/{id}/like', [FrontendController::class, 'like'])->name('frontend.like');
    Route::post('/article/{id}/comment', [FrontendController::class, 'comment'])->name('frontend.comment');
});

// Reader auth (AJAX)
use App\Http\Controllers\ReaderAuthController;
Route::post('/reader/register', [ReaderAuthController::class, 'register'])->name('reader.register');
Route::post('/reader/login', [ReaderAuthController::class, 'login'])->name('reader.login');
Route::post('/reader/logout', [ReaderAuthController::class, 'logout'])->name('reader.logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\FrontendController::class, 'profile'])->name('frontend.profile');
    Route::post('/profile', [\App\Http\Controllers\FrontendController::class, 'updateProfile'])->name('frontend.profile.update');
});


// Saved articles - open to guests too, tracked via a browser cookie

// Static Pages
Route::view('/about', 'pages.about')->name('frontend.about');
Route::view('/contact', 'pages.contact')->name('frontend.contact');
Route::view('/privacy', 'pages.privacy')->name('frontend.privacy');
Route::view('/terms', 'pages.terms')->name('frontend.terms');

// Advertise Page
Route::get('/advertise', [FrontendController::class, 'advertise'])->name('frontend.advertise');
Route::post('/advertise', [FrontendController::class, 'submitAdRequest'])->name('frontend.advertise.submit');

Route::get('/locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'fr', 'sw'])) {
        session()->put('locale', $lang);
    }
    return back();
})->name('locale.switch');

use App\Http\Controllers\AuthController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\AdminController;

// Protected Admin routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/realtime', [AdminController::class, 'realtimeStats'])->name('dashboard.realtime');
    
    // Global Search
    Route::get('/search', [AdminController::class, 'search'])->name('search');
    Route::get('/search/ajax', [AdminController::class, 'ajaxSearch'])->name('search.ajax');
    
    // Notifications
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifications/mark-read', [AdminController::class, 'markNotificationsRead'])->name('notifications.mark-read');
    
    Route::post('articles/bulk-delete', [App\Http\Controllers\Admin\ArticleController::class, 'bulkDestroy'])->name('articles.bulk-destroy');
    Route::post('articles/upload-editor-image', [App\Http\Controllers\Admin\ArticleController::class, 'uploadEditorImage'])->name('articles.upload-editor-image');
    Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class);
    
    Route::post('comments/bulk-delete', [App\Http\Controllers\Admin\CommentController::class, 'bulkDestroy'])->name('comments.bulk-destroy');
    Route::resource('comments', App\Http\Controllers\Admin\CommentController::class);

    // Platform Admin Only Routes
    // Chief Editor (Admin) & Platform Admin Routes
    Route::middleware([\App\Http\Middleware\IsAdmin::class])->group(function () {
        Route::post('articles/{article}/approve', [App\Http\Controllers\Admin\ArticleController::class, 'approve'])->name('articles.approve');
        Route::post('articles/{article}/reject', [App\Http\Controllers\Admin\ArticleController::class, 'reject'])->name('articles.reject');

        Route::post('users/bulk-delete', [App\Http\Controllers\Admin\UserController::class, 'bulkDestroy'])->name('users.bulk-destroy');
        Route::resource('users', App\Http\Controllers\Admin\UserController::class);

        Route::get('/subscribers', [AdminController::class, 'subscribers'])->name('subscribers');
    });

    // Super Admin (Platform Admin) Only Routes
    Route::middleware([\App\Http\Middleware\IsPlatformAdmin::class])->group(function () {
        Route::post('categories/bulk-delete', [App\Http\Controllers\Admin\CategoryController::class, 'bulkDestroy'])->name('categories.bulk-destroy');
        Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
        Route::post('ads/bulk-delete', [App\Http\Controllers\Admin\AdController::class, 'bulkDestroy'])->name('ads.bulk-destroy');
        Route::resource('ads', App\Http\Controllers\Admin\AdController::class);
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    });
});

// Direct public storage fallback route for images, videos & media
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*');

