@extends('layout.superadmin')

@section('title', 'Staff & Users - JewelERP Super Admin')

@section('content')
<div class="customer-page staff-user-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span class="current">Staff &amp; Users</span>
    </div>

    <div class="leads-header">
        <div>
            <h1>Staff &amp; Users</h1>
            <p>Manage staff accounts and assigned roles.</p>
        </div>
        <button class="leads-add-btn" type="button" data-bs-toggle="modal" data-bs-target="#staffModal">
            <i class="bi bi-plus-lg"></i>
            Add Staff
        </button>
    </div>

    <section class="staff-filter-card" aria-label="Staff filters">
        <div class="staff-search-box">
            <i class="bi bi-search"></i>
            <input type="search" id="staffSearch" placeholder="Search by name or email">
        </div>

        <select class="staff-filter-select" id="staffRoleFilter">
            <option value="all">All roles</option>
            <option value="Operations Staff">Operations Staff</option>
            <option value="Super Admin">Super Admin</option>
            <option value="Sales Staff">Sales Staff</option>
            <option value="Finance Staff">Finance Staff</option>
            <option value="Admin">Admin</option>
        </select>

        <select class="staff-filter-select" id="staffStatusFilter">
            <option value="all">All statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>

        <button class="staff-search-btn" id="staffSearchBtn" type="button">
            <i class="bi bi-search"></i>
            <span>Search</span>
        </button>

        <button class="staff-refresh-btn" id="staffRefreshBtn" type="button">Refresh</button>
    </section>

    <div class="leads-table-card">
        <div class="leads-table-responsive">
            <table class="leads-table" id="leadsTable">
                <thead>
                    <tr>
                        <th>STAFF NAME AND EMAIL <i class="bi bi-arrow-down-up"></i></th>
                        <th>STAFF ID <i class="bi bi-arrow-down-up"></i></th>
                        <th>ASSIGNED ROLE <i class="bi bi-arrow-down-up"></i></th>
                        <th>ACTIVE / INACTIVE <i class="bi bi-arrow-down-up"></i></th>
                        <th><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="leadsTableBody">
                    @foreach ($users as $u)
                        @php
                            $uInitials = strtoupper(substr($u->name ?? 'ST', 0, 2));
                            $uActive = strtolower($u->status ?? 'active') === 'active';
                        @endphp
                        <tr data-status="{{ $uActive ? 'active' : 'inactive' }}" data-staff-id="STF-{{ 100 + $u->id }}">
                            <td><div class="staff-identity"><span class="staff-avatar">{{ $uInitials }}</span><span class="staff-contact"><strong>{{ $u->name }}</strong><small>{{ $u->email }}</small></span></div></td>
                            <td><strong class="staff-id">STF-{{ 100 + $u->id }}</strong></td>
                            <td><strong class="staff-role">{{ $u->role === 'superadmin' ? 'Super Admin' : ucfirst($u->role ?? 'Staff') }}</strong></td>
                            <td><button class="staff-status-toggle {{ $uActive ? 'active' : 'inactive' }}" type="button"><span class="toggle-track"><span class="toggle-thumb"></span></span><span class="staff-status-text">{{ $uActive ? 'Active' : 'Inactive' }}</span></button></td>
                            <td><div class="staff-action-buttons"><button class="staff-delete-button" type="button" aria-label="Delete {{ $u->name }}"><i class="bi bi-trash"></i></button><button class="staff-view-button" type="button" aria-label="View {{ $u->name }}"><i class="bi bi-eye"></i></button></div></td>
                        </tr>
                    @endforeach

                    <tr data-status="active" data-staff-id="STF-106">
                        <td><div class="staff-identity"><span class="staff-avatar">AN</span><span class="staff-contact"><strong>Anita Desai</strong><small>anita@jewelerp.in</small></span></div></td>
                        <td><strong class="staff-id">STF-106</strong></td>
                        <td><strong class="staff-role">Operations Staff</strong></td>
                        <td><button class="staff-status-toggle active" type="button" aria-label="Deactivate Anita Desai"><span class="toggle-track"><span class="toggle-thumb"></span></span><span class="staff-status-text">Active</span></button></td>
                        <td><div class="staff-action-buttons"><button class="staff-delete-button" type="button" aria-label="Delete Anita Desai"><i class="bi bi-trash"></i></button><button class="staff-view-button" type="button" aria-label="View Anita Desai"><i class="bi bi-eye"></i></button></div></td>
                    </tr>
                    <tr data-status="inactive" data-staff-id="STF-105">
                        <td><div class="staff-identity"><span class="staff-avatar">KI</span><span class="staff-contact"><strong>Kiran Mehta</strong><small>kiran@jewelerp.in</small></span></div></td>
                        <td><strong class="staff-id">STF-105</strong></td>
                        <td><strong class="staff-role">Sales Staff</strong></td>
                        <td><button class="staff-status-toggle inactive" type="button" aria-label="Activate Kiran Mehta"><span class="toggle-track"><span class="toggle-thumb"></span></span><span class="staff-status-text">Inactive</span></button></td>
                        <td><div class="staff-action-buttons"><button class="staff-delete-button" type="button" aria-label="Delete Kiran Mehta"><i class="bi bi-trash"></i></button><button class="staff-view-button" type="button" aria-label="View Kiran Mehta"><i class="bi bi-eye"></i></button></div></td>
                    </tr>
                    <tr data-status="active" data-staff-id="STF-103">
                        <td><div class="staff-identity"><span class="staff-avatar">NE</span><span class="staff-contact"><strong>Neha Kapoor</strong><small>neha@jewelerp.in</small></span></div></td>
                        <td><strong class="staff-id">STF-103</strong></td>
                        <td><strong class="staff-role">Finance Staff</strong></td>
                        <td><button class="staff-status-toggle active" type="button" aria-label="Deactivate Neha Kapoor"><span class="toggle-track"><span class="toggle-thumb"></span></span><span class="staff-status-text">Active</span></button></td>
                        <td><div class="staff-action-buttons"><button class="staff-delete-button" type="button" aria-label="Delete Neha Kapoor"><i class="bi bi-trash"></i></button><button class="staff-view-button" type="button" aria-label="View Neha Kapoor"><i class="bi bi-eye"></i></button></div></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="leads-table-footer">
            <span id="leadRecordCount">Showing 1–{{ $users->count() + 3 }} of {{ $users->count() + 3 }}</span>
            <div class="leads-pagination">
                <button type="button" disabled>Previous</button>
                <button type="button" class="active">1</button>
                <button type="button" disabled>Next</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
<div class="modal fade" id="staffModal" tabindex="-1" aria-labelledby="staffModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon"><i class="bi bi-plus-lg"></i></div>
                <div class="create-ticket-heading">
                    <h4 id="staffModalTitle">Add Staff Member</h4>
                    <p>Create an internal JewelERP staff account.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body create-ticket-body">
                <form id="staffForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="staffFullName" class="ticket-form-label">Full name <span>*</span></label>
                            <input id="staffFullName" name="full_name" type="text" class="form-control ticket-form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="staffWorkEmail" class="ticket-form-label">Work email <span>*</span></label>
                            <input id="staffWorkEmail" name="work_email" type="email" class="form-control ticket-form-control" placeholder="Enter work email" required>
                        </div>
                        <div class="col-md-12">
                            <label for="staffRole" class="ticket-form-label">Assigned role <span>*</span></label>
                            <input id="staffRole" name="role" type="text" class="form-control ticket-form-control" placeholder="Enter assigned role" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer create-ticket-footer">
                <button type="button" id="cancelStaffBtn" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" id="saveStaffBtn" form="staffForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editStaffModal" tabindex="-1" aria-labelledby="editStaffModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon"><i class="bi bi-pencil"></i></div>
                <div class="create-ticket-heading">
                    <h4 id="editStaffModalTitle">Edit Staff Member</h4>
                    <p>Update the selected staff account.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="modal-body create-ticket-body">
                <form id="editStaffForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="editStaffName" class="ticket-form-label">Full name <span>*</span></label>
                            <input id="editStaffName" type="text" class="form-control ticket-form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="editStaffEmail" class="ticket-form-label">Work email <span>*</span></label>
                            <input id="editStaffEmail" type="email" class="form-control ticket-form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label for="editStaffRole" class="ticket-form-label">Assigned role <span>*</span></label>
                            <input id="editStaffRole" type="text" class="form-control ticket-form-control" required>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer create-ticket-footer">
                <button type="button" id="cancelEditStaffBtn" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="editStaffForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="profile-overlay" id="profileOverlay"></div>

<div class="profile-drawer" id="profileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">DETAIL VIEW</div>
                <div class="profile-title">Staff permissions</div>
            </div>
            <button class="close-profile" id="closeProfile" type="button"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="profileStaffAvatar">AN</div>
        <div>
            <div class="profile-customer-name" id="profileStaffName">Anita Desai</div>
            <div class="profile-customer-meta">
                <span id="profileStaffId">STF-106</span>&nbsp;•&nbsp;
                <span class="status-badge status-active" id="profileStaffStatus"><i class="bi bi-circle-fill"></i>Active</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="overview" type="button">Profile</button>
        <button class="profile-tab" data-tab="permissions" type="button">Permissions</button>
        <button class="profile-tab" data-tab="activity" type="button">Activity</button>
    </div>

    <div class="profile-body">
        <div class="profile-content active" id="tab-overview">
            <div class="profile-grid">
                <div class="profile-field"><label>Staff ID</label><strong id="fieldStaffId">STF-106</strong></div>
                <div class="profile-field"><label>Full Name</label><strong id="fieldStaffName">Anita Desai</strong></div>
                <div class="profile-field"><label>Work Email</label><strong id="fieldStaffEmail">anita@jewelerp.in</strong></div>
                <div class="profile-field"><label>Assigned Role</label><strong id="fieldStaffRole">Operations Staff</strong></div>
                <div class="profile-field"><label>Account Status</label><strong id="fieldStaffStatus">Active</strong></div>
                <div class="profile-field"><label>Last Login</label><strong id="fieldStaffLastLogin">Today, 9:18 AM</strong></div>
            </div>
        </div>
        <div class="profile-content" id="tab-permissions"><p>No permissions assigned yet.</p></div>
        <div class="profile-content" id="tab-activity"><p>No activity recorded yet.</p></div>
    </div>

    <div class="profile-footer">
        <button id="editStaffBtn" type="button"><i class="bi bi-pencil me-2"></i>Edit</button>
        <button id="saveStaffChangesBtn" class="save-btn" type="button"><i class="bi bi-check-lg me-2"></i>Save changes</button>
    </div>
</div>
@endpush
