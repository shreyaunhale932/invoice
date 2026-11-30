@extends('layout.superadmin')

@section('title', 'Admin Team - JewelERP Super Admin')

@push('styles')
<style>
    .admin-team-identity {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
    }
    .admin-team-avatar {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #eaf1ff;
        color: #0640a9;
        font-size: 14px;
        font-weight: 600;
    }
    .admin-team-contact strong,
    .admin-team-contact small {
        display: block;
    }
    .admin-team-contact strong,
    .admin-team-role {
        color: #15243d;
        font-size: 14px;
        font-weight: 600;
    }
    .admin-team-contact small {
        margin-top: 3px;
        color: #8794a9;
        font-size: 14px;
    }
    .admin-team-view-button {
        padding: 0;
        border: 0;
        background: transparent;
        color: #667791;
        font-size: 18px;
    }
    .admin-team-page #leadsTableBody tr {
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="customer-page admin-team-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span class="current">Admin Team</span>
    </div>

    <div class="leads-header">
        <div>
            <h1>Admin Team</h1>
            <p>Manage the people who operate JewelERP and their access.</p>
        </div>
        <button class="leads-add-btn" type="button" data-bs-toggle="modal" data-bs-target="#adminModal">
            <i class="bi bi-plus-lg"></i>
            Add Admin
        </button>
    </div>

    <section class="stats-card" aria-label="Admin team summary">
        <div class="stat-item">
            <div class="stat-label">Total admins</div>
            <div class="stat-value">{{ $superAdmins->count() + 3 }}</div>
            <div class="stat-note">Platform team</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Active now</div>
            <div class="stat-value">{{ $superAdmins->count() }}</div>
            <div class="stat-note">Super Admin accounts</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">2FA enabled</div>
            <div class="stat-value">100%</div>
            <div class="stat-note">Protected</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Pending invites</div>
            <div class="stat-value">1</div>
            <div class="stat-note">Expire in 48 hours</div>
        </div>
    </section>

    <div class="leads-table-card">
        <div class="leads-table-toolbar">
            <div class="leads-search">
                <i class="bi bi-search"></i>
                <input type="text" id="leadSearch" placeholder="Search records...">
            </div>
            <div class="leads-toolbar-actions">
                <select id="leadStatusFilter">
                    <option value="all">All status</option>
                    <option value="active">Active</option>
                    <option value="invited">Invited</option>
                </select>
                <button class="leads-icon-btn" id="leadExportBtn" type="button" title="Export">
                    <i class="bi bi-download"></i>
                </button>
            </div>
        </div>

        <div class="leads-table-responsive">
            <table class="leads-table" id="leadsTable">
                <thead>
                    <tr>
                        <th>ADMIN</th>
                        <th>ROLE</th>
                        <th>ACCESS</th>
                        <th>LAST LOGIN</th>
                        <th>STATUS</th>
                        <th><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="leadsTableBody">
                    @foreach ($superAdmins as $sa)
                        @php
                            $saInitials = strtoupper(substr($sa->name ?? 'SA', 0, 2));
                        @endphp
                        <tr data-status="active" data-admin-id="ADM-{{ str_pad($sa->id, 3, '0', STR_PAD_LEFT) }}">
                            <td>
                                <div class="admin-team-identity">
                                    <span class="admin-team-avatar">{{ $saInitials }}</span>
                                    <span class="admin-team-contact"><strong>{{ $sa->name }}</strong><small>{{ $sa->email }}</small></span>
                                </div>
                            </td>
                            <td><strong class="admin-team-role">Super Admin</strong></td>
                            <td>All modules</td>
                            <td>{{ $sa->updated_at ? $sa->updated_at->diffForHumans() : 'Today' }}</td>
                            <td><span class="status-badge status-active">● Active</span></td>
                            <td><button class="admin-team-view-button" type="button" aria-label="View {{ $sa->name }}"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                        </tr>
                    @endforeach

                    <tr data-status="active" data-admin-id="ADM-017">
                        <td>
                            <div class="admin-team-identity">
                                <span class="admin-team-avatar">KA</span>
                                <span class="admin-team-contact"><strong>Karan Mehta</strong><small>karan@jewelerp.com</small></span>
                            </div>
                        </td>
                        <td><strong class="admin-team-role">Support Lead</strong></td>
                        <td>Support, Business</td>
                        <td>Yesterday, 6:31 PM</td>
                        <td><span class="status-badge status-active">● Active</span></td>
                        <td><button class="admin-team-view-button" type="button" aria-label="View Karan Mehta"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>

                    <tr data-status="active" data-admin-id="ADM-016">
                        <td>
                            <div class="admin-team-identity">
                                <span class="admin-team-avatar">PR</span>
                                <span class="admin-team-contact"><strong>Priya Sharma</strong><small>priya@jewelerp.com</small></span>
                            </div>
                        </td>
                        <td><strong class="admin-team-role">Growth Admin</strong></td>
                        <td>CRM, Campaigns</td>
                        <td>Today, 9:22 AM</td>
                        <td><span class="status-badge status-active">● Active</span></td>
                        <td><button class="admin-team-view-button" type="button" aria-label="View Priya Sharma"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>

                    <tr data-status="invited" data-admin-id="ADM-015">
                        <td>
                            <div class="admin-team-identity">
                                <span class="admin-team-avatar">RI</span>
                                <span class="admin-team-contact"><strong>Ria Sen</strong><small>ria@jewelerp.com</small></span>
                            </div>
                        </td>
                        <td><strong class="admin-team-role">Finance Admin</strong></td>
                        <td>Payments, Reports</td>
                        <td>17 Jun, 4:10 PM</td>
                        <td><span class="status-badge status-trial">● Invited</span></td>
                        <td><button class="admin-team-view-button" type="button" aria-label="View Ria Sen"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="leads-table-footer">
            <span id="leadRecordCount">Showing 1–{{ $superAdmins->count() + 3 }} of {{ $superAdmins->count() + 3 }}</span>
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
<div class="modal fade" id="adminModal" tabindex="-1" aria-labelledby="adminModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon"><i class="bi bi-plus-lg"></i></div>
                <div class="create-ticket-heading">
                    <h4 id="adminModalTitle">Add Admin</h4>
                    <p id="adminModalSubtitle">Invite a new team member.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="adminForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="adminFullName" class="ticket-form-label">Full name <span>*</span></label>
                            <input id="adminFullName" name="full_name" type="text" class="form-control ticket-form-control" placeholder="Enter full name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="adminWorkEmail" class="ticket-form-label">Work email <span>*</span></label>
                            <input id="adminWorkEmail" name="work_email" type="email" class="form-control ticket-form-control" placeholder="Enter work email" required>
                        </div>
                        <div class="col-md-6">
                            <label for="adminRole" class="ticket-form-label">Role <span>*</span></label>
                            <input id="adminRole" name="role" type="text" class="form-control ticket-form-control" placeholder="Enter role" required>
                        </div>
                        <div class="col-md-6">
                            <label for="adminDepartment" class="ticket-form-label">Department <span>*</span></label>
                            <input id="adminDepartment" name="department" type="text" class="form-control ticket-form-control" placeholder="Enter department" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="adminForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="profile-overlay" id="profileOverlay"></div>

<div class="profile-drawer" id="profileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Quick view</div>
                <div class="profile-title">Admin profile</div>
            </div>
            <button class="close-profile" id="closeProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="profileAdminAvatar">AR</div>
        <div>
            <div class="profile-customer-name" id="profileAdminName">Super Admin</div>
            <div class="profile-customer-meta">
                <span id="profileAdminId">ADM-001</span>
                &nbsp;•&nbsp;
                <span class="status-badge status-active" id="profileAdminStatus"><i class="bi bi-circle-fill" aria-hidden="true"></i>Active</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="overview" type="button">Overview</button>
        <button class="profile-tab" data-tab="activity" type="button">Activity</button>
        <button class="profile-tab" data-tab="notes" type="button">Notes</button>
    </div>

    <div class="profile-body">
        <div class="profile-content active" id="tab-overview">
            <div class="profile-grid">
                <div class="profile-field"><label>Id</label><strong id="fieldAdminId">ADM-001</strong></div>
                <div class="profile-field"><label>Name</label><strong id="fieldAdminName">Super Admin</strong></div>
                <div class="profile-field"><label>Email</label><strong id="fieldAdminEmail">-</strong></div>
                <div class="profile-field"><label>Role</label><strong id="fieldAdminRole">Super Admin</strong></div>
                <div class="profile-field"><label>Module</label><strong id="fieldAdminAccess">All modules</strong></div>
                <div class="profile-field"><label>Last</label><strong id="fieldAdminLastLogin">Today</strong></div>
                <div class="profile-field"><label>Status</label><strong id="fieldAdminStatus">Active</strong></div>
            </div>
        </div>
        <div class="profile-content" id="tab-activity"><p>No activity recorded yet.</p></div>
        <div class="profile-content" id="tab-notes"><p>No notes added yet.</p></div>
    </div>

    <div class="profile-footer">
        <button id="editProfileBtn" type="button" data-bs-toggle="modal" data-bs-target="#adminModal" data-modal-mode="edit">
            <i class="bi bi-pencil me-2" id="editProfileIcon"></i><span id="editProfileLabel">Edit</span>
        </button>
        <button id="saveProfileBtn" class="save-btn" type="button">
            <i class="bi bi-eye me-2"></i> View full details
        </button>
    </div>
</div>
@endpush
