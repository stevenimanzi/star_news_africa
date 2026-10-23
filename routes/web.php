<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\FeedController;

// World-Class XML Sitemaps & RSS Feeds (Google Search, Google News & Google Discover)
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/news-sitemap.xml', [SitemapController::class, 'newsSitemap'])->name('sitemap.news');
Route::get('/sitemap-index.xml', [SitemapController::class, 'sitemapIndex'])->name('sitemap.index');
Route::get('/sitemap_index.xml', [SitemapController::class, 'sitemapIndex']);
Route::get('/star982c7a14e9f34086b24df18b95ce.txt', function () {
    return response('star982c7a14e9f34086b24df18b95ce', 200, ['Content-Type' => 'text/plain; charset=utf-8']);
});
Route::get('/feed', [FeedController::class, 'feed'])->name('feed');
Route::get('/feed.xml', [FeedController::class, 'feed']);
Route::get('/rss', [FeedController::class, 'feed'])->name('rss');
Route::get('/rss.xml', [FeedController::class, 'feed']);
Route::get('/category/{slug}/feed', [FeedController::class, 'feed'])->name('feed.category');

Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/category/{slug}', [FrontendController::class, 'category'])->name('frontend.category');
Route::get('/article/{slug}', [FrontendController::class, 'article'])->name('frontend.article');
Route::get('/author/{id}', [FrontendController::class, 'author'])->name('frontend.author');

// Global site search (Rate limited against scraping/DDoS)
Route::get('/search', [FrontendController::class, 'search'])->middleware('throttle:60,1')->name('frontend.search');
Route::get('/search/ajax', [FrontendController::class, 'ajaxSearch'])->middleware('throttle:60,1')->name('frontend.search.ajax');

// Real-time live currency rates
Route::get('/api/currency-rates', [FrontendController::class, 'currencyRates'])->middleware('throttle:60,1')->name('frontend.currency-rates');

// Interactions
Route::post('/subscribe', [\App\Http\Controllers\NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('frontend.subscribe');
Route::get('/newsletter/unsubscribe', [\App\Http\Controllers\NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');
Route::middleware('auth')->group(function () {
    Route::post('/article/{id}/like', [FrontendController::class, 'like'])->middleware('throttle:30,1')->name('frontend.like');
    Route::post('/article/{id}/comment', [FrontendController::class, 'comment'])->middleware('throttle:6,1')->name('frontend.comment');
});

// Reader auth & OTP Password Reset
use App\Http\Controllers\ReaderAuthController;
Route::post('/reader/register', [ReaderAuthController::class, 'register'])->middleware('throttle:5,1')->name('reader.register');
Route::post('/reader/login', [ReaderAuthController::class, 'login'])->middleware('throttle:5,1')->name('reader.login');
Route::post('/reader/logout', [ReaderAuthController::class, 'logout'])->name('reader.logout');
Route::post('/reader/forgot-password', [ReaderAuthController::class, 'sendResetOtp'])->middleware('throttle:5,1')->name('reader.forgot-password');
Route::post('/reader/verify-otp', [ReaderAuthController::class, 'verifyResetOtp'])->middleware('throttle:10,1')->name('reader.verify-otp');
Route::post('/reader/reset-password', [ReaderAuthController::class, 'resetPasswordWithOtp'])->middleware('throttle:5,1')->name('reader.reset-password');

// Standalone Password Reset Routes (web form)
Route::get('/forgot-password', [ReaderAuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [ReaderAuthController::class, 'sendResetOtp'])->middleware('throttle:5,1')->name('password.email');
Route::post('/verify-otp', [ReaderAuthController::class, 'verifyResetOtp'])->middleware('throttle:10,1')->name('password.verify-otp');
Route::post('/reset-password', [ReaderAuthController::class, 'resetPasswordWithOtp'])->middleware('throttle:5,1')->name('password.update');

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
Route::post('/advertise', [FrontendController::class, 'submitAdRequest'])->middleware('throttle:5,1')->name('frontend.advertise.submit');

Route::get('/locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'fr', 'sw'])) {
        session()->put('locale', $lang);
    }
    return back();
})->name('locale.switch');

use App\Http\Controllers\AuthController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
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

// Direct public storage fallback route for images, videos & media (Secured against directory traversal)
Route::get('/storage/{path}', function ($path) {
    $basePath = realpath(storage_path('app/public'));
    $filePath = realpath(storage_path('app/public/' . $path));

    if (!$basePath || !$filePath || !str_starts_with($filePath, $basePath . DIRECTORY_SEPARATOR) || !file_exists($filePath) || is_dir($filePath)) {
        abort(404);
    }

    return response()->file($filePath, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*');

