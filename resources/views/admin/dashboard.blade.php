@extends('admin.layout')

@section('title', $isAdmin ? 'Platform Dashboard (Chief Editor)' : 'Journalist Desk')

@section('styles')
<style>
    /* KPI Cards */
    .kpi-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid var(--border-color);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .kpi-title {
        color: var(--text-dark);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .kpi-title i {
        color: #94a3b8;
        font-size: 15px;
    }
    .kpi-value {
        font-size: 26px;
        font-weight: 800;
        color: var(--text-dark);
        display: flex;
        align-items: baseline;
    }
    .kpi-sub {
        font-size: 12px;
        font-weight: 500;
        color: var(--text-muted);
        margin-top: 6px;
    }
    .kpi-change {
        font-size: 12px;
        font-weight: 700;
        margin-left: 8px;
    }
    .text-success-custom { color: #16a34a; }
    .text-danger-custom { color: #dc2626; }
    .text-warning-custom { color: #d97706; }

    /* Main Chart Area */
    .chart-panel {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        border: 1px solid var(--border-color);
        margin-top: 24px;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }
    .chart-legend {
        display: flex;
        gap: 20px;
        font-size: 13px;
        color: var(--text-muted);
        font-weight: 500;
    }
    .legend-item::before {
        content: '';
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 6px;
    }
    .legend-views::before { background-color: #22c55e; }
    .legend-articles::before { background-color: #1a56db; }

    /* Geo Panels */
    .geo-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        padding: 20px;
        height: 100%;
    }
    .geo-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
    }
    .geo-title {
        font-size: 15px;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0;
    }
    .geo-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 20px;
        background: #f1f5f9;
        color: #475569;
    }
    .country-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px dashed #f1f5f9;
    }
    .country-row:last-child {
        border-bottom: none;
    }
    .country-flag-img {
        width: 24px;
        height: 16px;
        object-fit: cover;
        border-radius: 2px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.15);
        margin-right: 8px;
        vertical-align: middle;
        display: inline-block;
        border: 1px solid rgba(0,0,0,0.1);
        background: #f8fafc;
        flex-shrink: 0;
    }
    .country-flag-sm {
        width: 18px;
        height: 12px;
        object-fit: cover;
        border-radius: 2px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.12);
        margin-right: 6px;
        vertical-align: middle;
        display: inline-block;
        border: 1px solid rgba(0,0,0,0.1);
        background: #f8fafc;
        flex-shrink: 0;
    }
    .progress-compact {
        height: 6px;
        border-radius: 3px;
        background-color: #f1f5f9;
        margin-top: 4px;
        overflow: hidden;
    }

    /* Mobile Responsiveness for Cards & Panels */
    @media (max-width: 575.98px) {
        .kpi-card {
            padding: 12px 10px !important;
            border-radius: 10px !important;
            min-height: 100px;
        }
        .kpi-title {
            font-size: 11px !important;
            margin-bottom: 3px !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .kpi-title i {
            font-size: 12px !important;
        }
        .kpi-value {
            font-size: 20px !important;
            margin-bottom: 2px !important;
        }
        .kpi-sub {
            font-size: 10px !important;
            margin-top: 3px !important;
            line-height: 1.2;
        }
        .kpi-sub a {
            font-size: 10px !important;
        }
        .geo-card {
            padding: 14px 12px !important;
            border-radius: 10px !important;
        }
        .geo-title {
            font-size: 13.5px !important;
        }
        .chart-panel {
            padding: 14px 12px !important;
            border-radius: 10px !important;
        }
        .chart-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 10px;
        }
    }
</style>
@endsection

@section('content')

{{-- Chief Editor Pending Approval Alert --}}
@if($isAdmin && $pendingArticles > 0)
<div class="alert alert-warning mb-3 d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3 p-3 border-0 shadow-sm" style="border-radius: 10px; background-color: #fef3c7; border-left: 4px solid #f59e0b !important;">
    <div class="d-flex align-items-center">
        <i class="fa fa-bell text-warning fs-4 me-3"></i>
        <div>
            <h6 class="fw-bold mb-1 text-dark">Chief Editor Review Required</h6>
            <span class="text-muted small">There are <strong>{{ $pendingArticles }}</strong> journalist {{ $pendingArticles === 1 ? 'article' : 'articles' }} submitted and waiting for your approval before publishing live.</span>
        </div>
    </div>
    <a href="{{ route('admin.articles.index', ['status' => 'pending']) }}" class="btn btn-warning btn-sm fw-bold px-3 text-nowrap">
        <i class="fa fa-check-circle me-1"></i> Review & Approve Articles
    </a>
</div>
@endif

<!-- Real Data KPI Cards: Exactly 2 cards per row on mobile screens -->
<div class="row g-2 g-md-3">
    <!-- Real Views -->
    <div class="col-6 col-lg-4 col-xl">
        <div class="kpi-card shadow-sm">
            <div>
                <div class="kpi-title text-truncate">{{ $isAdmin ? 'Real Platform Views' : 'My Article Views' }} <i class="fa fa-chart-line text-dark"></i></div>
                <div class="kpi-value text-dark" id="kpi-views">
                    {{ number_format($totalViews) }}
                </div>
            </div>
            <div class="kpi-sub d-flex align-items-center justify-content-between flex-wrap gap-1">
                <span><i class="fa fa-users me-1 text-dark"></i> Unique: <strong id="kpi-unique">{{ number_format($uniqueVisitors) }}</strong></span>
                <span class="badge bg-light text-dark border d-none d-sm-inline-block" style="font-size: 10px;">Live Data</span>
            </div>
        </div>
    </div>

    <!-- Total Articles -->
    <div class="col-6 col-lg-4 col-xl">
        <div class="kpi-card shadow-sm">
            <div>
                <div class="kpi-title text-truncate">{{ $isAdmin ? 'Total Articles' : 'My Total Articles' }} <i class="fa fa-newspaper text-dark"></i></div>
                <div class="kpi-value" id="kpi-articles">
                    {{ number_format($totalArticles) }}
                </div>
            </div>
            <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                <span>Published: <strong>{{ number_format($totalArticles - $pendingArticles) }}</strong></span>
                <a href="{{ route('admin.articles.index') }}" class="text-decoration-none">Manage &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Pending Articles -->
    <div class="col-6 col-lg-4 col-xl">
        <div class="kpi-card shadow-sm">
            <div>
                <div class="kpi-title text-truncate">{{ $isAdmin ? 'Pending Approval' : 'Awaiting Approval' }} <i class="fa fa-hourglass-half text-dark"></i></div>
                <div class="kpi-value text-dark">
                    <span id="kpi-pending-articles">{{ number_format($pendingArticles) }}</span>
                    @if($pendingArticles > 0)
                        <span class="kpi-change text-warning-custom d-none d-sm-inline">Review</span>
                    @else
                        <span class="kpi-change text-success-custom d-none d-sm-inline">Cleared</span>
                    @endif
                </div>
            </div>
            <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                <span class="text-truncate">Chief Queue</span>
                <a href="{{ route('admin.articles.index', ['status' => 'pending']) }}" class="text-decoration-none">View &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Pending Comments -->
    <div class="col-6 col-lg-4 col-xl">
        <div class="kpi-card shadow-sm">
            <div>
                <div class="kpi-title text-truncate">{{ $isAdmin ? 'Pending Comments' : 'My Comments' }} <i class="fa fa-comments text-dark"></i></div>
                <div class="kpi-value">
                    <span id="kpi-comments">{{ number_format($pendingComments) }}</span>
                    @if($pendingComments > 0)
                        <span class="kpi-change text-danger-custom d-none d-sm-inline" id="kpi-comments-status">Action</span>
                    @else
                        <span class="kpi-change text-success-custom d-none d-sm-inline" id="kpi-comments-status">Clear</span>
                    @endif
                </div>
            </div>
            <div class="kpi-sub d-flex justify-content-between align-items-center flex-wrap gap-1">
                <span class="text-truncate">Comments</span>
                <a href="{{ route('admin.comments.index') }}" class="text-decoration-none">Moderate &rarr;</a>
            </div>
        </div>
    </div>

    <!-- System Users / Ads -->
    <div class="col-12 col-sm-6 col-lg-4 col-xl">
        <div class="kpi-card shadow-sm">
            @if(auth()->user()->role === 'platform_admin')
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
                    <a href="{{ route('admin.ads.index') }}" class="text-decoration-none">Manage &rarr;</a>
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
            @else
                <div>
                    <div class="kpi-title text-truncate">Journalist Role <i class="fa fa-user-check text-dark"></i></div>
                    <div class="kpi-value fs-5 text-dark">
                        {{ auth()->user()->name }}
                    </div>
                </div>
                <div class="kpi-sub text-muted">
                    <span>Strict isolated workspace</span>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Audience Geography & Real Visitor Locations Section -->
<div class="row g-3 g-md-4 mt-2">
    <!-- Top Countries -->
    <div class="col-12 col-lg-6 col-xl-4">
        <div class="geo-card shadow-sm">
            <div class="geo-header">
                <div>
                    <h6 class="geo-title"><i class="fa fa-globe-africa text-dark me-2"></i>Visitor Locations (Countries)</h6>
                    <small class="text-muted">Real-time geolocation tracking</small>
                </div>
                <span class="geo-badge"><i class="fa fa-circle text-dark me-1" style="font-size: 8px;"></i> Real IP</span>
            </div>

            @if($topCountries->isNotEmpty())
                <div class="d-flex flex-column gap-2">
                    @foreach($topCountries as $country)
                    <div>
                        <div class="country-row">
                            <div class="d-flex align-items-center">
                                @php $cCode = strtolower($country->country_code ?: 'un'); @endphp
                                <img src="https://flagcdn.com/w40/{{ $cCode }}.png"
                                     srcset="https://flagcdn.com/w80/{{ $cCode }}.png 2x"
                                     width="24" height="16"
                                     alt="{{ $country->country_code }}"
                                     class="country-flag-img"
                                     loading="lazy"
                                     onerror="this.style.display='none'">
                                <div>
                                    <span class="fw-bold text-dark fs-6">{{ $country->country }}</span>
                                    <span class="text-muted small ms-1">({{ $country->country_code }})</span>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-dark">{{ number_format($country->visit_count) }}</span>
                                <span class="text-muted small">visits ({{ $country->percentage }}%)</span>
                            </div>
                        </div>
                        <div class="progress progress-compact">
                            <div class="progress-bar bg-dark" role="progressbar" style="width: {{ $country->percentage }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fa fa-map-marker-alt fa-2x mb-2 text-dark opacity-50"></i>
                    <p class="small mb-0">Waiting for live visitors. Real visitor locations will show here automatically as users browse the site.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Top Cities -->
    <div class="col-12 col-lg-6 col-xl-3">
        <div class="geo-card shadow-sm">
            <div class="geo-header">
                <div>
                    <h6 class="geo-title"><i class="fa fa-city text-dark me-2"></i>Top Visitor Cities</h6>
                    <small class="text-muted">Real regional concentration</small>
                </div>
            </div>

            @if($topCities->isNotEmpty())
                <ul class="list-unstyled mb-0">
                    @foreach($topCities as $city)
                    <li class="d-flex align-items-center justify-content-between py-2 border-bottom">
                        <div class="d-flex align-items-center">
                            @php $cityCode = strtolower($city->country_code ?: 'un'); @endphp
                            <img src="https://flagcdn.com/w40/{{ $cityCode }}.png"
                                 srcset="https://flagcdn.com/w80/{{ $cityCode }}.png 2x"
                                 width="20" height="14"
                                 alt="{{ $city->country_code }}"
                                 class="country-flag-sm me-2"
                                 loading="lazy"
                                 onerror="this.style.display='none'">
                            <div>
                                <strong class="text-dark d-block" style="font-size: 13px;">{{ $city->city }}</strong>
                                <small class="text-muted">{{ $city->country }}</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border fw-bold px-2 py-1">
                            {{ number_format($city->visit_count) }} hits
                        </span>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-4 text-muted">
                    <i class="fa fa-compass fa-2x mb-2 text-dark opacity-50"></i>
                    <p class="small mb-0">No city records yet. As visitors browse the site, cities will appear here.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Real-Time Recent Visitors Feed -->
    <div class="col-12 col-xl-5">
        <div class="geo-card shadow-sm">
            <div class="geo-header">
                <div>
                    <h6 class="geo-title"><i class="fa fa-satellite-dish text-dark me-2"></i>Recent Visitor Activity</h6>
                    <small class="text-muted">Live incoming traffic stream</small>
                </div>
                <span class="badge bg-light text-dark border px-2 py-1">Live</span>
            </div>

            @if($recentVisitors->isNotEmpty())
                <div class="table-responsive" style="max-height: 280px; overflow-y: auto;">
                    <table class="table table-sm table-hover align-middle mb-0" style="font-size: 12px;">
                        <thead class="table-light">
                            <tr>
                                <th>Location</th>
                                <th>Page / Article</th>
                                <th>Device</th>
                                <th class="text-end">Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentVisitors as $log)
                            <tr>
                                <td>
                                    @php $logCode = strtolower($log->country_code ?: 'un'); @endphp
                                    <img src="https://flagcdn.com/w40/{{ $logCode }}.png"
                                         srcset="https://flagcdn.com/w80/{{ $logCode }}.png 2x"
                                         width="18" height="12"
                                         alt="{{ $log->country_code }}"
                                         class="country-flag-sm"
                                         loading="lazy"
                                         onerror="this.style.display='none'">
                                    <strong>{{ $log->city ?: $log->country }}</strong>, {{ $log->country_code }}
                                </td>
                                <td style="max-width: 140px;" class="text-truncate" title="{{ $log->article->title ?? $log->url }}">
                                    @if($log->article)
                                        <i class="fa fa-newspaper text-dark me-1"></i>{{ $log->article->title }}
                                    @else
                                        <span class="text-muted">{{ parse_url($log->url, PHP_URL_PATH) ?: '/' }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->device === 'Mobile')
                                        <i class="fa fa-mobile-alt text-dark" title="Mobile"></i>
                                    @elseif($log->device === 'Tablet')
                                        <i class="fa fa-tablet-alt text-dark" title="Tablet"></i>
                                    @else
                                        <i class="fa fa-desktop text-dark" title="Desktop"></i>
                                    @endif
                                </td>
                                <td class="text-end text-muted">
                                    {{ $log->created_at->diffForHumans(null, true, true) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-4 text-muted">
                    <p class="small mb-0">No live sessions recorded yet.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Main Traffic Chart -->
<div class="chart-panel shadow-sm">
    <div class="chart-header flex-wrap gap-3">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <h5 class="fw-bold mb-0">Real Platform Traffic & Publishing History</h5>
            <div class="chart-legend flex-wrap gap-3">
                <span class="legend-item legend-views">Real Visitor Views</span>
                <span class="legend-item legend-articles">Articles Created</span>
            </div>
        </div>
        <div class="time-filters">
            <div class="time-filter active">Last 6 Months</div>
        </div>
    </div>
    
    <div style="height: 280px; width: 100%; position: relative;">
        <canvas id="trafficChart"></canvas>
    </div>
</div>

<!-- Recent Articles Editorial Table -->
<div class="admin-panel mt-4 shadow-sm">
    <div class="admin-panel-header border-0 pb-0 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0">{{ $isAdmin ? 'Recent Platform Articles' : 'My Recent Articles' }}</h5>
            <small class="text-muted">{{ $isAdmin ? 'Chief Editor overview of recent submissions and publications' : 'Your latest drafted and submitted articles' }}</small>
        </div>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-sm btn-outline-primary fw-bold">
            View All Articles <i class="fa fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    @if($isAdmin)
                    <th>Journalist</th>
                    @endif
                    <th>Status</th>
                    <th>Views</th>
                    <th>Date</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentArticles as $article)
                <tr>
                    <td class="fw-bold text-truncate" style="max-width: 280px;">
                        {{ $article->title }}
                    </td>
                    <td><span class="badge-soft-primary">{{ $article->category->name ?? 'General' }}</span></td>
                    @if($isAdmin)
                    <td>
                        <span class="badge bg-light text-dark border">
                            <i class="fa fa-user me-1 text-primary"></i>
                            {{ $article->author->name ?? 'Unknown' }}
                        </span>
                    </td>
                    @endif
                    <td>
                        @if($article->status === 'published')
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="fa fa-check-circle me-1"></i> Published</span>
                        @elseif($article->status === 'pending')
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="fa fa-hourglass-half me-1"></i> Pending Review</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1"><i class="fa fa-clock me-1"></i> Draft</span>
                        @endif
                    </td>
                    <td>{{ number_format($article->views ?? 0) }}</td>
                    <td>{{ $article->created_at->format('M d, Y') }}</td>
                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-1">
                            @if($isAdmin && $article->status === 'pending')
                                <form action="{{ route('admin.articles.approve', $article->id) }}" method="POST" class="m-0" onsubmit="return confirm('Approve and publish this article?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success border fw-bold" title="Chief Editor: Approve & Publish">
                                        <i class="fa fa-check"></i>
                                    </button>
                                </form>
                            @endif

                            @if($article->status === 'published')
                                <a href="{{ route('frontend.article', $article->slug ?? 'default-slug') }}" target="_blank" class="btn btn-sm btn-light border" title="View live"><i class="fa fa-eye"></i></a>
                            @endif

                            <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-light border ms-1" title="Edit"><i class="fa fa-pen text-primary"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 7 : 6 }}" class="text-center py-4 text-muted">No articles found in the database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('trafficChart').getContext('2d');
        
        const labels = {!! json_encode($chartLabels ?? []) !!};
        const dataCreated = {!! json_encode($chartValues ?? []) !!};
        const dataViews = {!! json_encode($chartViews ?? []) !!};
        
        // Reverse arrays so oldest is on the left
        labels.reverse();
        dataCreated.reverse();
        dataViews.reverse();

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Real Visitor Views',
                        data: dataViews,
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.08)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        yAxisID: 'y',
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#22c55e',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Articles Created',
                        data: dataCreated,
                        borderColor: '#1a56db',
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.35,
                        yAxisID: 'y1',
                        borderDash: [5, 5],
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#1a56db',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 10,
                        titleFont: { size: 13, family: 'Inter' },
                        bodyFont: { size: 14, family: 'Inter', weight: 'bold' }
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: { color: '#f1f5f9', drawBorder: false }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        beginAtZero: true,
                        ticks: { stepSize: 1, precision: 0 },
                        grid: { drawOnChartArea: false, drawBorder: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
            }
        });

        // Real-time polling every 5 seconds for real stats
        setInterval(async () => {
            try {
                const response = await fetch("{{ route('admin.dashboard.realtime') }}");
                const data = await response.json();
                
                const format = num => new Intl.NumberFormat().format(num || 0);

                const viewsEl = document.getElementById('kpi-views');
                if (viewsEl) viewsEl.textContent = format(data.totalViews);

                const uniqueEl = document.getElementById('kpi-unique');
                if (uniqueEl) uniqueEl.textContent = format(data.uniqueVisitors);

                const articlesEl = document.getElementById('kpi-articles');
                if (articlesEl) articlesEl.textContent = format(data.totalArticles);
                
                const pendingArticlesEl = document.getElementById('kpi-pending-articles');
                if (pendingArticlesEl) pendingArticlesEl.textContent = format(data.pendingArticles);

                const commentsEl = document.getElementById('kpi-comments');
                const commentsStatus = document.getElementById('kpi-comments-status');
                if (commentsEl) commentsEl.textContent = format(data.pendingComments);
                if (commentsStatus) {
                    if (data.pendingComments > 0) {
                        commentsStatus.textContent = 'Action needed';
                        commentsStatus.className = 'kpi-change text-danger-custom';
                    } else {
                        commentsStatus.textContent = 'All clear';
                        commentsStatus.className = 'kpi-change text-success-custom';
                    }
                }

                const adsEl = document.getElementById('kpi-ads');
                if (adsEl) adsEl.textContent = format(data.activeAdRequests);
            } catch (err) {
                // Ignore transient polling errors
            }
        }, 5000);
    });
</script>
@endsection
