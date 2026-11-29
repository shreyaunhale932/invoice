@php
    $superUser = Auth::user();
    $superInitials = 'SA';
    if ($superUser && !empty($superUser->name)) {
        $parts = preg_split('/\s+/', trim($superUser->name));
        if (count($parts) >= 2) {
            $superInitials = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
        } else {
            $superInitials = strtoupper(substr($superUser->name, 0, 2));
        }
    }
@endphp

<header class="admin-navbar">
    <!-- Sidebar Toggle -->
    <button class="toggle-sidebar" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Search -->
    <div class="navbar-search">
        <i class="bi bi-search"></i>
        <input type="text"
               placeholder="Search..."
               aria-label="Search businesses, payments, and trials"
               aria-keyshortcuts="Control+K Meta+K"
               id="navbarSearch">
        <kbd class="navbar-search-shortcut" aria-hidden="true">⌘ K</kbd>
    </div>

    <!-- Right Actions -->
    <div class="navbar-actions">
        <a href="{{ route('superadmin.support-tickets') }}" class="btn btn-link p-0 text-decoration-none d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; color: #52617a; font-size: 18px;" title="Support &amp; Help">
            <i class="bi bi-headset"></i>
        </a>

        <a href="{{ route('superadmin.notifications') }}" class="btn btn-link p-0 text-decoration-none d-flex align-items-center justify-content-center position-relative" style="width: 36px; height: 36px; color: #52617a; font-size: 18px;" title="Notifications">
            <i class="bi bi-bell"></i>
            <span class="notification-dot"></span>
        </a>

        <!-- Profile -->
        <div class="dropdown">
            <button class="user-avatar"
                    data-bs-toggle="dropdown"
                    type="button"
                    aria-expanded="false">
                {{ $superInitials }}
            </button>

            <ul class="dropdown-menu dropdown-menu-end">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-semibold" style="font-size: 13px; color: #182235;">{{ $superUser->name ?? 'Super Admin' }}</div>
                    <div class="text-muted" style="font-size: 11px;">{{ $superUser->email ?? '' }}</div>
                </li>
                <li>
                    <a class="dropdown-item mt-1" href="{{ route('superadmin.admin-team') }}">
                        <i class="bi bi-person me-2"></i> My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="{{ route('superadmin.settings') }}">
                        <i class="bi bi-gear me-2"></i> Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>
