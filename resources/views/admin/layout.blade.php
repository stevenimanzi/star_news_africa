<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Hotwire Turbo -->
    <script type="module" src="https://cdn.skypack.dev/@hotwired/turbo"></script>
    @yield('styles')
    
    <style>
        :root {
            --sidebar-width: 260px;
            --brand-primary: #1a56db; /* System Blue */
            --brand-primary-light: #dbeafe;
            --brand-danger: #e63946; /* System Red */
            --bg-color: #f8f9fc;
            --text-dark: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
        }

        html, body {
            max-width: 100vw;
            width: 100%;
            overflow-x: clip;
            position: relative;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
            margin: 0;
            overflow-x: clip;
            min-height: 100vh;
        }

        /* Top Header */
        .admin-header {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            z-index: 1030;
            display: flex;
            align-items: center;
            padding: 0 30px;
            justify-content: space-between;
            width: calc(100% - var(--sidebar-width));
            max-width: 100vw;
            transition: left 0.28s ease, width 0.28s ease;
        }

        .search-bar {
            background: var(--bg-color);
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 8px 16px;
            width: 400px;
            display: flex;
            align-items: center;
            color: var(--text-muted);
        }
        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 10px;
            font-size: 14px;
        }

        .header-actions .icon-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            margin-left: 10px;
            cursor: pointer;
            background: #fff;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background: #fff;
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1010;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 24px;
            border-bottom: 1px solid transparent;
            gap: 12px;
        }
        .sidebar-brand img {
            max-height: 35px;
        }
        .sidebar-brand .brand-text {
            font-weight: 800;
            font-size: 14px;
            color: var(--text-dark);
            line-height: 1.2;
        }

        .sidebar-nav {
            padding: 20px 16px;
            flex-grow: 1;
            overflow-y: auto;
        }

        .nav-section-title {
            font-size: 12px;
            text-transform: uppercase;
            color: var(--text-muted);
            font-weight: 600;
            margin: 20px 0 10px 12px;
            letter-spacing: 0.5px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 10px 12px;
            color: var(--text-dark);
            text-decoration: none;
            border-radius: 8px;
            margin-bottom: 4px;
            font-weight: 500;
            font-size: 14px;
            transition: all 0.2s;
        }
        .nav-item i {
            width: 20px;
            margin-right: 12px;
            color: #111827 !important;
            text-align: center;
        }
        .nav-item:hover {
            background-color: var(--bg-color);
            color: var(--text-dark);
        }
        .nav-item.active {
            background-color: var(--brand-primary-light);
            color: var(--brand-primary);
        }
        .nav-item.active i {
            color: #111827 !important;
        }

        /* Black Icons Across Admin */
        .admin-sidebar i,
        .admin-header i,
        .header-actions .icon-btn i,
        .search-bar i,
        .kpi-title i,
        .geo-title i {
            color: #111827 !important;
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--border-color);
        }

        /* Main Content */
        .admin-main {
            margin-left: var(--sidebar-width);
            margin-top: 70px;
            padding: 30px;
            min-width: 0;
            max-width: 100%;
            overflow-x: hidden;
            width: calc(100% - var(--sidebar-width));
            box-sizing: border-box;
        }

        /* Shared Panel Styling */
        .admin-panel {
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
            max-width: 100%;
            min-width: 0;
            overflow: hidden;
            box-sizing: border-box;
        }
        
        .admin-panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #f3f4f6;
            padding-bottom: 15px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-search {
            background: var(--bg-color);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 13px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            min-width: 250px;
        }

        .table-search input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            margin-left: 8px;
            font-size: 13px;
        }
        
        .table-responsive {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
            margin-bottom: 0;
            display: block;
        }
        .table-responsive > table {
            min-width: 620px;
            margin-bottom: 0;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        th {
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            padding: 14px 16px;
            border-bottom: 2px solid var(--border-color);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        td {
            padding: 16px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text-dark);
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            transition: background-color 0.15s ease;
        }
        tbody tr:hover td {
            background-color: #f8fafc;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }

        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #cbd5e1;
            overflow: hidden;
            border: 2px solid #fff;
        }

        .badge-soft-primary {
            background-color: var(--brand-primary-light);
            color: var(--brand-primary);
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
        }

        /* Responsive Sidebar Drawer & Backdrop */
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(2px);
            z-index: 1040;
            display: none;
            opacity: 0;
            transition: opacity 0.25s ease;
        }
        .sidebar-backdrop.show {
            display: block;
            opacity: 1;
        }

        @media (max-width: 767.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
                width: 280px !important;
                max-width: 85vw;
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25);
                z-index: 1050 !important;
                display: flex !important;
            }
            .admin-sidebar.show {
                transform: translateX(0) !important;
            }
            .admin-header {
                left: 0 !important;
                right: 0 !important;
                width: 100% !important;
                max-width: 100vw !important;
                padding: 0 12px !important;
                height: 60px !important;
            }
            .admin-main {
                margin-left: 0 !important;
                margin-top: 60px !important;
                padding: 14px 10px !important;
                max-width: 100vw !important;
                width: 100% !important;
                min-width: 0 !important;
                overflow-x: hidden !important;
                box-sizing: border-box !important;
            }
            .sidebar-brand {
                height: 60px !important;
                padding: 0 16px !important;
                justify-content: space-between !important;
            }
            .admin-header .fw-bold.fs-5 {
                font-size: 0.95rem !important;
                max-width: 150px !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }
            .header-actions {
                margin-left: auto !important;
            }
            .header-actions .icon-btn {
                width: 32px !important;
                height: 32px !important;
                margin-left: 4px !important;
            }
            .avatar-circle {
                width: 32px !important;
                height: 32px !important;
            }
            .admin-panel {
                padding: 14px 10px !important;
                border-radius: 10px !important;
                margin-bottom: 16px !important;
                max-width: 100% !important;
                min-width: 0 !important;
                overflow: hidden !important;
                box-sizing: border-box !important;
            }
            .admin-panel-header {
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 12px !important;
            }
            .table-search {
                min-width: 0 !important;
                width: 100% !important;
                flex: 1 1 auto;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="admin-sidebar flex-column" id="adminSidebar">
        <div class="sidebar-brand text-center d-flex align-items-center justify-content-between">
            <a href="{{ route('frontend.index') }}" target="_blank" class="d-inline-flex align-items-center justify-content-center text-decoration-none">
                <img src="{{ asset('images/logo.png') }}" alt="Star News Africa" style="max-height: 42px; width: auto; object-fit: contain;">
            </a>
            <!-- Mobile Close Button -->
            <button type="button" class="btn btn-sm btn-light border-0 d-md-none p-2 rounded-circle" id="sidebarClose" aria-label="Close Navigation">
                <i class="fa fa-times text-dark fs-6"></i>
            </button>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-section-title">Main menu</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa fa-home"></i> Dashboard
            </a>
            
            <a href="{{ route('admin.articles.index') }}" class="nav-item {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}">
                <i class="fa fa-newspaper"></i> {{ auth()->check() && auth()->user()->isAdmin() ? 'Manage Articles' : 'My Articles' }}
            </a>
            @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.categories.index') }}" class="nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fa fa-folder-open"></i> Manage Categories
            </a>
            @endif

            <div class="nav-section-title" style="margin-top: 30px;">Platform</div>
            <a href="{{ route('admin.comments.index') }}" class="nav-item {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                <i class="fa fa-comments"></i> Manage Comments
            </a>
            @if(auth()->check() && auth()->user()->isPlatformAdmin())
            <a href="{{ route('admin.ads.index') }}" class="nav-item {{ request()->routeIs('admin.ads.*') ? 'active' : '' }}">
                <i class="fa fa-bullhorn"></i> Manage Ads
            </a>
            @endif
            @if(auth()->check() && auth()->user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fa fa-users"></i> Users & Staff
            </a>
            <a href="{{ route('admin.subscribers') }}" class="nav-item {{ request()->routeIs('admin.subscribers') ? 'active' : '' }}">
                <i class="fa fa-envelope-open-text"></i> Subscribers
            </a>
            @endif
        </div>

        <div class="sidebar-footer">
            <a href="{{ url('/') }}" class="nav-item" target="_blank">
                <i class="fa fa-globe"></i> View Website
            </a>
            @if(auth()->check() && auth()->user()->isPlatformAdmin())
            <a href="{{ route('admin.settings.index') }}" class="nav-item {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="fa fa-cog"></i> Settings
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}" class="mt-2">
                @csrf
                <button type="submit" class="nav-item w-100 text-start border-0 bg-transparent text-dark">
                    <i class="fa fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Sidebar Backdrop for Mobile -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Header -->
    <header class="admin-header">
        <div class="d-flex align-items-center gap-2">
            <!-- Mobile Menu Toggle Button -->
            <button class="btn btn-light d-md-none border-0 p-2 me-1 rounded-2 shadow-none" id="mobileMenuToggle" aria-label="Open Navigation" type="button">
                <i class="fa fa-bars fs-5 text-dark"></i>
            </button>
            <div class="fw-bold fs-5 text-truncate" style="max-width: 200px;">@yield('title', 'Platform Dashboard')</div>
        </div>
        
        <div class="d-flex align-items-center">
            <form action="{{ route('admin.search') }}" method="GET" class="search-bar d-none d-md-flex m-0 position-relative" id="globalSearchForm">
                <i class="fa fa-search"></i>
                <input type="text" name="q" id="globalSearchInput" placeholder="Search system... (Ctrl+K)" autocomplete="off">
                <!-- AJAX Search Results Dropdown -->
                <div id="ajaxSearchResults" class="dropdown-menu shadow-sm border-0 w-100" style="position: absolute; top: 100%; left: 0; display: none; max-height: 400px; overflow-y: auto; border-radius: 12px; margin-top: 5px; padding: 0;">
                    <!-- Results will be injected here via JS -->
                </div>
            </form>
            
            <div class="header-actions d-flex ms-4 align-items-center">
                <a href="{{ route('admin.comments.index') }}" class="icon-btn position-relative text-decoration-none text-dark">
                    <i class="fa fa-envelope"></i>
                </a>

                <div class="dropdown ms-2">
                    <a href="#" class="icon-btn position-relative text-decoration-none text-dark" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa fa-bell"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                                {{ auth()->user()->unreadNotifications->count() }}
                            </span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 py-0" style="width: 320px; border-radius: 12px; overflow: hidden;">
                        <li class="bg-light p-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold">Notifications</span>
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <form action="{{ route('admin.notifications.mark-read') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-decoration-none p-0">Mark all read</button>
                                </form>
                            @endif
                        </li>
                        <div style="max-height: 300px; overflow-y: auto;">
                            @forelse(auth()->user()->unreadNotifications->take(5) as $notification)
                                <li>
                                    <a class="dropdown-item py-3 border-bottom text-wrap" href="{{ route('admin.notifications.index') }}">
                                        <div class="d-flex align-items-start">
                                            <div class="bg-primary-subtle text-primary rounded-circle p-2 me-3">
                                                <i class="fa fa-bell"></i>
                                            </div>
                                            <div>
                                                <p class="mb-1 fw-bold fs-6">{{ $notification->data['title'] ?? 'New Notification' }}</p>
                                                <p class="mb-1 text-muted small">{{ $notification->data['message'] ?? '' }}</p>
                                                <small class="text-primary">{{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            @empty
                                <li>
                                    <div class="p-4 text-center text-muted">
                                        <i class="fa fa-check-circle fa-2x mb-2 text-success"></i>
                                        <p class="mb-0">You're all caught up!</p>
                                    </div>
                                </li>
                            @endforelse
                        </div>
                        <li class="p-2 text-center bg-light border-top">
                            <a href="{{ route('admin.notifications.index') }}" class="text-decoration-none fw-bold text-primary text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">View All Notifications</a>
                        </li>
                    </ul>
                </div>

                <div class="dropdown ms-3">
                    <div class="avatar-circle cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=1a56db&color=fff" alt="User" class="w-100 h-100">
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius: 12px;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold">{{ auth()->user()->name }}</div>
                            <div class="text-muted small">{{ auth()->user()->email }}</div>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li><a class="dropdown-item py-2" href="{{ route('admin.users.edit', auth()->id()) }}"><i class="fa fa-user me-2 text-muted"></i> My Profile</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('admin.settings.index') }}"><i class="fa fa-cog me-2 text-muted"></i> Settings</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger"><i class="fa fa-sign-out-alt me-2"></i> Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="admin-main">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 bg-success text-white mb-4" role="alert">
                <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Real-time AJAX Search for Top Nav
            const globalSearchInput = document.getElementById('globalSearchInput');
            const ajaxSearchResults = document.getElementById('ajaxSearchResults');
            let searchTimeout = null;

            globalSearchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                clearTimeout(searchTimeout);

                if (query.length < 2) {
                    ajaxSearchResults.style.display = 'none';
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch(`{{ route('admin.search.ajax') }}?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            let html = '';
                            let total = 0;

                            if (data.articles.length > 0) {
                                html += `<div class="px-3 py-2 bg-light fw-bold text-muted small text-uppercase">Articles</div>`;
                                data.articles.forEach(item => {
                                    html += `<a href="/admin/articles/${item.id}/edit" class="dropdown-item py-2 text-truncate"><i class="fa fa-newspaper text-primary me-2"></i>${item.title}</a>`;
                                    total++;
                                });
                            }
                            
                            if (data.users.length > 0) {
                                html += `<div class="px-3 py-2 bg-light fw-bold text-muted small text-uppercase">Users</div>`;
                                data.users.forEach(item => {
                                    html += `<a href="/admin/users/${item.id}/edit" class="dropdown-item py-2 text-truncate"><i class="fa fa-user text-success me-2"></i>${item.name}</a>`;
                                    total++;
                                });
                            }

                            if (data.categories.length > 0) {
                                html += `<div class="px-3 py-2 bg-light fw-bold text-muted small text-uppercase">Categories</div>`;
                                data.categories.forEach(item => {
                                    html += `<a href="/admin/categories/${item.id}/edit" class="dropdown-item py-2 text-truncate"><i class="fa fa-folder text-warning me-2"></i>${item.name}</a>`;
                                    total++;
                                });
                            }

                            if (total > 0) {
                                html += `<div class="border-top mt-1"><a href="{{ route('admin.search') }}?q=${encodeURIComponent(query)}" class="dropdown-item py-2 text-center text-primary fw-bold small">View all results</a></div>`;
                                ajaxSearchResults.innerHTML = html;
                                ajaxSearchResults.style.display = 'block';
                            } else {
                                ajaxSearchResults.innerHTML = `<div class="p-3 text-center text-muted small">No results found for "${query}"</div>`;
                                ajaxSearchResults.style.display = 'block';
                            }
                        });
                }, 300);
            });

            // Hide search results when clicking outside
            document.addEventListener('click', function(e) {
                if (!globalSearchInput.contains(e.target) && !ajaxSearchResults.contains(e.target)) {
                    ajaxSearchResults.style.display = 'none';
                }
            });

            // Hotkey for Global Search (Ctrl+K or /)
            document.addEventListener('keydown', function(e) {
                if ((e.ctrlKey && e.key === 'k') || (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA')) {
                    e.preventDefault();
                    document.getElementById('globalSearchInput').focus();
                }
            });

            // Real-time Table Search functionality
            const searchInputs = document.querySelectorAll('.table-search input');
            
            searchInputs.forEach(input => {
                input.addEventListener('keyup', function() {
                    const searchTerm = this.value.toLowerCase();
                    // Find the closest table panel or table to this input
                    const container = this.closest('.admin-panel') || document;
                    const tableRows = container.querySelectorAll('tbody tr');
                    
                    tableRows.forEach(row => {
                        const text = row.textContent.toLowerCase();
                        if (text.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            });

            // Select All logic
            const selectAllCheckbox = document.getElementById('selectAll');
            const rowCheckboxes = document.querySelectorAll('.row-checkbox');
            const bulkActionBtn = document.getElementById('bulkActionBtn');
            const bulkDeleteCount = document.getElementById('bulkDeleteCount');

            if (selectAllCheckbox && rowCheckboxes.length > 0) {
                function updateBulkActionUI() {
                    const checkedCount = document.querySelectorAll('.row-checkbox:checked').length;
                    
                    if (checkedCount > 0) {
                        bulkActionBtn.classList.remove('d-none');
                        bulkDeleteCount.innerText = checkedCount;
                    } else {
                        bulkActionBtn.classList.add('d-none');
                    }
                    
                    selectAllCheckbox.checked = (checkedCount === rowCheckboxes.length);
                }

                selectAllCheckbox.addEventListener('change', function() {
                    const isChecked = this.checked;
                    rowCheckboxes.forEach(cb => {
                        cb.checked = isChecked;
                    });
                    updateBulkActionUI();
                });

                rowCheckboxes.forEach(cb => {
                    cb.addEventListener('change', updateBulkActionUI);
                });
            }

            // Mobile Menu Toggle & Drawer Logic
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebarClose = document.getElementById('sidebarClose');
            const adminSidebar = document.getElementById('adminSidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');

            function openMobileSidebar() {
                if (adminSidebar) adminSidebar.classList.add('show');
                if (sidebarBackdrop) sidebarBackdrop.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileSidebar() {
                if (adminSidebar) adminSidebar.classList.remove('show');
                if (sidebarBackdrop) sidebarBackdrop.classList.remove('show');
                document.body.style.overflow = '';
            }

            if (mobileMenuToggle) mobileMenuToggle.addEventListener('click', openMobileSidebar);
            if (sidebarClose) sidebarClose.addEventListener('click', closeMobileSidebar);
            if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', closeMobileSidebar);

            // Auto-close drawer on navigation item click on small screens
            if (adminSidebar) {
                adminSidebar.querySelectorAll('.nav-item').forEach(item => {
                    item.addEventListener('click', () => {
                        if (window.innerWidth < 768) {
                            closeMobileSidebar();
                        }
                    });
                });
            }
        });
    </script>
    
    <!-- Global Upload Progress Overlay -->
    <div id="uploadProgressOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; justify-content: center; align-items: center; flex-direction: column;">
        <div class="bg-white p-4 rounded shadow-lg text-center" style="width: 300px;">
            <h6 class="fw-bold mb-3">Uploading...</h6>
            <div class="progress mb-2" style="height: 20px;">
                <div id="uploadProgressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">0%</div>
            </div>
            <small id="uploadProgressText" class="text-muted">Please wait while files are being uploaded.</small>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Only run XHR progress on forms explicitly marked with data-upload-progress (e.g. video ads)
            const progressForms = document.querySelectorAll('form[data-upload-progress="true"]');
            progressForms.forEach(form => {
                form.addEventListener('submit', function (e) {
                    if (typeof tinymce !== 'undefined') {
                        tinymce.triggerSave();
                    }

                    const fileInputs = form.querySelectorAll('input[type="file"]');
                    let hasFiles = false;
                    fileInputs.forEach(input => {
                        if (input.files.length > 0) hasFiles = true;
                    });

                    if (!hasFiles) return;

                    e.preventDefault();
                    
                    const overlay = document.getElementById('uploadProgressOverlay');
                    const bar = document.getElementById('uploadProgressBar');
                    
                    overlay.style.display = 'flex';
                    bar.style.width = '0%';
                    bar.innerText = '0%';

                    const xhr = new XMLHttpRequest();
                    xhr.open(form.method, form.action, true);
                    
                    // Progress event
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percent = Math.round((e.loaded / e.total) * 100);
                            bar.style.width = percent + '%';
                            bar.innerText = percent + '%';
                        }
                    });

                    // Complete event
                    xhr.onload = function() {
                        if (xhr.status >= 200 && xhr.status < 400) {
                            bar.style.width = '100%';
                            bar.innerText = 'Processing...';
                            if (xhr.responseURL) {
                                window.location.href = xhr.responseURL;
                            } else {
                                window.location.reload();
                            }
                        } else {
                            alert('Upload failed. Please try again.');
                            overlay.style.display = 'none';
                        }
                    };

                    xhr.onerror = function() {
                        alert('An error occurred during the upload.');
                        overlay.style.display = 'none';
                    };

                    const formData = new FormData(form);
                    xhr.send(formData);
                });
            });

            // Standard forms (Articles, Categories, Settings): sync TinyMCE and show button loading state
            const standardForms = document.querySelectorAll('form:not([data-upload-progress="true"])');
            standardForms.forEach(form => {
                form.addEventListener('submit', function () {
                    if (typeof tinymce !== 'undefined') {
                        tinymce.triggerSave();
                    }
                    const btn = form.querySelector('button[type="submit"]');
                    if (btn) {
                        setTimeout(() => {
                            btn.disabled = true;
                            btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i> Saving...';
                        }, 50);
                    }
                });
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
