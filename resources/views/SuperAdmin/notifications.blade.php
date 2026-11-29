@extends('layout.superadmin')

@section('title', 'Notifications - JewelERP Super Admin')

@section('content')
<div class="customer-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right" aria-hidden="true"></i>
        <span class="current">Notifications</span>
    </div>

    <div class="page-header">
        <div>
            <h1 class="page-title">Notifications</h1>
            <p class="page-description">Create and monitor email, SMS, WhatsApp and in-app notifications.</p>
        </div>
        <div class="header-actions">
            <button class="btn-custom" type="button">
                <i class="bi bi-download me-2" aria-hidden="true"></i>Export
            </button>
            <button class="btn-custom btn-primary-custom" id="createNotificationButton" type="button" data-bs-toggle="modal" data-bs-target="#createNotificationModal">
                <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Create notification
            </button>
        </div>
    </div>

    <section class="stats-card" aria-label="Notification summary">
        <div class="stat-item">
            <div class="stat-label">Total records</div>
            <div class="stat-value">1,254</div>
            <div class="stat-note">+8.4% this month</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Active</div>
            <div class="stat-value">868</div>
            <div class="stat-note">Healthy performance</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Needs attention</div>
            <div class="stat-value">28</div>
            <div class="stat-note">Review recommended</div>
        </div>
        <div class="stat-item">
            <div class="stat-label">Completed</div>
            <div class="stat-value">384</div>
            <div class="stat-note">+12 this week</div>
        </div>
    </section>

    <section class="table-card" aria-label="Notifications">
        <div class="table-toolbar">
            <label class="search-box" for="notificationSearch">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" id="notificationSearch" placeholder="Search records...">
            </label>
            <div class="d-flex gap-2">
                <select class="filter-select" id="notificationStatusFilter" aria-label="Filter by status">
                    <option value="all">All status</option>
                    <option value="pending">Pending</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <button class="filter-button" type="button" aria-label="Filter notifications">
                    <i class="bi bi-funnel" aria-hidden="true"></i>
                </button>
                <button class="filter-button" type="button" aria-label="Download notifications">
                    <i class="bi bi-download" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="customer-table notification-table">
                <thead>
                    <tr>
                        <th scope="col">ID <span aria-hidden="true">↕</span></th>
                        <th scope="col">Notifications <span aria-hidden="true">↕</span></th>
                        <th scope="col">Owner / contact <span aria-hidden="true">↕</span></th>
                        <th scope="col">Created / due <span aria-hidden="true">↕</span></th>
                        <th scope="col">Value <span aria-hidden="true">↕</span></th>
                        <th scope="col">Last updated <span aria-hidden="true">↕</span></th>
                        <th scope="col">Status <span aria-hidden="true">↕</span></th>
                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                    </tr>
                </thead>
                <tbody id="notificationTableBody">
                    <tr data-status="pending">
                        <td><strong class="notification-id">NOT-2103</strong></td>
                        <td><span class="notification-name">Ratanlal &amp; Sons</span><span class="notification-type">Campaign</span></td>
                        <td>Ishita Shah</td>
                        <td>13 Jun 2025</td>
                        <td>₹28,500</td>
                        <td>6 hours ago</td>
                        <td><span class="status-badge status-expiring"><i class="bi bi-circle-fill" aria-hidden="true"></i>Pending</span></td>
                        <td><button class="view-customer" type="button" aria-label="View notification NOT-2103"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                    <tr data-status="active">
                        <td><strong class="notification-id">NOT-2104</strong></td>
                        <td><span class="notification-name">Elara Diamonds</span><span class="notification-type">Business</span></td>
                        <td>Aarav Mehta</td>
                        <td>14 Jun 2025</td>
                        <td>24 records</td>
                        <td>5 hours ago</td>
                        <td><span class="status-badge status-active"><i class="bi bi-circle-fill" aria-hidden="true"></i>Active</span></td>
                        <td><button class="view-customer" type="button" aria-label="View notification NOT-2104"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                    <tr data-status="inactive">
                        <td><strong class="notification-id">NOT-2105</strong></td>
                        <td><span class="notification-name">Mira Fine Jewellery</span><span class="notification-type">Premium</span></td>
                        <td>Meera Iyer</td>
                        <td>15 Jun 2025</td>
                        <td>₹20,500</td>
                        <td>4 hours ago</td>
                        <td><span class="status-badge status-expired"><i class="bi bi-circle-fill" aria-hidden="true"></i>Inactive</span></td>
                        <td><button class="view-customer" type="button" aria-label="View notification NOT-2105"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                    <tr data-status="active">
                        <td><strong class="notification-id">NOT-2106</strong></td>
                        <td><span class="notification-name">Kalyanika Gems</span><span class="notification-type">Standard</span></td>
                        <td>Vikram Rao</td>
                        <td>16 Jun 2025</td>
                        <td>18 records</td>
                        <td>3 hours ago</td>
                        <td><span class="status-badge status-active"><i class="bi bi-circle-fill" aria-hidden="true"></i>Active</span></td>
                        <td><button class="view-customer" type="button" aria-label="View notification NOT-2106"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                    <tr data-status="pending">
                        <td><strong class="notification-id">NOT-2107</strong></td>
                        <td><span class="notification-name">Nayra Gold House</span><span class="notification-type">Campaign</span></td>
                        <td>Ishita Shah</td>
                        <td>17 Jun 2025</td>
                        <td>₹12,500</td>
                        <td>2 hours ago</td>
                        <td><span class="status-badge status-expiring"><i class="bi bi-circle-fill" aria-hidden="true"></i>Pending</span></td>
                        <td><button class="view-customer" type="button" aria-label="View notification NOT-2107"><i class="bi bi-eye" aria-hidden="true"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div>Showing 1–5 of 5</div>
            <div class="pagination-buttons" aria-label="Pagination">
                <button type="button" disabled>Previous</button>
                <button type="button" class="active" aria-current="page">1</button>
                <button type="button" disabled>Next</button>
            </div>
        </div>
    </section>
</div>
@endsection

@push('modals')
<div class="profile-overlay notification-profile-overlay" id="notificationProfileOverlay"></div>
<aside class="profile-drawer notification-profile-drawer" id="notificationProfileDrawer"
    role="dialog" aria-modal="true" aria-labelledby="notificationProfileTitle" aria-hidden="true">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Quick view</div>
                <div class="profile-title" id="notificationProfileTitle">Notifications details</div>
            </div>
            <button class="close-profile" id="closeNotificationProfile" type="button" aria-label="Close notification details">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="notificationProfileAvatar">RA</div>
        <div>
            <div class="profile-customer-name" id="notificationProfileName">Ratanlal &amp; Sons</div>
            <div class="profile-customer-meta">
                <span id="notificationProfileId">NOT-2103</span>
                <span aria-hidden="true"> · </span>
                <span class="status-badge status-expiring notification-profile-status" id="notificationProfileStatus">
                    <i class="bi bi-circle-fill" aria-hidden="true"></i>Pending
                </span>
            </div>
        </div>
    </div>

    <div class="profile-tabs" role="tablist" aria-label="Notification details">
        <button class="profile-tab active" id="notificationOverviewTab" type="button" role="tab"
            aria-selected="true" aria-controls="notificationOverviewPanel" data-tab="overview">Overview</button>
        <button class="profile-tab" id="notificationActivityTab" type="button" role="tab"
            aria-selected="false" aria-controls="notificationActivityPanel" data-tab="activity">Activity</button>
        <button class="profile-tab" id="notificationNotesTab" type="button" role="tab"
            aria-selected="false" aria-controls="notificationNotesPanel" data-tab="notes">Notes</button>
    </div>

    <div class="profile-body">
        <section class="profile-content active" id="notificationOverviewPanel" role="tabpanel"
            aria-labelledby="notificationOverviewTab">
            <div class="profile-grid">
                <div class="profile-field"><label>Id</label><strong id="notificationDetailId">NOT-2103</strong></div>
                <div class="profile-field"><label>Name</label><strong id="notificationDetailName">Ratanlal &amp; Sons</strong></div>
                <div class="profile-field"><label>Type</label><strong id="notificationDetailType">Campaign</strong></div>
                <div class="profile-field"><label>Owner</label><strong id="notificationDetailOwner">Ishita Shah</strong></div>
                <div class="profile-field"><label>Date</label><strong id="notificationDetailDate">13 Jun 2025</strong></div>
                <div class="profile-field"><label>Value</label><strong id="notificationDetailValue">₹28,500</strong></div>
                <div class="profile-field"><label>Updated</label><strong id="notificationDetailUpdated">6 hours ago</strong></div>
                <div class="profile-field"><label>Status</label><strong id="notificationDetailStatus">Pending</strong></div>
            </div>
        </section>
        <section class="profile-content" id="notificationActivityPanel" role="tabpanel"
            aria-labelledby="notificationActivityTab" hidden>
            <div class="profile-grid">
                <div class="profile-field"><label>Created</label><strong id="notificationActivityDate">13 Jun 2025</strong></div>
                <div class="profile-field"><label>Last updated</label><strong id="notificationActivityUpdated">6 hours ago</strong></div>
            </div>
        </section>
        <section class="profile-content" id="notificationNotesPanel" role="tabpanel"
            aria-labelledby="notificationNotesTab" hidden>
            <p class="notification-empty-note" id="notificationNotesText">No notes have been added.</p>
        </section>
    </div>

    <div class="profile-footer notification-profile-footer">
        <button type="button" class="notification-edit-button" id="editNotificationButton">
            <i class="bi bi-pencil me-2" aria-hidden="true"></i>Edit
        </button>
        <button type="button" class="save-btn notification-full-details-button">
            <i class="bi bi-eye me-2" aria-hidden="true"></i>View full details
        </button>
    </div>
</aside>

<div class="modal fade notification-modal" id="createNotificationModal" tabindex="-1"
    aria-labelledby="createNotificationTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered notification-modal-dialog">
        <div class="modal-content notification-modal-content">
            <div class="notification-modal-header">
                <div class="notification-modal-heading">
                    <span class="notification-modal-icon"><i class="bi bi-plus-lg" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="createNotificationTitle">Add Notifications</h2>
                        <p>Create a new notifications record.</p>
                    </div>
                </div>
                <button class="notification-modal-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="notification-modal-body">
                <form id="createNotificationForm">
                    <div class="notification-form-grid">
                        <label class="notification-form-field">
                            <span>Name / title <b>*</b></span>
                            <input type="text" name="name" placeholder="Enter name / title" required>
                        </label>
                        <label class="notification-form-field">
                            <span>Owner <b>*</b></span>
                            <input type="text" name="owner" placeholder="Enter owner" required>
                        </label>
                        <label class="notification-form-field">
                            <span>Date <b>*</b></span>
                            <input type="date" name="date" required>
                        </label>
                        <label class="notification-form-field notification-form-full">
                            <span>Notes <b>*</b></span>
                            <textarea name="notes" placeholder="Enter notes" required></textarea>
                        </label>
                    </div>
                </form>
            </div>
            <div class="notification-modal-footer">
                <button type="button" class="notification-cancel-button" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="notification-save-button" form="createNotificationForm">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade notification-modal" id="editNotificationModal" tabindex="-1"
    aria-labelledby="editNotificationTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered notification-modal-dialog">
        <div class="modal-content notification-modal-content">
            <div class="notification-modal-header">
                <div class="notification-modal-heading">
                    <span class="notification-modal-icon"><i class="bi bi-plus-lg" aria-hidden="true"></i></span>
                    <div>
                        <h2 id="editNotificationTitle">Edit Notifications details</h2>
                        <p>Update the selected record.</p>
                    </div>
                </div>
                <button class="notification-modal-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg" aria-hidden="true"></i>
                </button>
            </div>
            <div class="notification-modal-body">
                <form id="editNotificationForm">
                    <div class="notification-form-grid">
                        <label class="notification-form-field">
                            <span>Name / title <b>*</b></span>
                            <input type="text" name="name" placeholder="Enter name / title" required>
                        </label>
                        <label class="notification-form-field">
                            <span>Status <b>*</b></span>
                            <input type="text" name="status" placeholder="Enter status" required>
                        </label>
                        <label class="notification-form-field">
                            <span>Owner <b>*</b></span>
                            <input type="text" name="owner" placeholder="Enter owner" required>
                        </label>
                        <label class="notification-form-field">
                            <span>Internal note <b>*</b></span>
                            <input type="text" name="note" placeholder="Enter internal note" required>
                        </label>
                    </div>
                </form>
            </div>
            <div class="notification-modal-footer">
                <button type="button" class="notification-cancel-button" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="notification-save-button" form="editNotificationForm">Save changes</button>
            </div>
        </div>
    </div>
</div>
@endpush
