<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="brand">
            <div class="brand-icon">
                <i data-lucide="package-2"></i>
            </div>
            <span class="brand-name">InvenTrack</span>
        </div>
        <button class="sidebar-close d-lg-none" id="sidebarClose">
            <i data-lucide="x"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div class="user-info">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <span class="user-role {{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>

        <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i data-lucide="layout-dashboard"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('products.index') }}" class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
            <i data-lucide="box"></i>
            <span>Products</span>
            @if($lowStockCount ?? 0 > 0)
                <span class="nav-badge">{{ $lowStockCount }}</span>
            @endif
        </a>

        @if(auth()->user()->role === 'admin' && (Route::has('admin.users.index') || Route::has('admin.reports')))
        <div class="nav-section-label">Management</div>

        @if(Route::has('admin.users.index'))
        <a href="{{ route('admin.users.index') }}" class="nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i data-lucide="users"></i>
            <span>Users</span>
        </a>
        @endif

        @if(Route::has('admin.reports'))
        <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
            <i data-lucide="bar-chart-3"></i>
            <span>Reports</span>
        </a>
        @endif
        @endif

        <div class="nav-section-label">Account</div>

        <a href="{{ route('profile') }}" class="nav-item {{ request()->routeIs('profile') ? 'active' : '' }}">
            <i data-lucide="user-circle"></i>
            <span>Profile</span>
        </a>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="nav-item nav-logout w-100">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        <div class="storage-info">
            <span>System v2.4.1</span>
        </div>
    </div>
</aside>

{{-- Overlay for mobile --}}
<div class="sidebar-overlay" id="sidebarOverlay"></div>