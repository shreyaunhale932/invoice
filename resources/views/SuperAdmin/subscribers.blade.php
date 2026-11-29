@extends('layout.superadmin')

@section('title', 'Subscribers - JewelERP Super Admin')

@section('content')
<div class="customer-page">
    <!-- BREADCRUMB -->
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <span class="current">Subscribers</span>
    </div>

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Subscribers</h1>
            <p class="page-description">
                Monitor subscriber plans, renewals and payment health.
            </p>
        </div>

        <div class="header-actions">
            <button class="btn-custom" type="button">
                <i class="bi bi-download me-2"></i> Export
            </button>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-card">
        <div class="stat-item">
            <div class="stat-label">Total subscribers</div>
            <div class="stat-value">1,248</div>
            <div class="stat-note">+18 this month</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Active</div>
            <div class="stat-value">1,086</div>
            <div class="stat-note">87% of total</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Trial</div>
            <div class="stat-value">124</div>
            <div class="stat-note">28 expiring soon</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Expired</div>
            <div class="stat-value">38</div>
            <div class="stat-note">Needs attention</div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="filter-card">
        <div class="tabs-row">
            <button class="customer-tab active" type="button">All Subscribers</button>
            <button class="customer-tab" type="button">Active</button>
            <button class="customer-tab" type="button">Trial</button>
            <button class="customer-tab" type="button">Expired</button>
            <button class="customer-tab" type="button">Cancelled</button>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-card">
        <div class="table-toolbar">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="subscriberSearch" placeholder="Search records...">
            </div>

            <div class="d-flex gap-2">
                <select class="filter-select">
                    <option value="">All Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                    <option value="Trial">Trial</option>
                </select>

                <button class="filter-button" type="button">
                    <i class="bi bi-funnel"></i>
                </button>

                <button class="filter-button" type="button">
                    <i class="bi bi-download"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="customer-table subscriber-table">
                <thead>
                    <tr>
                        <th>Subscriber ID <i class="bi bi-arrow-up-short"></i></th>
                        <th>Customer Name <i class="bi bi-arrow-up-short"></i></th>
                        <th>Email <i class="bi bi-arrow-up-short"></i></th>
                        <th>Plan Name <i class="bi bi-arrow-up-short"></i></th>
                        <th>Subscription Amount <i class="bi bi-arrow-up-short"></i></th>
                        <th>Start Date <i class="bi bi-arrow-up-short"></i></th>
                        <th>Expiry Date <i class="bi bi-arrow-up-short"></i></th>
                        <th>Renewal Date <i class="bi bi-arrow-up-short"></i></th>
                        <th>Payment Status <i class="bi bi-arrow-up-short"></i></th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="subscriberTableBody">
                    <tr data-subscription-status="Expired">
                        <td class="customer-id">SUB-3244</td>
                        <td><strong>Sai Jewellery</strong></td>
                        <td>devendra@saijewellery.in</td>
                        <td>Basic</td>
                        <td><strong>₹2,500</strong></td>
                        <td>12 Jun 2025</td>
                        <td>12 Jul 2025</td>
                        <td>12 Jul 2025</td>
                        <td><span class="status-badge status-trial">● Pending</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Subscriber">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr data-subscription-status="Active">
                        <td class="customer-id">SUB-3245</td>
                        <td><strong>Omkar Gold House</strong></td>
                        <td>meera@omkargold.in</td>
                        <td>Standard</td>
                        <td><strong>₹12,000</strong></td>
                        <td>14 Jun 2025</td>
                        <td>14 Sep 2025</td>
                        <td>14 Sep 2025</td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Subscriber">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr data-subscription-status="Active">
                        <td class="customer-id">SUB-3247</td>
                        <td><strong>Mahalaxmi Gold Palace</strong></td>
                        <td>kavita@mahalaxmigold.in</td>
                        <td>Premium</td>
                        <td><strong>₹30,000</strong></td>
                        <td>17 Jun 2025</td>
                        <td>17 Dec 2025</td>
                        <td>17 Dec 2025</td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Subscriber">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr data-subscription-status="Active">
                        <td class="customer-id">SUB-3248</td>
                        <td><strong>Shree Jewellers</strong></td>
                        <td>rohan@shreejewellers.in</td>
                        <td>Enterprise</td>
                        <td><strong>₹99,000</strong></td>
                        <td>18 Jun 2025</td>
                        <td>18 Jun 2026</td>
                        <td>18 Jun 2026</td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Subscriber">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr data-subscription-status="Trial">
                        <td class="customer-id">SUB-3246</td>
                        <td><strong>Rajeshwari Jewellers</strong></td>
                        <td>vikram@rajeshwarijewels.in</td>
                        <td>Trial</td>
                        <td><strong>₹0</strong></td>
                        <td>16 Jun 2025</td>
                        <td>30 Jun 2025</td>
                        <td>30 Jun 2025</td>
                        <td><span class="status-badge status-trial">● Trial</span></td>
                        <td>
                            <button class="view-customer view-subscriber" type="button" title="View Subscriber">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div>Showing 1–5 of 5</div>
            <div class="pagination-buttons">
                <button type="button" disabled>Previous</button>
                <button type="button" class="active">1</button>
                <button type="button" disabled>Next</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- ================= EDIT SUBSCRIBER MODAL ================= -->
<div class="modal fade" id="subscriberEditModal" tabindex="-1" aria-labelledby="subscriberEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="subscriberEditTitle">Edit Subscriber profile</h4>
                    <p>Update the selected record.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="subscriberEditForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="subscriberEditName" class="ticket-form-label">Name / title <span>*</span></label>
                            <input id="subscriberEditName" name="title" type="text" class="form-control ticket-form-control" placeholder="Enter name / title" required>
                        </div>
                        <div class="col-md-6">
                            <label for="subscriberEditStatus" class="ticket-form-label">Status <span>*</span></label>
                            <input id="subscriberEditStatus" name="status" type="text" class="form-control ticket-form-control" placeholder="Enter status" required>
                        </div>
                        <div class="col-md-6">
                            <label for="subscriberEditOwner" class="ticket-form-label">Owner <span>*</span></label>
                            <input id="subscriberEditOwner" name="owner" type="text" class="form-control ticket-form-control" placeholder="Enter owner" required>
                        </div>
                        <div class="col-md-6">
                            <label for="subscriberEditNote" class="ticket-form-label">Internal note <span>*</span></label>
                            <input id="subscriberEditNote" name="note" type="text" class="form-control ticket-form-control" placeholder="Enter internal note" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="subscriberEditForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= PROFILE OVERLAY & DRAWER ================= -->
<div class="profile-overlay" id="subscriberProfileOverlay"></div>

<div class="profile-drawer" id="subscriberProfileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Detail view</div>
                <div class="profile-title">Subscriber profile</div>
            </div>
            <button class="close-profile" id="closeSubscriberProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="subscriberProfileAvatar">SA</div>
        <div>
            <div class="profile-customer-name" id="subscriberProfileName">Sai Jewellery</div>
            <div class="profile-customer-meta">
                <span id="subscriberProfileId">SUB-3244</span>
                &nbsp;•&nbsp;
                <span class="status-badge status-expired" id="subscriberProfileStatus">Expired</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="overview" type="button">Overview</button>
    </div>

    <div class="profile-body">
        <div class="profile-content active" id="tab-overview">
            <div class="profile-grid">
                <div class="profile-field">
                    <label>Subscriber ID</label>
                    <strong id="subscriberOverviewId">SUB-3244</strong>
                </div>
                <div class="profile-field">
                    <label>Plan Name</label>
                    <strong id="subscriberOverviewPlan">Basic</strong>
                </div>
                <div class="profile-field">
                    <label>Subscription Amount</label>
                    <strong id="subscriberOverviewAmount">₹2,500</strong>
                </div>
                <div class="profile-field">
                    <label>Start Date</label>
                    <strong id="subscriberOverviewStartDate">12 Jun 2025</strong>
                </div>
                <div class="profile-field">
                    <label>Expiry Date</label>
                    <strong id="subscriberOverviewExpiryDate">12 Jul 2025</strong>
                </div>
                <div class="profile-field">
                    <label>Renewal Date</label>
                    <strong id="subscriberOverviewRenewalDate">12 Jul 2025</strong>
                </div>
                <div class="profile-field">
                    <label>Subscription Status</label>
                    <strong id="subscriberOverviewSubscriptionStatus">Expired</strong>
                </div>
                <div class="profile-field">
                    <label>Payment Status</label>
                    <strong id="subscriberOverviewPaymentStatus">Pending</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-footer">
        <button id="editSubscriberProfileBtn" type="button">
            <i class="bi bi-pencil me-2"></i> Edit
        </button>
        <button id="saveProfileBtn" class="save-btn" type="button">
            <i class="bi bi-check2 me-2"></i> Save changes
        </button>
    </div>
</div>
@endpush
