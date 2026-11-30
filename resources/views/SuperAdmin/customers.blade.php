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

            <button class="btn-custom btn-primary-custom" type="button" data-bs-toggle="modal" data-bs-target="#addCustomerAdminModal">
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
                            <td><span class="customer-role-badge"><i class="bi bi-person-fill-gear" aria-hidden="true"></i> Admin</span></td>
                            <td>{{ $user->company ?: '-' }}</td>
                            <td>{{ $locationStr }}</td>
                            <td>
                                @if ($user->db_name)
                                    <i class="bi bi-database-fill text-secondary me-1" aria-hidden="true"></i>{{ $user->db_name }}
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
                                    <button class="view-customer view-admin-drawer-btn" type="button"
                                        title="View details"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-username="{{ $user->username }}"
                                        data-email="{{ $user->email }}"
                                        data-phone="{{ $user->phone ?? 'N/A' }}"
                                        data-company="{{ $user->company ?? '-' }}"
                                        data-dbname="{{ $user->db_name ?? '-' }}"
                                        data-address="{{ $user->address ?? '' }}"
                                        data-city="{{ $user->city ?? '' }}"
                                        data-state="{{ $user->state ?? '' }}"
                                        data-pincode="{{ $user->pincode ?? '' }}"
                                        data-status="{{ $user->status ?? 'active' }}"
                                        data-created="{{ $user->created_at ? $user->created_at->format('d M Y') : 'N/A' }}">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </button>
                                    <button class="view-customer text-danger delete-admin-trigger" type="button"
                                        title="Delete admin"
                                        data-id="{{ $user->id }}"
                                        data-name="{{ $user->name }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteAdminModal">
                                        <i class="bi bi-trash" aria-hidden="true"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No registered admin customers found.</td>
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
<div class="modal fade" id="addCustomerAdminModal" tabindex="-1" aria-labelledby="addCustomerAdminTitle" aria-hidden="true">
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
                            <input name="first_name" type="text" class="form-control ticket-form-control" required>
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
                            <input name="password_confirmation" type="password" class="form-control ticket-form-control" required>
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
<div class="modal fade" id="editCustomerAdminModal" tabindex="-1" aria-labelledby="editCustomerAdminTitle" aria-hidden="true">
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
                            <input name="name" id="editAdminName" type="text" class="form-control ticket-form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Email <span>*</span></label>
                            <input name="email" id="editAdminEmail" type="email" class="form-control ticket-form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Mobile Number <span>*</span></label>
                            <input name="phone" id="editAdminPhone" type="text" class="form-control ticket-form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Company</label>
                            <input name="company" id="editAdminCompany" type="text" class="form-control ticket-form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">Status <span>*</span></label>
                            <select name="status" id="editAdminStatus" class="form-control ticket-form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="ticket-form-label">New Password (Optional)</label>
                            <input name="password" type="password" class="form-control ticket-form-control" placeholder="Leave blank to keep current">
                        </div>
                        <div class="col-md-4">
                            <label class="ticket-form-label">City</label>
                            <input name="city" id="editAdminCity" type="text" class="form-control ticket-form-control">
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
                            <input name="pincode" id="editAdminPincode" type="text" class="form-control ticket-form-control">
                        </div>
                        <div class="col-md-12">
                            <label class="ticket-form-label">Address</label>
                            <input name="address" id="editAdminAddress" type="text" class="form-control ticket-form-control">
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
                    <p>Are you sure you want to delete <strong id="deleteAdminName">this admin</strong> and their tenant database?</p>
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
<div class="profile-overlay" id="adminProfileOverlay"></div>

<div class="profile-drawer" id="adminProfileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Detail view</div>
                <div class="profile-title">Customer profile</div>
            </div>
            <button class="close-profile" id="closeAdminProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="drawerAdminAvatar">A</div>
        <div>
            <div class="profile-customer-name" id="drawerAdminBusiness">-</div>
            <div class="profile-customer-meta">
                <span id="drawerAdminId">#0</span>
                &nbsp;•&nbsp;
                <span class="status-badge status-active" id="drawerAdminStatusBadge">Active</span>
            </div>
        </div>
    </div>

    <div class="profile-body">
        <div class="profile-content active">
            <div class="profile-grid">
                <div class="profile-field">
                    <label>Full Name</label>
                    <strong id="drawerFieldName">-</strong>
                </div>
                <div class="profile-field">
                    <label>Username</label>
                    <strong id="drawerFieldUsername">-</strong>
                </div>
                <div class="profile-field">
                    <label>Email</label>
                    <strong id="drawerFieldEmail">-</strong>
                </div>
                <div class="profile-field">
                    <label>Phone Number</label>
                    <strong id="drawerFieldPhone">-</strong>
                </div>
                <div class="profile-field">
                    <label>Company</label>
                    <strong id="drawerFieldCompany">-</strong>
                </div>
                <div class="profile-field">
                    <label>Tenant Database</label>
                    <strong id="drawerFieldDb">-</strong>
                </div>
                <div class="profile-field">
                    <label>Location</label>
                    <strong id="drawerFieldLocation">-</strong>
                </div>
                <div class="profile-field">
                    <label>Registered On</label>
                    <strong id="drawerFieldCreated">-</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-footer">
        <button id="drawerEditAdminBtn" type="button">
            <i class="bi bi-pencil me-2"></i> Edit
        </button>
    </div>
</div>
@endpush

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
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

        rows.forEach(function (row) {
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

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            tabButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            currentTabFilter = this.dataset.filter || 'all';
            filterRows();
        });
    });

    if (searchInput) searchInput.addEventListener('input', filterRows);
    if (statusSelect) statusSelect.addEventListener('change', filterRows);

    // Drawer logic
    const drawer = document.getElementById('adminProfileDrawer');
    const overlay = document.getElementById('adminProfileOverlay');
    const closeBtn = document.getElementById('closeAdminProfile');
    let activeAdminData = null;

    function closeDrawer() {
        drawer.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    document.querySelectorAll('.view-admin-drawer-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            activeAdminData = this.dataset;
            const companyOrName = activeAdminData.company && activeAdminData.company !== '-' ? activeAdminData.company : activeAdminData.name;
            document.getElementById('drawerAdminAvatar').textContent = (companyOrName || 'A').substring(0, 2).toUpperCase();
            document.getElementById('drawerAdminBusiness').textContent = companyOrName;
            document.getElementById('drawerAdminId').textContent = 'ADM-' + activeAdminData.id;
            document.getElementById('drawerFieldName').textContent = activeAdminData.name;
            document.getElementById('drawerFieldUsername').textContent = '@' + activeAdminData.username;
            document.getElementById('drawerFieldEmail').textContent = activeAdminData.email;
            document.getElementById('drawerFieldPhone').textContent = activeAdminData.phone;
            document.getElementById('drawerFieldCompany').textContent = activeAdminData.company;
            document.getElementById('drawerFieldDb').textContent = activeAdminData.dbname;
            const loc = [activeAdminData.address, activeAdminData.city, activeAdminData.state, activeAdminData.pincode].filter(Boolean).join(', ') || '-';
            document.getElementById('drawerFieldLocation').textContent = loc;
            document.getElementById('drawerFieldCreated').textContent = activeAdminData.created;

            const badge = document.getElementById('drawerAdminStatusBadge');
            const isActive = (activeAdminData.status || '').toLowerCase() === 'active';
            badge.className = 'status-badge ' + (isActive ? 'status-active' : 'status-expired');
            badge.textContent = '● ' + (isActive ? 'Active' : 'Inactive');

            drawer.classList.add('active');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    if (tableBody) {
        tableBody.addEventListener('click', function (event) {
            const row = event.target.closest('tr[data-status]');
            if (!row || !tableBody.contains(row) || event.target.closest('button')) return;

            const viewButton = row.querySelector('.view-admin-drawer-btn');
            if (viewButton) viewButton.click();
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (overlay) overlay.addEventListener('click', closeDrawer);

    const drawerEditBtn = document.getElementById('drawerEditAdminBtn');
    if (drawerEditBtn) {
        drawerEditBtn.addEventListener('click', function () {
            if (!activeAdminData) return;
            closeDrawer();
            const updateUrl = "{{ route('admin.update', ':id') }}".replace(':id', activeAdminData.id);
            document.getElementById('editCustomerAdminForm').action = updateUrl;
            document.getElementById('editAdminName').value = activeAdminData.name || '';
            document.getElementById('editAdminEmail').value = activeAdminData.email || '';
            document.getElementById('editAdminPhone').value = activeAdminData.phone === 'N/A' ? '' : (activeAdminData.phone || '');
            document.getElementById('editAdminCompany').value = activeAdminData.company === '-' ? '' : (activeAdminData.company || '');
            document.getElementById('editAdminStatus').value = (activeAdminData.status || 'active').toLowerCase();
            document.getElementById('editAdminCity').value = activeAdminData.city || '';
            document.getElementById('editAdminState').value = activeAdminData.state || '';
            document.getElementById('editAdminPincode').value = activeAdminData.pincode || '';
            document.getElementById('editAdminAddress').value = activeAdminData.address || '';
            bootstrap.Modal.getOrCreateInstance(document.getElementById('editCustomerAdminModal')).show();
        });
    }

    document.querySelectorAll('.delete-admin-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = "{{ route('admin.destroy', ':id') }}".replace(':id', this.dataset.id);
            document.getElementById('deleteAdminForm').action = url;
            document.getElementById('deleteAdminName').textContent = this.dataset.name;
        });
    });

    function exportCustomersCSV() {
        const table = document.getElementById('customersAdminTable');
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
        const csv = rows.map(r => Array.from(r.querySelectorAll('th, td')).slice(0, 9).map(c => '"' + c.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""') + '"').join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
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
