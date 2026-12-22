@extends('layout.superadmin')

@section('title', 'Customer Management - JewelERP Super Admin')

@section('content')
    <div class="customer-page">
        <!-- BREADCRUMB -->
        <div class="breadcrumb-area">
            <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
            <i class="bi bi-chevron-right"></i>
            <span class="current">Customer Management</span>
        </div>

        <!-- HEADER -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Customer Management</h1>
                <p class="page-description">
                    One centralized record for every JewelERP customer, trial, subscription and payment.
                </p>
            </div>

            <div class="header-actions">
                <button class="btn-custom" id="exportCustomersBtn" type="button">
                    <i class="bi bi-download me-2"></i> Export
                </button>

                <button class="btn-custom btn-primary-custom" type="button" data-bs-toggle="modal"
                    data-bs-target="#addCustomerAdminModal">
                    <i class="bi bi-plus-lg me-2"></i> Add customer
                </button>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-card">
            <div class="stat-item">
                <div class="stat-label">Total users</div>
                <div class="stat-value">{{ number_format($totalUsers) }}</div>
                <div class="stat-note">+{{ $thisMonthUsers }} this month</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ number_format($activeUsers) }}</div>
                <div class="stat-note">{{ $totalUsers > 0 ? round(($activeUsers / $totalUsers) * 100) : 0 }}% of total</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Tenant databases</div>
                <div class="stat-value">{{ $users->whereNotNull('db_name')->count() }}</div>
                <div class="stat-note">Provisioned schemas</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Inactive / Suspended</div>
                <div class="stat-value">{{ number_format($inactiveUsers) }}</div>
                <div class="stat-note">Needs attention</div>
            </div>
        </div>

        <!-- FILTERS -->
        <div class="filter-card">
            <div class="tabs-row" id="customerStatusTabs">
                <button class="customer-tab active" type="button" data-filter="all">All Users</button>
                <button class="customer-tab" type="button" data-filter="active">Active Users</button>
                <button class="customer-tab" type="button" data-filter="inactive">Inactive Users</button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="customerSearch" placeholder="Search records...">
                </div>

                <div class="d-flex gap-2">
                    <select class="filter-select" id="customerStatusSelect">
                        <option value="all">All status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>

                    <button class="filter-button" type="button" id="downloadCustomersTableBtn" title="Download CSV">
                        <i class="bi bi-download"></i>
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="customer-table admin-customer-table" id="customersAdminTable">
                    <thead>
                        <tr>
                            <th>User / Admin</th>
                            <th>Email</th>
                            <th>Mobile Number</th>
                            <th>Role</th>
                            <th>Company</th>
                            <th>Location</th>
                            <th>Database</th>
                            <th>Status</th>
                            <th>Created on</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="customerTableBody">
                        @forelse ($users as $user)
                            @php
                                $locationParts = array_filter([$user->city, $user->state]);
                                $locationStr = implode(', ', $locationParts) ?: ($user->address ?: '-');
                                $initial = strtoupper(substr($user->name ?? 'A', 0, 1));
                                $isActive = strtolower($user->status ?? 'active') === 'active';

                                $subscriptionData = $user->activeSubscription
                                    ? [
                                        'plan_name' => $user->activeSubscription->plan_name,
                                        'billing_cycle' => $user->activeSubscription->billing_cycle,
                                        'amount' => $user->activeSubscription->amount,
                                        'currency' => $user->activeSubscription->currency,
                                        'started_at' => $user->activeSubscription->started_at?->format('d M Y'),
                                        'ends_at' => $user->activeSubscription->ends_at?->format('d M Y'),
                                        'next_schedule_date' => $user->activeSubscription->next_schedule_date?->format(
                                            'd M Y',
                                        ),
                                        'status' => $user->activeSubscription->status,
                                    ]
                                    : null;

                                $paymentsData = $user->subscriptions
                                    ->flatMap(function ($subscription) {
                                        return $subscription->payments;
                                    })
                                    ->where('payment_type', 'CHARGE')
                                    ->sortByDesc('paid_at')
                                    ->values()
                                    ->map(function ($payment) {
                                        return [
                                            'transaction_id' => $payment->cashfree_payment_id,
                                            'payment_method' => $payment->payment_method,
                                            'paid_at' => $payment->paid_at
                                                ? \Carbon\Carbon::parse($payment->paid_at)->format('d M Y')
                                                : null,
                                            'amount' => $payment->amount,
                                            'currency' => $payment->currency,
                                            'status' => $payment->status,
                                        ];
                                    });
                            @endphp
                            <tr data-status="{{ $isActive ? 'active' : 'inactive' }}">
                                <td>
                                    <div class="customer-name-cell">
                                        <div class="customer-avatar">{{ $initial }}</div>
                                        <div>
                                            <div class="customer-name">{{ $user->name }}</div>
                                            <div class="customer-owner">&#64;{{ $user->username }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->phone ?? 'N/A' }}</td>
                                <td><span class="customer-role-badge"><i class="bi bi-person-fill-gear"
                                            aria-hidden="true"></i> Admin</span></td>
                                <td>{{ $user->company ?: '-' }}</td>
                                <td>{{ $locationStr }}</td>
                                <td>
                                    @if ($user->db_name)
                                        <i class="bi bi-database-fill text-secondary me-1"
                                            aria-hidden="true"></i>{{ $user->db_name }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if ($isActive)
                                        <span class="status-badge status-active">● Active</span>
                                    @else
                                        <span class="status-badge status-expired">● Inactive</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : 'N/A' }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-1">
                                        <button class="view-admin-drawer-btn" type="button" title="View details"
                                            data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                            data-username="{{ $user->username }}" data-email="{{ $user->email }}"
                                            data-phone="{{ $user->phone ?? 'N/A' }}"
                                            data-company="{{ $user->company ?? '-' }}"
                                            data-dbname="{{ $user->db_name ?? '-' }}"
                                            data-address="{{ $user->address ?? '' }}" data-city="{{ $user->city ?? '' }}"
                                            data-state="{{ $user->state ?? '' }}"
                                            data-pincode="{{ $user->pincode ?? '' }}"
                                            data-status="{{ $user->status ?? 'active' }}"
                                            data-created="{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}"
                                            data-subscription='@json($subscriptionData)'
                                            data-payments='@json($paymentsData)'>
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                        <button class="text-danger delete-admin-trigger" type="button"
                                            title="Delete admin" data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}" data-bs-toggle="modal"
                                            data-bs-target="#deleteAdminModal">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">No registered admin customers
                                    found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div id="customerRecordCount">Showing {{ $users->count() }} of {{ $users->count() }}</div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <!-- ADD ADMIN MODAL -->
    <div class="modal fade" id="addCustomerAdminModal" tabindex="-1" aria-labelledby="addCustomerAdminTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg create-ticket-dialog">
            <div class="modal-content create-ticket-modal">
                <div class="modal-header create-ticket-header">
                    <div class="create-ticket-icon">
                        <i class="bi bi-plus-lg"></i>
                    </div>
                    <div class="create-ticket-heading">
                        <h4 id="addCustomerAdminTitle">Add Customer / Admin</h4>
                        <p>Create a tenant admin account and provision its database.</p>
                    </div>
                    <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form action="{{ route('admin.store') }}" method="POST">
                    @csrf
                    <div class="modal-body create-ticket-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ticket-form-label">First Name <span>*</span></label>
                                <input name="first_name" type="text" class="form-control ticket-form-control"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Last Name <span>*</span></label>
                                <input name="last_name" type="text" class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Username <span>*</span></label>
                                <input name="username" type="text" class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Email <span>*</span></label>
                                <input name="email" type="email" class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Mobile Number <span>*</span></label>
                                <input name="phone" type="text" class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Company / Business</label>
                                <input name="company" type="text" class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">Password <span>*</span></label>
                                <input name="password" type="password" class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">Confirm Password <span>*</span></label>
                                <input name="password_confirmation" type="password"
                                    class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">Status <span>*</span></label>
                                <select name="status" class="form-control ticket-form-control" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">City</label>
                                <input name="city" type="text" class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">State</label>
                                <select name="state" class="form-control ticket-form-control">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">Pincode</label>
                                <input name="pincode" type="text" class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-12">
                                <label class="ticket-form-label">Address</label>
                                <input name="address" type="text" class="form-control ticket-form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer create-ticket-footer">
                        <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="ticket-save-btn">Create Customer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- EDIT ADMIN MODAL -->
    <div class="modal fade" id="editCustomerAdminModal" tabindex="-1" aria-labelledby="editCustomerAdminTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg create-ticket-dialog">
            <div class="modal-content create-ticket-modal">
                <div class="modal-header create-ticket-header">
                    <div class="create-ticket-icon">
                        <i class="bi bi-pencil"></i>
                    </div>
                    <div class="create-ticket-heading">
                        <h4 id="editCustomerAdminTitle">Edit Customer</h4>
                        <p>Update tenant admin profile and status.</p>
                    </div>
                    <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <form id="editCustomerAdminForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body create-ticket-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="ticket-form-label">Full Name <span>*</span></label>
                                <input name="name" id="editAdminName" type="text"
                                    class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Email <span>*</span></label>
                                <input name="email" id="editAdminEmail" type="email"
                                    class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Mobile Number <span>*</span></label>
                                <input name="phone" id="editAdminPhone" type="text"
                                    class="form-control ticket-form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Company</label>
                                <input name="company" id="editAdminCompany" type="text"
                                    class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">Status <span>*</span></label>
                                <select name="status" id="editAdminStatus" class="form-control ticket-form-control"
                                    required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="ticket-form-label">New Password (Optional)</label>
                                <input name="password" type="password" class="form-control ticket-form-control"
                                    placeholder="Leave blank to keep current">
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">City</label>
                                <input name="city" id="editAdminCity" type="text"
                                    class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">State</label>
                                <select name="state" id="editAdminState" class="form-control ticket-form-control">
                                    <option value="">Select State</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state }}">{{ $state }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="ticket-form-label">Pincode</label>
                                <input name="pincode" id="editAdminPincode" type="text"
                                    class="form-control ticket-form-control">
                            </div>
                            <div class="col-md-12">
                                <label class="ticket-form-label">Address</label>
                                <input name="address" id="editAdminAddress" type="text"
                                    class="form-control ticket-form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer create-ticket-footer">
                        <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="ticket-save-btn">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- DELETE ADMIN MODAL -->
    <div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content create-ticket-modal">
                <div class="modal-header create-ticket-header">
                    <div class="create-ticket-heading">
                        <h4>Delete Customer</h4>
                        <p>Are you sure you want to delete <strong id="deleteAdminName">this admin</strong> and their
                            tenant database?</p>
                    </div>
                    <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <form id="deleteAdminForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-footer create-ticket-footer">
                        <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- PROFILE OVERLAY & DRAWER -->
    <div class="profile-overlay" id="profileOverlay"></div>

    <div class="profile-drawer customer-management-profile-drawer" id="profileDrawer">

        <div class="profile-header">

            <div class="profile-header-top">
                <div>
                    <div class="profile-small-label">Detail view</div>
                    <div class="profile-title">Customer profile</div>
                </div>

                <button class="close-profile" id="closeProfile">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

        </div>

        <!-- CUSTOMER INFORMATION -->
        <div class="profile-customer-info">

            <div class="profile-avatar" id="profileAvatar">SH</div>

            <div>
                <div class="profile-customer-name" id="profileBusiness">Shree Jewellers</div>
                <div class="profile-customer-meta">
                    <span id="profileCustomerId">JER-1048</span>
                    &nbsp;•&nbsp;
                    <span class="status-badge status-active" id="profileStatus">Active</span>
                </div>
            </div>

        </div>

        <!-- PROFILE TABS -->
        <div class="profile-tabs">

            <button class="profile-tab active" data-tab="overview">Overview</button>
            <button class="profile-tab" data-tab="personal">Personal & Address</button>
            <button class="profile-tab" data-tab="orders"></button>
            <button class="profile-tab" data-tab="subscription">Subscription</button>
            <button class="profile-tab" data-tab="payments">Payments</button>
            <button class="profile-tab" data-tab="coupons">Coupons</button>
            <button class="profile-tab" data-tab="activity">Activity</button>
            <button class="profile-tab" data-tab="support">Support</button>

        </div>

        <!-- PROFILE CONTENT -->
        <div class="profile-body">

            <div class="profile-content active" id="tab-overview">

                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Full Name</label>
                        <strong id="fieldOwner">Rohan Mehta</strong>
                        <input type="text" id="inputOwner" required>
                    </div>

                    <div class="profile-field">
                        <label>Customer ID</label>
                        <strong id="fieldCustomerId">JER-1048</strong>
                        <input type="text" id="inputCustomerId" required>
                    </div>

                    <div class="profile-field">
                        <label>Email</label>
                        <strong id="fieldEmail">rohan@shreejewellers.in</strong>
                        <input type="email" id="inputEmail" required>
                    </div>

                    <div class="profile-field">
                        <label>Phone Number</label>
                        <strong id="fieldPhone">+91 98201 44567</strong>
                        <input type="text" id="inputPhone" required>
                    </div>

                    <div class="profile-field">
                        <label>Account Status</label>
                        <strong id="fieldStatus">Active</strong>
                        <input type="text" id="inputStatus" required>
                    </div>

                    <div class="profile-field">
                        <label>Registration Date</label>
                        <strong id="fieldDate">18 Jun 2025</strong>
                        <input type="text" id="inputDate" required>
                    </div>

                    <div class="profile-field">
                        <label>Last Login</label>
                        <strong id="fieldLogin">1 hr ago</strong>
                        <input type="text" id="inputLogin" required>
                    </div>

                    <div class="profile-field">
                        <label>Business</label>
                        <strong id="fieldBusiness">Shree Jewellers</strong>
                        <input type="text" id="inputBusiness" required>
                    </div>

                </div>

            </div>


            <div class="profile-content" id="tab-personal">
                <section class="customer-profile-section">
                    <h2 class="customer-profile-section-title">Personal information</h2>
                    <div class="profile-grid">
                        <div class="profile-field">
                            <label>Full Name</label>
                            <strong id="personalName">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>Username</label>
                            <strong id="personalUsername">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>Email</label>
                            <strong id="personalEmail">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>Mobile Number</label>
                            <strong id="personalPhone">-</strong>
                        </div>
                    </div>
                </section>

                <section class="customer-profile-section">
                    <h2 class="customer-profile-section-title">Address</h2>
                    <div class="profile-grid">
                        <div class="profile-field">
                            <label>Address</label>
                            <strong id="personalAddress">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>City</label>
                            <strong id="personalCity">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>State</label>
                            <strong id="personalState">-</strong>
                        </div>
                        <div class="profile-field">
                            <label>PIN Code</label>
                            <strong id="personalPincode">-</strong>
                        </div>
                    </div>
                </section>
            </div>


            <div class="profile-content" id="tab-orders">
                <div class="customer-order-table-wrap">
                    <table class="customer-order-table">
                        <thead>
                            <tr>
                                <th>ORDER / PRODUCT</th>
                                <th>AMOUNT</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <strong>ORD-10482</strong>
                                    <span>Gold Inventory Suite · 18 Jun 2025 · Qty 1</span>
                                </td>
                                <td><strong>₹1,18,800</strong></td>
                                <td><span class="customer-order-status is-completed">Completed</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>ORD-10481</strong>
                                    <span>Premium ERP License · 18 Jun 2025 · Qty 3</span>
                                </td>
                                <td><strong>₹35,400</strong></td>
                                <td><span class="customer-order-status is-processing">Processing</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <strong>ORD-10480</strong>
                                    <span>POS Add-on · 17 Jun 2025 · Qty 1</span>
                                </td>
                                <td><strong>₹8,850</strong></td>
                                <td><span class="customer-order-status is-pending">Pending</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="profile-content" id="tab-subscription">
                <div id="subscriptionList"></div>
            </div>

            <div class="profile-content" id="tab-payments">
                <div id="paymentList"></div>
            </div>

            <div class="profile-content" id="tab-coupons">
                <section class="customer-coupons">
                    <h2 class="customer-profile-section-title">Coupons for this customer</h2>
                    <p class="customer-coupons-help">Turn offers on or off for Elara Diamonds. Enabled coupons can be used
                        at checkout.</p>

                    <div class="customer-coupon-list">
                        <div class="customer-coupon-row">
                            <span class="customer-coupon-code">WELCOME25</span>
                            <div class="customer-coupon-description">
                                <strong>First signup offer</strong>
                                <span>₹2,500 off · Available once on the customer's first paid subscription</span>
                            </div>
                            <div class="customer-coupon-control">
                                <button class="customer-coupon-toggle is-on" type="button" role="switch"
                                    aria-checked="true" aria-label="WELCOME25 coupon" data-code="WELCOME25">
                                    <span></span>
                                </button>
                                <span class="customer-coupon-state is-enabled">Enabled</span>
                            </div>
                        </div>
                        <div class="customer-coupon-row">
                            <span class="customer-coupon-code">ANNUAL10</span>
                            <div class="customer-coupon-description">
                                <strong>Annual plan offer</strong>
                                <span>10% off · Applies when this customer selects annual billing</span>
                            </div>
                            <div class="customer-coupon-control">
                                <button class="customer-coupon-toggle" type="button" role="switch"
                                    aria-checked="false" aria-label="ANNUAL10 coupon" data-code="ANNUAL10">
                                    <span></span>
                                </button>
                                <span class="customer-coupon-state">Disabled</span>
                            </div>
                        </div>
                        <div class="customer-coupon-row">
                            <span class="customer-coupon-code">FESTIVE15</span>
                            <div class="customer-coupon-description">
                                <strong>Festive promotion</strong>
                                <span>15% off · Customer-specific promotional discount</span>
                            </div>
                            <div class="customer-coupon-control">
                                <button class="customer-coupon-toggle" type="button" role="switch"
                                    aria-checked="false" aria-label="FESTIVE15 coupon" data-code="FESTIVE15">
                                    <span></span>
                                </button>
                                <span class="customer-coupon-state">Disabled</span>
                            </div>
                        </div>
                    </div>

                    <div class="customer-coupon-notice" id="customerCouponNotice" aria-live="polite">
                        <i class="bi bi-ticket-perforated" aria-hidden="true"></i>
                        <div>
                            <strong id="customerCouponNoticeTitle">First signup coupon is enabled</strong>
                            <span id="customerCouponNoticeText">WELCOME25 will be suggested on this customer's first
                                subscription.</span>
                        </div>
                    </div>
                </section>
            </div>

            <div class="profile-content" id="tab-activity">
                <ol class="customer-activity-timeline" aria-label="Customer activity">
                    <li class="customer-activity-item">
                        <strong>Profile updated</strong>
                        <span>Today, 10:42 AM</span>
                    </li>
                    <li class="customer-activity-item">
                        <strong>Last login</strong>
                        <span>Today, 9:16 AM</span>
                    </li>
                    <li class="customer-activity-item">
                        <strong>Order ORD-10482 completed</strong>
                        <span>18 June 2025</span>
                    </li>
                    <li class="customer-activity-item">
                        <strong>Customer registered</strong>
                        <span>11 June 2025</span>
                    </li>
                </ol>
            </div>

            <div class="profile-content" id="tab-support">
                <section class="customer-profile-section">
                    <h2 class="customer-profile-section-title">Previous support tickets</h2>
                    <div class="profile-grid">
                        <div class="profile-field">
                            <label>Ticket ID</label>
                            <strong>TKT-4821</strong>
                        </div>
                        <div class="profile-field">
                            <label>Subject</label>
                            <strong>Invoice tax mismatch</strong>
                        </div>
                        <div class="profile-field">
                            <label>Priority</label>
                            <strong>High</strong>
                        </div>
                        <div class="profile-field">
                            <label>Ticket Status</label>
                            <strong>Resolved</strong>
                        </div>
                    </div>
                </section>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="profile-footer">



            <button id="editProfileBtn" type="button">
                <i class="bi bi-pencil me-2" id="editProfileIcon"></i><span id="editProfileLabel">Edit</span>
            </button>

            <button id="saveProfileBtn" class="save-btn" type="button">
                <i class="bi bi-check2 me-2"></i> Save changes
            </button>

        </div>

    </div>



@endpush

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('customerSearch');
            const statusSelect = document.getElementById('customerStatusSelect');
            const tabButtons = document.querySelectorAll('#customerStatusTabs .customer-tab');
            const tableBody = document.getElementById('customerTableBody');
            const countLabel = document.getElementById('customerRecordCount');

            let currentTabFilter = 'all';

            function filterRows() {
                const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
                const selectFilter = statusSelect ? statusSelect.value : 'all';
                const rows = tableBody ? Array.from(tableBody.querySelectorAll('tr[data-status]')) : [];
                let visible = 0;

                rows.forEach(function(row) {
                    const rowStatus = row.dataset.status || 'active';
                    const matchesTab = currentTabFilter === 'all' || rowStatus === currentTabFilter;
                    const matchesSelect = selectFilter === 'all' || rowStatus === selectFilter;
                    const matchesSearch = !q || row.textContent.toLowerCase().includes(q);
                    const show = matchesTab && matchesSelect && matchesSearch;
                    row.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                if (countLabel) {
                    countLabel.textContent = 'Showing ' + visible + ' of ' + rows.length;
                }
            }

            tabButtons.forEach(function(btn) {
                btn.addEventListener('click', function() {
                    tabButtons.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');
                    currentTabFilter = this.dataset.filter || 'all';
                    filterRows();
                });
            });

            if (searchInput) searchInput.addEventListener('input', filterRows);
            if (statusSelect) statusSelect.addEventListener('change', filterRows);

            // Drawer logic
            const drawer = document.getElementById('profileDrawer');
            const overlay = document.getElementById('profileOverlay');
            const closeBtn = document.getElementById('closeProfile');
            let activeAdminData = null;

            function closeDrawer() {
                if (!drawer || !overlay) return;
                drawer.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }

            function openAdminProfile(button) {
                if (!drawer || !overlay) return;

                activeAdminData = button.dataset;
                const company = activeAdminData.company && activeAdminData.company !== '-' ?
                    activeAdminData.company :
                    activeAdminData.name;
                const adminId = 'ADM-' + activeAdminData.id;
                const status = (activeAdminData.status || 'inactive').toLowerCase();
                const isActive = status === 'active';
                const setText = function(id, value) {
                    const element = drawer.querySelector('#' + id);
                    if (element) element.textContent = value || '-';
                };

                setText('profileAvatar', (company || 'A').trim().split(/\s+/).map(function(word) {
                    return word.charAt(0);
                }).join('').substring(0, 2).toUpperCase());
                setText('profileBusiness', company);
                setText('profileCustomerId', adminId);
                setText('profileStatus', '● ' + (isActive ? 'Active' : 'Inactive'));
                setText('fieldOwner', activeAdminData.name);
                setText('fieldCustomerId', adminId);
                setText('fieldEmail', activeAdminData.email);
                setText('fieldPhone', activeAdminData.phone);
                setText('fieldStatus', isActive ? 'Active' : 'Inactive');
                setText('fieldDate', activeAdminData.created);
                setText('fieldLogin', 'Not available');
                setText('fieldBusiness', company);


                // Personal information
                setText('personalName', activeAdminData.name);
                setText('personalUsername', activeAdminData.username);
                setText('personalEmail', activeAdminData.email);
                setText('personalPhone', activeAdminData.phone);

                // Address
                setText('personalAddress', activeAdminData.address);
                setText('personalCity', activeAdminData.city);
                setText('personalState', activeAdminData.state);
                setText('personalPincode', activeAdminData.pincode);
                const statusBadge = drawer.querySelector('#profileStatus');
                if (statusBadge) {
                    statusBadge.className = 'status-badge ' + (isActive ? 'status-active' : 'status-expired');
                }
                // Subscription details
                const subscriptionList = drawer.querySelector('#subscriptionList');
                const subscription = JSON.parse(activeAdminData.subscription || 'null');

                subscriptionList.innerHTML = '';

                if (!subscription) {
                    const message = document.createElement('p');
                    message.className = 'text-muted';
                    message.textContent = 'No Active Subscription';
                    subscriptionList.appendChild(message);
                } else {
                    const fields = [
                        ['Subscription Plan', subscription.plan_name],
                        ['Subscription Amount', (subscription.currency || '') + ' ' + (subscription.amount ??
                            '-')],
                        ['Billing Cycle', subscription.billing_cycle],
                        ['Start Date', subscription.started_at],
                        ['Expiry Date', subscription.ends_at],
                        ['Next Renewal Date', subscription.next_schedule_date],
                        ['Subscription Status', subscription.status]
                    ];

                    const grid = document.createElement('div');
                    grid.className = 'profile-grid';

                    fields.forEach(function(field) {
                        const wrapper = document.createElement('div');
                        wrapper.className = 'profile-field';

                        const label = document.createElement('label');
                        label.textContent = field[0];

                        const value = document.createElement('strong');
                        value.textContent = field[1] || '-';

                        wrapper.appendChild(label);
                        wrapper.appendChild(value);
                        grid.appendChild(wrapper);
                    });

                    subscriptionList.appendChild(grid);

                    // Payment history
                    const paymentList = drawer.querySelector('#paymentList');
                    const payments = JSON.parse(activeAdminData.payments || '[]');

                    paymentList.innerHTML = '';

                    if (!payments.length) {
                        const message = document.createElement('p');
                        message.className = 'text-muted';
                        message.textContent = 'No Payment History';
                        paymentList.appendChild(message);
                    } else {
                        payments.forEach(function(payment, index) {
                            const section = document.createElement('section');
                            section.className = 'customer-profile-section';

                            const heading = document.createElement('h2');
                            heading.className = 'customer-profile-section-title';
                            heading.textContent = 'Payment ' + (index + 1);

                            const grid = document.createElement('div');
                            grid.className = 'profile-grid';

                            const fields = [
                                ['Transaction ID', payment.transaction_id],
                                ['Payment Method', payment.payment_method],
                                ['Payment Date', payment.paid_at],
                                ['Amount', (payment.currency || '') + ' ' + (payment.amount ?? '-')],
                                ['Status', payment.status]
                            ];

                            fields.forEach(function(field) {
                                const wrapper = document.createElement('div');
                                wrapper.className = 'profile-field';

                                const label = document.createElement('label');
                                label.textContent = field[0];

                                const value = document.createElement('strong');
                                value.textContent = field[1] || '-';

                                wrapper.appendChild(label);
                                wrapper.appendChild(value);
                                grid.appendChild(wrapper);
                            });

                            section.appendChild(heading);
                            section.appendChild(grid);
                            paymentList.appendChild(section);
                        });
                    }
                }


                [
                    ['inputOwner', activeAdminData.name],
                    ['inputCustomerId', adminId],
                    ['inputEmail', activeAdminData.email],
                    ['inputPhone', activeAdminData.phone === 'N/A' ? '' : activeAdminData.phone],
                    ['inputStatus', isActive ? 'Active' : 'Inactive'],
                    ['inputDate', activeAdminData.created],
                    ['inputLogin', 'Not available'],
                    ['inputBusiness', company]
                ].forEach(function(field) {
                    const input = drawer.querySelector('#' + field[0]);
                    if (input) input.value = field[1] || '';
                });

                drawer.querySelectorAll('.profile-tab').forEach(function(tab) {
                    tab.classList.toggle('active', tab.dataset.tab === 'overview');
                });
                drawer.querySelectorAll('.profile-content').forEach(function(content) {
                    content.classList.toggle('active', content.id === 'tab-overview');
                });

                drawer.classList.add('active');
                overlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            if (tableBody) {
                tableBody.addEventListener('click', function(event) {
                    const viewButton = event.target.closest('.view-admin-drawer-btn');
                    if (viewButton && tableBody.contains(viewButton)) {
                        openAdminProfile(viewButton);
                        return;
                    }

                    const row = event.target.closest('tr[data-status]');
                    if (!row || !tableBody.contains(row) || event.target.closest('button')) return;

                    const rowViewButton = row.querySelector('.view-admin-drawer-btn');
                    if (rowViewButton) openAdminProfile(rowViewButton);
                });
            }

            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            if (overlay) overlay.addEventListener('click', closeDrawer);

            const drawerEditBtn = document.getElementById('editProfileBtn');
            if (drawerEditBtn) {
                drawerEditBtn.addEventListener('click', function() {
                    if (!activeAdminData) return;
                    closeDrawer();
                    const updateUrl = "{{ route('admin.update', ':id') }}".replace(':id', activeAdminData
                        .id);
                    document.getElementById('editCustomerAdminForm').action = updateUrl;
                    document.getElementById('editAdminName').value = activeAdminData.name || '';
                    document.getElementById('editAdminEmail').value = activeAdminData.email || '';
                    document.getElementById('editAdminPhone').value = activeAdminData.phone === 'N/A' ? '' :
                        (activeAdminData.phone || '');
                    document.getElementById('editAdminCompany').value = activeAdminData.company === '-' ?
                        '' : (activeAdminData.company || '');
                    document.getElementById('editAdminStatus').value = (activeAdminData.status || 'active')
                        .toLowerCase();
                    document.getElementById('editAdminCity').value = activeAdminData.city || '';
                    document.getElementById('editAdminState').value = activeAdminData.state || '';
                    document.getElementById('editAdminPincode').value = activeAdminData.pincode || '';
                    document.getElementById('editAdminAddress').value = activeAdminData.address || '';
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('editCustomerAdminModal'))
                        .show();
                });
            }

            document.querySelectorAll('.delete-admin-trigger').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const url = "{{ route('admin.destroy', ':id') }}".replace(':id', this.dataset
                        .id);
                    document.getElementById('deleteAdminForm').action = url;
                    document.getElementById('deleteAdminName').textContent = this.dataset.name;
                });
            });

            function exportCustomersCSV() {
                const table = document.getElementById('customersAdminTable');
                if (!table) return;
                const rows = Array.from(table.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
                const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).slice(0, 9).map(c => '"' + c
                    .innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"').join(',')).join('\n');
                const blob = new Blob([csv], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = 'customers.csv';
                link.click();
                URL.revokeObjectURL(link.href);
            }

            document.getElementById('exportCustomersBtn')?.addEventListener('click', exportCustomersCSV);
            document.getElementById('downloadCustomersTableBtn')?.addEventListener('click', exportCustomersCSV);
        });
    </script>
@endsection
