<?php
$path = "resources/views/admin/dashboard.blade.php";
$content = file_get_contents($path);

$search = '@if($isAdmin)
                <div>
                    <div class="kpi-title text-truncate">New Ad Requests <i class="fa fa-bullhorn text-dark"></i></div>
                    <div class="kpi-value">
                        <span id="kpi-ads">{{ number_format($activeAdRequests) }}</span>
                        @if($activeAdRequests > 0)
                            <span class="kpi-change text-success-custom ms-2" id="kpi-ads-status">Pending</span>
                        @endif
                    </div>
                </div>
                <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <span>Staff count: <strong>{{ $totalUsers }}</strong></span>
                    <a href="{{ route(\'admin.ads.index\') }}" class="text-decoration-none">Manage &rarr;</a>
                </div>
            @else';

$replace = '@if(auth()->user()->role === \'platform_admin\')
                <div>
                    <div class="kpi-title text-truncate">New Ad Requests <i class="fa fa-bullhorn text-dark"></i></div>
                    <div class="kpi-value">
                        <span id="kpi-ads">{{ number_format($activeAdRequests) }}</span>
                        @if($activeAdRequests > 0)
                            <span class="kpi-change text-success-custom ms-2" id="kpi-ads-status">Pending</span>
                        @endif
                    </div>
                </div>
                <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <span>Staff count: <strong>{{ $totalUsers }}</strong></span>
                    <a href="{{ route(\'admin.ads.index\') }}" class="text-decoration-none">Manage &rarr;</a>
                </div>
            @elseif($isAdmin)
                <div>
                    <div class="kpi-title text-truncate">Platform Staff <i class="fa fa-users text-dark"></i></div>
                    <div class="kpi-value">
                        <span>{{ number_format($totalUsers) }}</span>
                    </div>
                </div>
                <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                    <span>Manage roles & authors</span>
                </div>
            @else';

$content = str_replace($search, $replace, $content);
file_put_contents($path, $content);
echo "Replaced";
