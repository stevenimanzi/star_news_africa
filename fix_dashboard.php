<?php
$path = "resources/views/admin/dashboard.blade.php";
$content = file_get_contents($path);

// Wrap Ad requests in platform admin check
$content = preg_replace('/(<div class="col-xl-3 col-lg-6 col-12 kpi-card-col">\s*<div class="kpi-card shadow-sm h-100".*?kpi-ads.*?<\/div>\s*<\/div>\s*<\/div>)/s', 
"@if(auth()->user()->role === 'platform_admin')\n$1\n@endif", $content);

file_put_contents($path, $content);
echo "Replaced";
