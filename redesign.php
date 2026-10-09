<?php
// 1. Remove trending-num from widget in views
$files = ['welcome.blade.php', 'category.blade.php', 'article.blade.php'];
foreach ($files as $file) {
    $path = "resources/views/" . $file;
    if (file_exists($path)) {
        $content = file_get_contents($path);
        // Regex to match the div with class trending-num
        $content = preg_replace('/<div class="trending-num[^>]*>.*?<\/div>\s*/s', '', $content);
        file_put_contents($path, $content);
    }
}

// 2. Redesign top-bar-right in layout.blade.php
$layoutPath = "resources/views/components/layout.blade.php";
if (file_exists($layoutPath)) {
    $content = file_get_contents($layoutPath);
    
    // Find the top-bar-right div and replace it
    $pattern = '/<div class="top-bar-right d-flex align-items-center gap-2 h-100">.*?@auth/s';
    
    $replacement = '<div class="top-bar-right d-flex align-items-center gap-3 h-100 text-light" style="font-size: 0.85rem; font-weight: 500;">
        <span class="d-none d-lg-flex align-items-center" title="Iteganyagihe"><i class="fa fa-cloud-sun text-warning me-2" style="font-size: 1rem;"></i> Kigali, 24°C</span>
        <span class="top-bar-divider d-none d-lg-block"></span>
        <span class="d-none d-md-flex align-items-center" title="Ivunjisha"><i class="fa fa-chart-line text-success me-2"></i> USD 1 = 1,350 RWF</span>
        <span class="top-bar-divider d-none d-md-block"></span>
        <a href="{{ route(\'frontend.advertise\') }}" class="text-white text-decoration-none hover-opacity d-none d-sm-flex"><i class="fa fa-bullhorn me-1"></i> Iyamamaze</a>
        <span class="top-bar-divider d-none d-sm-block"></span>
        <a href="{{ route(\'frontend.contact\') }}" class="text-white text-decoration-none hover-opacity"><i class="fa fa-envelope me-1"></i> Twandikire</a>

        @auth';
        
    $content = preg_replace($pattern, $replacement, $content);
    file_put_contents($layoutPath, $content);
}

echo "Replaced";
