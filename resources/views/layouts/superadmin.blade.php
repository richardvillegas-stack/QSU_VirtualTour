<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'QSU SuperAdmin Panel')</title>
    <link rel="stylesheet" href="{{ asset('css/superadmin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/superadmin_dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminFeedback.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/SuperAdminNavigateTour.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Maddela/superadmin_maddela.css') }}">
    <link rel="stylesheet" href="{{ asset('css/Maddela/SuperAdminMaddelaNavigateTour.css') }}">
    @if(request()->routeIs('superadmin.logs'))
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/logs.css') }}">
    @endif
    @if(request()->routeIs('superadmin.maddela.logs*'))
    <link rel="stylesheet" href="{{ asset('css/Maddela/MaddelaLogs.css') }}">
    @endif
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @yield('styles')
</head>
<body>
    <div class="superadmin-layout">
        <!-- Floating Toggle Button (Appears when sidebar is hidden) -->
        <button class="sidebar-toggle-floating" id="sidebarToggleFloating" aria-label="Toggle Sidebar">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Sidebar with Built-in Hamburger Toggle -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-header-main">
                    <h2><i class="fas fa-user-shield"></i><span>QSU Admin</span></h2>
                    <!-- Built-in Hamburger Toggle -->
                    <div class="hamburger-toggle" aria-label="Toggle Sidebar">
                        <span></span>
                        <span></span>
                        <span></span>
                        <div class="hamburger-toggle-text">Menu</div>
                    </div>
                </div>
                <div class="system-status">
                    <div class="status-indicator"></div>
                    <span class="status">All Systems Operational</span>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li class="menu-item">
                    <a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-section">
                    <span class="menu-section-title"><i class="fa-solid fa-school"></i><span>Cabarroguis Campus</span></span>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.cab.virtual-tours.index') }}" class="{{ request()->routeIs('superadmin.cab.virtual-tours.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-vr-cardboard"></i>
                        <span>Virtual Tours</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.cab.homepage-virtual-tours.index') }}" class="{{ request()->routeIs('superadmin.cab.homepage-virtual-tours.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-compass"></i>
                        <span>NavigateTour</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.cab.cabmaptour.index') }}" class="{{ request()->routeIs('superadmin.cab.cabmaptour.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Map Tours</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.contacts.index') }}" class="{{ request()->routeIs('superadmin.contacts.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-address-book"></i>
                        <span>Contacts</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.feedbacks.index') }}" class="{{ request()->routeIs('superadmin.feedbacks.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-comments"></i>
                        <span>Feedbacks</span>
                        <span class="menu-badge" id="feedbackBadge">{{ $feedbackCount ?? 0 }}</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.campus-gallery.index') }}" class="{{ request()->routeIs('superadmin.campus-gallery.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-images"></i>
                        <span>Campus Gallery</span>
                    </a>
                </li>
                <li class="menu-section">
                    <span class="menu-section-title"><i class="fa-solid fa-school"></i><span>Maddela Campus</span></span>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.virtual-tours.index') }}" class="{{ request()->routeIs('superadmin.maddela.virtual-tours.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-vr-cardboard"></i>
                        <span>Virtual Tours</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.homepage-virtual-tours.index') }}" class="{{ request()->routeIs('superadmin.maddela.homepage-virtual-tours.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-compass"></i>
                        <span>NavigateTour</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.maptour.index') }}" class="{{ request()->routeIs('superadmin.maddela.maptour.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Map Tours</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.contacts.index') }}" class="{{ request()->routeIs('superadmin.maddela.contacts.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-address-book"></i>
                        <span>Contacts</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.feedbacks.index') }}" class="{{ request()->routeIs('superadmin.maddela.feedbacks.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-comments"></i>
                        <span>Feedbacks</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.campus-gallery.index') }}" class="{{ request()->routeIs('superadmin.maddela.campus-gallery.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-images"></i>
                        <span>Campus Gallery</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.manageAdmins') }}" class="{{ request()->routeIs('superadmin.maddela.manageAdmins') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Manage Admins</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.maddela.logs') }}" class="{{ request()->routeIs('superadmin.maddela.logs*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Activity Logs</span>
                    </a>
                </li>
                <li class="menu-section">
                    <span class="menu-section-title"><i class="fa-solid fa-gears"></i><span>Management</span></span>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.manageAdmins') }}" class="{{ request()->routeIs('superadmin.manageAdmins') ? 'active' : '' }}">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>Manage Admins</span>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('superadmin.logs') }}" class="{{ request()->routeIs('superadmin.logs*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-list"></i>
                        <span>Activity Logs</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <!-- Header: Only show on Dashboard -->
            @if(request()->routeIs('superadmin.dashboard'))
                <header class="navbar">
                    <div class="navbar-brand">
                        <!-- Mobile Hamburger Toggle -->
                        <button class="mobile-hamburger-toggle" id="mobileHamburgerToggle" aria-label="Toggle Sidebar">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                        <div class="header-logos">
                            <img src="{{ asset('images/QSU_Logo-removebg.png') }}" alt="QSU Logo" class="header-logo qsu-logo" onerror="this.style.display='none'">
                            <img src="{{ asset('images/BagongPilipinas.png') }}" alt="Bagong Pilipinas Logo" class="header-logo bp-logo" onerror="this.style.display='none'">
                        </div>
                        <div class="brand-text">
                            <h2>@yield('title', 'SuperAdmin Panel')</h2>
                            <p>Quirino State University Cabarroguis</p>
                        </div>
                    </div>
                    <div class="navbar-controls">
                        <div class="quick-actions">
                            <button class="action-btn" onclick="showNotifications()" title="Notifications">
                                <i class="fas fa-bell"></i>
                                <span class="notification-badge" id="notificationBadge">3</span>
                            </button>
                            <button class="action-btn" onclick="refreshData()" title="Refresh">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button class="action-btn" id="darkModeToggle" onclick="toggleTheme()" title="Toggle Theme">
                                <i class="fas fa-moon"></i>
                            </button>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="action-btn" title="Logout">
                                    <i class="fas fa-sign-out-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Chart.js Library (for dashboard charts) -->
    @if(request()->routeIs('superadmin.dashboard'))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif

    <!-- Scripts -->
    <script src="{{ asset('js/superadmin.js') }}"></script>
    @if(request()->routeIs('superadmin.dashboard'))
    <script src="{{ asset('js/cabarroguis/superadmin_dashboard.js') }}"></script>
    @endif
    @if(request()->routeIs('superadmin.maddela.dashboard'))
    <script src="{{ asset('js/Maddela/superadmin_maddela.js') }}"></script>
    @endif
    <script src="{{ asset('js/cabarroguis/superadmin_feedback.js') }}"></script>
    <script src="{{ asset('js/cabarroguis/SuperAdminNavigateTour.js') }}"></script>
    <script src="{{ asset('js/Maddela/superadmin_maddela.js') }}"></script>
    @if(request()->routeIs('superadmin.logs'))
    <script src="{{ asset('js/cabarroguis/logs.js') }}"></script>
    @endif
    @if(request()->routeIs('superadmin.maddela.logs*'))
    <script src="{{ asset('js/Maddela/MaddelaLogs.js') }}"></script>
    @endif
    @yield('page-scripts')
</body>
</html>