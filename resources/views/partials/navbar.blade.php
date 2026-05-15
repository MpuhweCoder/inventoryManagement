<header class="top-navbar">
    <div class="navbar-left">
        <button class="menu-toggle" id="menuToggle">
            <i data-lucide="menu"></i>
        </button>
        <div class="page-breadcrumb">
            <span class="breadcrumb-page">@yield('page-title', 'Dashboard')</span>
        </div>
    </div>

    <div class="navbar-right">
        {{-- Search --}}
        <div class="navbar-search" id="navbarSearch">
            <i data-lucide="search" class="search-icon"></i>
            <input type="text" id="globalSearch" placeholder="Search products..." autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>

        {{-- Notifications --}}
        <div class="navbar-action" id="notifToggle">
            <i data-lucide="bell"></i>
            @if(isset($lowStockCount) && $lowStockCount > 0)
                <span class="action-badge">{{ $lowStockCount }}</span>
            @endif
        </div>

        {{-- Notification Dropdown --}}
        <div class="notif-dropdown" id="notifDropdown">
            <div class="notif-header">
                <span>Notifications</span>
                <span class="notif-count">{{ $lowStockCount ?? 0 }} alerts</span>
            </div>
            <div class="notif-list">
                @forelse($lowStockProducts ?? [] as $product)
                    <div class="notif-item warning">
                        <i data-lucide="alert-triangle"></i>
                        <div>
                            <strong>{{ $product->name }}</strong>
                            <span>Low stock: {{ $product->quantity }} units left</span>
                        </div>
                    </div>
                @empty
                    <div class="notif-empty">
                        <i data-lucide="check-circle"></i>
                        <span>All stock levels are healthy</span>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- User Menu --}}
        <div class="navbar-user" id="userMenuToggle">
            <div class="user-avatar-sm">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            <i data-lucide="chevron-down"></i>
        </div>

        <div class="user-dropdown" id="userDropdown">
            <a href="{{ route('profile') }}" class="dropdown-option">
                <i data-lucide="user"></i> Profile
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="dropdown-option text-danger">
                    <i data-lucide="log-out"></i> Logout
                </button>
            </form>
        </div>
    </div>
</header>