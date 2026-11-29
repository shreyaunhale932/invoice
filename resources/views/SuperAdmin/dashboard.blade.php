@extends('layout.superadmin')

@section('title', 'Dashboard - JewelERP Super Admin')

@section('content')
    <!-- WELCOME HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4 dashboard-welcome">
        <div>
            <h5 class="welcome-title">{{ $greeting }}, {{ $userName }}</h5>
            <p class="welcome-subtitle mb-0">
                Here's what's happening with JewelERP today.
            </p>
        </div>

        <div class="dropdown dashboard-date-filter">
            <button class="dashboard-date-btn"
                    type="button"
                    id="dashboardDateFilter"
                    data-bs-toggle="dropdown"
                    aria-expanded="false">
                <span class="dashboard-date-label">
                    <i class="bi bi-calendar3"></i>
                    <span id="dashboardDateLabel">{{ $period ?? '30 Days' }}</span>
                </span>
                <i class="bi bi-chevron-down"></i>
            </button>
            <ul class="dropdown-menu dashboard-date-menu" aria-labelledby="dashboardDateFilter">
                <li><button class="dropdown-item dashboard-date-option" type="button">30 Days</button></li>
                <li><button class="dropdown-item dashboard-date-option" type="button">7 Days</button></li>
                <li><button class="dropdown-item dashboard-date-option" type="button">Today</button></li>
                <li><button class="dropdown-item dashboard-date-option" type="button">90 Days</button></li>
            </ul>
        </div>
    </div>

    <!-- ================= STATISTICS CARDS ================= -->
    <div class="row g-2 mb-4">
        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.customers') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Total registered businesses</div>
                        <div class="stat-number">{{ number_format($totalBusinesses) }}</div>
                        <div class="stat-growth">{{ $activeAdmins }} active tenants</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.customers') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Active users</div>
                        <div class="stat-number">{{ number_format($activeAdmins) }}</div>
                        <div class="stat-growth">
                            {{ $totalBusinesses > 0 ? round(($activeAdmins / $totalBusinesses) * 100, 1) : 0 }}% of total
                        </div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.leads') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="bi bi-stopwatch"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Demo &amp; lead enquiries</div>
                        <div class="stat-number">{{ number_format($totalDemoRequests + $totalVisitors) }}</div>
                        <div class="stat-growth">{{ $totalDemoRequests }} demo requests</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.subscribers') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Paid subscribers</div>
                        <div class="stat-number">862</div>
                        <div class="stat-growth">+10.8% vs last month</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.customers') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="bi bi-calendar-x"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Inactive accounts</div>
                        <div class="stat-number">{{ number_format($inactiveAdmins) }}</div>
                        <div class="stat-growth down">Needs attention</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.subscribers') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Expired subscriptions</div>
                        <div class="stat-number">16</div>
                        <div class="stat-growth down">-2.4% vs last month</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.reports') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="bi bi-bar-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Total revenue</div>
                        <div class="stat-number">₹54.82L</div>
                        <div class="stat-growth">+14.7% vs last month</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>

        <div class="col-6 col-lg-3">
            <a href="{{ route('superadmin.reports') }}" class="text-decoration-none">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-label">Monthly recurring revenue</div>
                        <div class="stat-number">₹18.42L</div>
                        <div class="stat-growth">+11.8% vs last month</div>
                    </div>
                    <i class="bi bi-chevron-right stat-arrow"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- ================= REVENUE + SUBSCRIPTION ================= -->
    <div class="row g-3 mb-3">
        <!-- Revenue Overview -->
        <div class="col-lg-6">
            <div class="dashboard-panel graph-panel">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="panel-title">Revenue overview</h6>
                        <p class="panel-subtitle mb-0">
                            Gross revenue across all subscription plans
                        </p>
                    </div>

                    <div class="dropdown">
                        <button class="graph-filter" type="button" id="revenuePeriodFilter"
                                data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="Revenue chart period">
                            <span id="revenuePeriodLabel">Last 6 months</span>
                            <i class="bi bi-chevron-down" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end graph-filter-menu"
                            aria-labelledby="revenuePeriodFilter">
                            <li><button class="dropdown-item graph-filter-option" type="button" data-period="Last 6 months">Last 6 months</button></li>
                            <li><button class="dropdown-item graph-filter-option" type="button" data-period="Last 12 months">Last 12 months</button></li>
                            <li><button class="dropdown-item graph-filter-option" type="button" data-period="This year">This year</button></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-2">
                    <strong class="revenue-value">₹54.8L</strong>
                    <span class="growth-pill">+14.7% growth</span>
                </div>

                <div class="revenue-chart">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Subscription Distribution -->
        <div class="col-lg-6">
            <div class="dashboard-panel graph-panel">
                <h6 class="panel-title">Subscription distribution</h6>
                <p class="panel-subtitle">
                    Active subscriptions by plan
                </p>

                <div class="subscription-content">
                    <div class="subscription-chart">
                        <canvas id="subscriptionChart"></canvas>
                        <div class="donut-center">
                            <strong>1,246</strong>
                            <span>Total</span>
                        </div>
                    </div>

                    <div class="subscription-legend">
                        <div>
                            <span class="legend-dot premium"></span>
                            Premium
                            <strong>35%</strong>
                        </div>
                        <div>
                            <span class="legend-dot standard"></span>
                            Standard
                            <strong>29%</strong>
                        </div>
                        <div>
                            <span class="legend-dot basic"></span>
                            Basic
                            <strong>21%</strong>
                        </div>
                        <div>
                            <span class="legend-dot enterprise"></span>
                            Enterprise
                            <strong>15%</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= REGISTRATION + FUNNEL ================= -->
    <div class="row g-3 mb-3">
        <!-- Registration Growth -->
        <div class="col-lg-6">
            <div class="dashboard-panel graph-panel">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="panel-title">Registration growth</h6>
                        <p class="panel-subtitle">
                            New businesses in the last 7 days
                        </p>
                    </div>

                    <a href="{{ route('superadmin.customers') }}" class="view-all">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="registration-chart">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Trial Conversion Funnel -->
        <div class="col-lg-6">
            <div class="dashboard-panel graph-panel">
                <h6 class="panel-title">Trial conversion funnel</h6>
                <p class="panel-subtitle">
                    From trial started to paid
                </p>

                <div class="funnel-container">
                    <div class="funnel-item funnel-one">
                        <span>Trials started</span>
                        <strong>324</strong>
                    </div>
                    <div class="funnel-item funnel-two">
                        <span>Activated</span>
                        <strong>266</strong>
                    </div>
                    <div class="funnel-item funnel-three">
                        <span>Engaged</span>
                        <strong>198</strong>
                    </div>
                    <div class="funnel-item funnel-four">
                        <span>Converted</span>
                        <strong>138</strong>
                    </div>
                </div>

                <div class="conversion-rate">
                    <strong>42%</strong>
                    <span>
                        Overall conversion rate<br>
                        <b>+5.2%</b> from last month
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= RECENT REGISTRATIONS + ACTIVITY ================= -->
    <div class="row g-3 mb-3">
        <!-- Recent Registrations -->
        <div class="col-lg-8">
            <div class="dashboard-panel">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="panel-title">Recent registrations</h6>
                        <p class="panel-subtitle">
                            Latest businesses joining JewelERP
                        </p>
                    </div>

                    <a href="{{ route('superadmin.customers') }}" class="view-all">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="registration-list">
                    @php
                        $colorClasses = ['company-blue', 'company-purple', 'company-green', 'company-orange'];
                    @endphp
                    @forelse ($recentAdmins as $idx => $admin)
                        @php
                            $bizName = $admin->company ?: $admin->name;
                            $words = preg_split('/\s+/', trim($bizName));
                            $initials = count($words) >= 2
                                ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                                : strtoupper(substr($bizName, 0, 2));
                            $location = implode(', ', array_filter([$admin->city, $admin->state])) ?: ($admin->email ?? '-');
                            $colorClass = $colorClasses[$idx % count($colorClasses)];
                        @endphp
                        <div class="registration-item">
                            <div class="company-icon {{ $colorClass }}">{{ $initials }}</div>
                            <div class="company-info">
                                <strong>{{ $bizName }}</strong>
                                <span>{{ $location }}</span>
                            </div>
                            <div class="company-status">
                                @if ($admin->status === 'active')
                                    <span class="status-active">● Active</span>
                                @else
                                    <span class="status-trial">● {{ ucfirst($admin->status ?? 'Inactive') }}</span>
                                @endif
                                <small>{{ $admin->created_at ? $admin->created_at->diffForHumans() : '-' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted py-4 text-center" style="font-size: 13px;">
                            No businesses registered yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Admin Activity -->
        <div class="col-lg-4">
            <div class="dashboard-panel">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="panel-title">Admin activity</h6>
                    <a href="{{ route('superadmin.activity-logs') }}" class="view-all">View logs →</a>
                </div>

                <p class="panel-subtitle">
                    Latest actions by your team
                </p>

                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon company-blue">
                            <i class="bi bi-person-plus"></i>
                        </div>
                        <div>
                            <strong>New business registered</strong>
                            <p>{{ $recentAdmins->first() ? ($recentAdmins->first()->company ?: $recentAdmins->first()->name) . ' joined JewelERP' : 'Shree Jewellers registered a new trial' }}</p>
                            <small>{{ $recentAdmins->first() && $recentAdmins->first()->created_at ? $recentAdmins->first()->created_at->diffForHumans() : '2 min ago' }}</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon company-green">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <div>
                            <strong>Payment received</strong>
                            <p>Business subscription paid ₹25,000</p>
                            <small>20 min ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon company-purple">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                        <div>
                            <strong>Subscription upgraded</strong>
                            <p>Premium plan activated</p>
                            <small>45 min ago</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon company-orange">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <div>
                            <strong>Coupon created</strong>
                            <p>NEWYEAR25 discount published</p>
                            <small>1 hr ago</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= BILLING SUMMARY ================= -->
    <div class="row g-3 billing-summary">
        <div class="col-lg-4">
            <section class="billing-card" aria-labelledby="upcomingRenewalsTitle">
                <div class="billing-card-header">
                    <h6 id="upcomingRenewalsTitle">Upcoming renewals</h6>
                    <a href="{{ route('superadmin.subscribers') }}" aria-label="View upcoming renewals">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="billing-list">
                    <div class="billing-item">
                        <div class="billing-avatar company-blue">MI</div>
                        <div class="billing-info">
                            <strong>Mira Fine Jewellery</strong>
                            <span>₹14,160 · 20 Jun</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-purple">NA</div>
                        <div class="billing-info">
                            <strong>Nayra Gold House</strong>
                            <span>₹35,400 · 23 Jun</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-green">AU</div>
                        <div class="billing-info">
                            <strong>Aurum Jewels</strong>
                            <span>₹1,18,800 · 26 Jun</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="billing-card" aria-labelledby="expiringTrialsTitle">
                <div class="billing-card-header">
                    <h6 id="expiringTrialsTitle">Expiring trials</h6>
                    <a href="{{ route('superadmin.subscribers') }}" aria-label="View expiring trials">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="billing-list">
                    <div class="billing-item">
                        <div class="billing-avatar company-blue">CA</div>
                        <div class="billing-info">
                            <strong>Carat Craft</strong>
                            <span>1 day remaining</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-purple">GI</div>
                        <div class="billing-info">
                            <strong>Givaara Studio</strong>
                            <span>3 days remaining</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-green">NA</div>
                        <div class="billing-info">
                            <strong>Navkaar Ornaments</strong>
                            <span>10 days remaining</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="col-lg-4">
            <section class="billing-card billing-payments" aria-labelledby="recentPaymentsTitle">
                <div class="billing-card-header">
                    <h6 id="recentPaymentsTitle">Recent payments</h6>
                    <a href="{{ route('superadmin.orders') }}" aria-label="View recent payments">
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="billing-list">
                    <div class="billing-item">
                        <div class="billing-avatar company-blue">AU</div>
                        <div class="billing-info">
                            <strong>Aurum Jewels</strong>
                            <span>₹1,18,800 · Success</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-purple">NA</div>
                        <div class="billing-info">
                            <strong>Nayra Gold House</strong>
                            <span>₹35,400 · Success</span>
                        </div>
                    </div>

                    <div class="billing-item">
                        <div class="billing-avatar company-green">RA</div>
                        <div class="billing-info">
                            <strong>Ratanlal &amp; Sons</strong>
                            <span>₹2,950 · Failed</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    window.superadminChartData = {
        registrationLabels: {!! json_encode($registrationLabels ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun']) !!},
        registrationValues: {!! json_encode($registrationValues ?? [0, 0, 0, 0, 0, 0, 0]) !!}
    };
</script>
@endsection
