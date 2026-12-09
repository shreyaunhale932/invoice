<aside class="admin-sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="{{ route('superadmin.dashboard') }}">
            <img src="{{ asset('superadmin-assets/img/logo.png') }}" alt="JewelERP" class="sidebar-logo-image">
        </a>
    </div>

    <!-- Sidebar Navigation -->
    <div class="sidebar-menu">
        <div class="collapse show" id="dashboardMenu">
            <div class="submenu menu1">
                <a href="{{ route('superadmin.dashboard') }}" class="{{ Request::routeIs('superadmin.dashboard', 'dashboard') ? 'active' : '' }}">Dashboard</a>
            </div>
        </div>

        <!-- Customers -->
        <button type="button" class="menu-heading" data-bs-toggle="collapse"
                data-bs-target="#customersMenu" aria-controls="customersMenu"
                aria-expanded="true">
            <span><i class="bi bi-people"></i> CUSTOMERS</span>
            <i class="bi bi-chevron-down"></i>
        </button>

        <div class="collapse show" id="customersMenu">
            <div class="submenu">
                <a href="{{ route('superadmin.customers') }}" class="{{ Request::routeIs('superadmin.customers', 'createAdmin') ? 'active' : '' }}">Customer Management</a>
                <a href="{{ route('superadmin.orders') }}" class="{{ Request::routeIs('superadmin.orders') ? 'active' : '' }}">Orders</a>
                <a href="{{ route('superadmin.subscribers') }}" class="{{ Request::routeIs('superadmin.subscribers') ? 'active' : '' }}">Subscribers</a>
            </div>
        </div>

        <!-- Commercial -->
        <button type="button" class="menu-heading" data-bs-toggle="collapse"
                data-bs-target="#commercialMenu" aria-controls="commercialMenu"
                aria-expanded="true">
            <span><i class="bi bi-credit-card"></i> COMMERCIAL</span>
            <i class="bi bi-chevron-down"></i>
        </button>

        <div class="collapse show" id="commercialMenu">
            <div class="submenu">
             <!--   <a href="{{ route('superadmin.plans') }}" class="{{ Request::routeIs('superadmin.plans') ? 'active' : '' }}">Plans &amp; Pricing</a> -->
                <a href="{{ route('superadmin.coupons') }}" class="{{ Request::routeIs('superadmin.coupons') ? 'active' : '' }}">Coupons &amp; Offers</a>
            </div>
        </div>

        <!-- Growth -->
        <button type="button" class="menu-heading" data-bs-toggle="collapse"
                data-bs-target="#growthMenu" aria-controls="growthMenu"
                aria-expanded="true">
            <span><i class="bi bi-bar-chart"></i> GROWTH</span>
            <i class="bi bi-chevron-down"></i>
        </button>

        <div class="collapse show" id="growthMenu">
            <div class="submenu">
                <a href="{{ route('superadmin.leads') }}" class="{{ Request::routeIs('superadmin.leads', 'superadmin.demo-requests', 'visitor') ? 'active' : '' }}">Leads &amp; Enquiries</a>
            </div>
        </div>

        <!-- Operations -->
        <button type="button" class="menu-heading" data-bs-toggle="collapse"
                data-bs-target="#operationsMenu" aria-controls="operationsMenu"
                aria-expanded="true">
            <span><i class="bi bi-headset"></i> OPERATIONS</span>
            <i class="bi bi-chevron-down"></i>
        </button>

        <div class="collapse show" id="operationsMenu">
            <div class="submenu">
                <a href="{{ route('superadmin.support-tickets') }}" class="{{ Request::routeIs('superadmin.support-tickets') ? 'active' : '' }}">
                    Support &amp; Tickets
                    <span class="menu-badge">24</span>
                </a>
                <a href="{{ route('superadmin.reports') }}" class="{{ Request::routeIs('superadmin.reports') ? 'active' : '' }}">Reports &amp; Analytics</a>
                <a href="{{ route('superadmin.website-cms') }}" class="{{ Request::routeIs('superadmin.website-cms', 'superadmin.cms*') ? 'active' : '' }}">Website CMS</a>
                <a href="{{ route('superadmin.notifications') }}" class="{{ Request::routeIs('superadmin.notifications') ? 'active' : '' }}">Notifications</a>
            </div>
        </div>

        <!-- Administration -->
        <button type="button" class="menu-heading" data-bs-toggle="collapse"
                data-bs-target="#adminMenu" aria-controls="adminMenu"
                aria-expanded="true">
            <span><i class="bi bi-person-gear"></i> ADMINISTRATION</span>
            <i class="bi bi-chevron-down"></i>
        </button>

        <div class="collapse show" id="adminMenu">
            <div class="submenu">
                <a href="{{ route('superadmin.activity-logs') }}" class="{{ Request::routeIs('superadmin.activity-logs') ? 'active' : '' }}">Activity Logs</a>
                <a href="{{ route('superadmin.admin-team') }}" class="{{ Request::routeIs('superadmin.admin-team') ? 'active' : '' }}">Admin Team</a>
                <a href="{{ route('superadmin.staff-users') }}" class="{{ Request::routeIs('superadmin.staff-users') ? 'active' : '' }}">Staff &amp; Users</a>
                <a href="{{ route('superadmin.settings') }}" class="{{ Request::routeIs('superadmin.settings') ? 'active' : '' }}">Settings</a>
            </div>
        </div>
    </div>
</aside>
