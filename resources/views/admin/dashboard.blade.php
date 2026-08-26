@extends('admin.layout')

@section('title', 'Platform Dashboard')

@section('styles')
<style>
    /* KPI Cards */
    .kpi-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid var(--border-color);
        position: relative;
    }
    .kpi-title {
        color: var(--text-dark);
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
    }
    .kpi-title i {
        color: #d1d5db;
    }
    .kpi-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--text-dark);
        display: flex;
        align-items: baseline;
    }
    .kpi-change {
        font-size: 13px;
        font-weight: 600;
        margin-left: 10px;
    }
    .text-success-custom { color: var(--brand-primary); }
    .text-danger-custom { color: var(--brand-danger); }
    
    .kpi-chart-img {
        width: 100%;
        height: 40px;
        object-fit: cover;
        opacity: 0.7;
        margin-top: 10px;
    }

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
        margin-bottom: 30px;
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
    .legend-1::before { background-color: var(--brand-primary); }

    .time-filters {
        display: flex;
        background: var(--bg-color);
        border-radius: 8px;
        padding: 4px;
    }
    .time-filter {
        padding: 6px 16px;
        font-size: 13px;
        font-weight: 600;
        color: var(--text-muted);
        cursor: pointer;
        border-radius: 6px;
    }
    .time-filter.active {
        background: var(--brand-primary);
        color: #fff;
    }

    .fake-chart {
        width: 100%;
        height: 250px;
        background: repeating-linear-gradient(
            to bottom,
            transparent,
            transparent 49px,
            #f3f4f6 49px,
            #f3f4f6 50px
        );
        position: relative;
    }
    .chart-line {
        position: absolute;
        top: 50px; left: 0; right: 0; height: 100px;
        border-top: 3px solid var(--brand-primary);
        border-radius: 50% 50% 0 0 / 20px 20px 0 0;
        opacity: 0.8;
    }
    
    .chart-fill {
        position: absolute;
        top: 50px; left: 0; right: 0; height: 175px;
        background: linear-gradient(to bottom, var(--brand-primary-light), transparent);
        border-radius: 50% 50% 0 0 / 20px 20px 0 0;
        opacity: 0.3;
    }
</style>
@endsection

@section('content')
<!-- KPI Cards -->
<div class="row g-4 row-cols-1 row-cols-md-2 row-cols-xl-5">
    <!-- Total Views -->
    <div class="col">
        <div class="kpi-card">
            <div class="kpi-title">Total Platform Views <i class="fa fa-eye"></i></div>
            <div class="kpi-value text-primary" id="kpi-views">
                {{ number_format($totalViews ?? 0) }}
            </div>
            <svg class="kpi-chart-img" viewBox="0 0 100 30" preserveAspectRatio="none">
                <polyline points="0,25 20,20 40,15 60,10 80,15 100,5" fill="none" stroke="var(--brand-primary)" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <!-- Articles -->
    <div class="col">
        <div class="kpi-card">
            <div class="kpi-title">Total Articles <i class="fa fa-newspaper"></i></div>
            <div class="kpi-value" id="kpi-articles">
                {{ number_format($totalArticles ?? 0) }}
            </div>
            <!-- Sparkline -->
            <svg class="kpi-chart-img" viewBox="0 0 100 30" preserveAspectRatio="none">
                <polyline points="0,20 20,25 40,15 60,20 80,5 100,10" fill="none" stroke="var(--brand-primary)" stroke-width="2"/>
            </svg>
        </div>
    </div>
    
    <!-- Users -->
    <div class="col">
        <div class="kpi-card">
            <div class="kpi-title">Platform Users <i class="fa fa-users"></i></div>
            <div class="kpi-value" id="kpi-users">
                {{ number_format($totalUsers ?? 0) }}
            </div>
            <svg class="kpi-chart-img" viewBox="0 0 100 30" preserveAspectRatio="none">
                <polyline points="0,15 20,20 40,10 60,15 80,5 100,5" fill="none" stroke="var(--brand-primary)" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <!-- Comments -->
    <div class="col">
        <div class="kpi-card">
            <div class="kpi-title">Pending Comments <i class="fa fa-comments"></i></div>
            <div class="kpi-value">
                <span id="kpi-comments">{{ number_format($pendingComments ?? 0) }}</span>
                @if(isset($pendingComments) && $pendingComments > 0)
                    <span class="kpi-change text-danger-custom" id="kpi-comments-status">Require review</span>
                @else
                    <span class="kpi-change text-success-custom" id="kpi-comments-status">All clear</span>
                @endif
            </div>
            <svg class="kpi-chart-img" viewBox="0 0 100 30" preserveAspectRatio="none">
                <polyline points="0,25 20,15 40,20 60,10 80,15 100,10" fill="none" stroke="{{ isset($pendingComments) && $pendingComments > 0 ? 'var(--brand-danger)' : 'var(--brand-primary)' }}" stroke-width="2"/>
            </svg>
        </div>
    </div>

    <!-- Ad Requests -->
    <div class="col">
        <div class="kpi-card">
            <div class="kpi-title">New Ad Requests <i class="fa fa-bullhorn"></i></div>
            <div class="kpi-value">
                <span id="kpi-ads">{{ number_format($activeAdRequests ?? 0) }}</span>
                @if(isset($activeAdRequests) && $activeAdRequests > 0)
                    <span class="kpi-change text-success-custom" id="kpi-ads-status">Action needed</span>
                @endif
            </div>
            <svg class="kpi-chart-img" viewBox="0 0 100 30" preserveAspectRatio="none">
                <polyline points="0,25 20,15 40,20 60,5 80,10 100,5" fill="none" stroke="var(--brand-primary)" stroke-width="2"/>
            </svg>
        </div>
    </div>
</div>

<!-- Main Chart -->
<div class="chart-panel">
    <div class="chart-header">
        <div class="d-flex align-items-center">
            <h5 class="fw-bold mb-0 me-4">Platform Traffic & Content Generation</h5>
            <div class="chart-legend">
                <span class="legend-item legend-1" style="border-left-color: #22c55e;">Total Views</span>
                <span class="legend-item legend-1 ms-3">Articles Created</span>
            </div>
        </div>
        <div class="time-filters">
            <div class="time-filter active">Months</div>
        </div>
    </div>
    
    <div style="height: 300px; width: 100%; position: relative;">
        <canvas id="trafficChart"></canvas>
    </div>
</div>

<!-- Table -->
<div class="admin-panel mt-4">
    <div class="admin-panel-header border-0 pb-0">
        <h5 class="fw-bold mb-0">Recent Articles</h5>
        <div class="d-flex gap-2">
            <div class="table-search">
                <i class="fa fa-search text-muted"></i>
                <input type="text" placeholder="Search articles...">
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Views</th>
                    <th>Published</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentArticles ?? [] as $article)
                <tr>
                    <td class="fw-bold text-truncate" style="max-width: 300px;">{{ $article->title }}</td>
                    <td><span class="badge-soft-primary">{{ $article->category->name ?? 'General' }}</span></td>
                    <td>
                        @if($article->status === 'published')
                            <span class="text-success fw-bold"><i class="fa fa-check-circle me-1"></i> Published</span>
                        @elseif($article->status === 'archived')
                            <span class="text-secondary fw-bold"><i class="fa fa-archive me-1"></i> Archived</span>
                        @else
                            <span class="text-warning fw-bold"><i class="fa fa-clock me-1"></i> Draft</span>
                        @endif
                    </td>
                    <td>{{ number_format($article->views ?? 0) }}</td>
                    <td>{{ $article->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('frontend.article', $article->slug ?? 'default-slug') }}" target="_blank" class="btn btn-sm btn-light border"><i class="fa fa-eye"></i></a>
                        <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-sm btn-light border ms-1"><i class="fa fa-pen text-primary"></i></a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No articles found in the database.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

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
                        label: 'Total Views',
                        data: dataViews,
                        borderColor: '#22c55e',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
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
                        borderWidth: 3,
                        fill: false,
                        tension: 0.4,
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

        // Real-time polling every 5 seconds
        setInterval(async () => {
            try {
                const response = await fetch("{{ route('admin.dashboard.realtime') }}");
                const data = await response.json();
                
                // Format numbers with commas
                const format = num => new Intl.NumberFormat().format(num);

                document.getElementById('kpi-views').textContent = format(data.totalViews);
                document.getElementById('kpi-articles').textContent = format(data.totalArticles);
                document.getElementById('kpi-users').textContent = format(data.totalUsers);
                
                const commentsEl = document.getElementById('kpi-comments');
                const commentsStatus = document.getElementById('kpi-comments-status');
                if (commentsEl) commentsEl.textContent = format(data.pendingComments);
                if (commentsStatus) {
                    if (data.pendingComments > 0) {
                        commentsStatus.textContent = 'Require review';
                        commentsStatus.className = 'kpi-change text-danger-custom';
                    } else {
                        commentsStatus.textContent = 'All clear';
                        commentsStatus.className = 'kpi-change text-success-custom';
                    }
                }

                const adsEl = document.getElementById('kpi-ads');
                const adsStatus = document.getElementById('kpi-ads-status');
                if (adsEl) adsEl.textContent = format(data.activeAdRequests);
                if (adsStatus) {
                    if (data.activeAdRequests > 0) {
                        adsStatus.textContent = 'Action needed';
                        adsStatus.className = 'kpi-change text-success-custom';
                    } else {
                        adsStatus.textContent = '';
                    }
                }
            } catch (err) {
                console.error("Failed to fetch real-time stats", err);
            }
        }, 5000);
    });
</script>
@endsection
</div>
@endsection
