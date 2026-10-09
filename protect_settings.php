<?php
$path = "routes/web.php";
$content = file_get_contents($path);

// First remove it from current position
$content = preg_replace("/Route::get\('\/settings'.*?;\n/s", "", $content);
$content = preg_replace("/Route::post\('\/settings'.*?;\n/s", "", $content);

// Then add it inside IsPlatformAdmin group
$search = "Route::resource('ads', App\Http\Controllers\Admin\AdController::class);";
$replace = $search . "\n        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');\n        Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');";
$content = str_replace($search, $replace, $content);

file_put_contents($path, $content);
echo "Replaced";
