@extends('layout.superadmin')

@section('title', 'Orders - JewelERP Super Admin')

@section('content')
<div class="customer-page">
    <!-- BREADCRUMB -->
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <span class="current">Orders</span>
    </div>

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Orders</h1>
            <p class="page-description">
                Track every customer order from placement through fulfilment.
            </p>
        </div>

        <div class="header-actions">
            <button class="btn-custom" id="exportOrdersBtn" type="button">
                <i class="bi bi-download me-2"></i> Export
            </button>
        </div>
    </div>

    <div class="stats-card">
        <div class="stat-item">
            <div class="stat-label">All orders</div>
            <div class="stat-value">1,482</div>
            <div class="stat-note">+42 this month</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Pending</div>
            <div class="stat-value">38</div>
            <div class="stat-note">Awaiting action</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Processing</div>
            <div class="stat-value">64</div>
            <div class="stat-note">On schedule</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Completed</div>
            <div class="stat-value">1,342</div>
            <div class="stat-note">90.5% fulfilment</div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="filter-card">
        <div class="tabs-row">
            <button class="customer-tab active" type="button">All Orders</button>
            <button class="customer-tab" type="button">Pending Orders</button>
            <button class="customer-tab" type="button">Processing Orders</button>
            <button class="customer-tab" type="button">Completed Orders</button>
            <button class="customer-tab" type="button">Cancelled Orders</button>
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
                <select class="filter-select" id="orderStatusSelect">
                    <option value="">All Status</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                    <option value="Refunded">Refunded</option>
                </select>

                <button class="filter-button" type="button">
                    <i class="bi bi-funnel"></i>
                </button>

                <button class="filter-button" type="button" id="downloadOrdersBtn">
                    <i class="bi bi-download"></i>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="customer-table orders-table">
                <thead>
                    <tr>
                        <th>Order ID <i class="bi bi-arrow-up-short"></i></th>
                        <th>Customer Name <i class="bi bi-arrow-up-short"></i></th>
                        <th>Products <i class="bi bi-arrow-up-short"></i></th>
                        <th>Order Date <i class="bi bi-arrow-up-short"></i></th>
                        <th>Amount <i class="bi bi-arrow-up-short"></i></th>
                        <th>Payment Status <i class="bi bi-arrow-up-short"></i></th>
                        <th>Delivery Status <i class="bi bi-arrow-up-short"></i></th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="customerTableBody">
                    <tr>
                        <td class="customer-id">ORD-10478</td>
                        <td><strong>Shree Jewellers</strong></td>
                        <td>Basic ERP License</td>
                        <td>15 Jun 2025</td>
                        <td><strong>₹2,950</strong></td>
                        <td><span class="status-badge status-expired">● Refunded</span></td>
                        <td><span class="status-badge status-expired">● Cancelled</span></td>
                        <td>
                            <button class="view-customer" type="button" title="View Order" data-quantity="1" data-invoice="INV-2025-8891">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="customer-id">ORD-10479</td>
                        <td><strong>Omkar Gold House</strong></td>
                        <td>Branch Management Pack</td>
                        <td>16 Jun 2025</td>
                        <td><strong>₹14,160</strong></td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td><span class="status-badge status-active">● Processing</span></td>
                        <td>
                            <button class="view-customer" type="button" title="View Order" data-quantity="1" data-invoice="INV-2025-8892">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="customer-id">ORD-10480</td>
                        <td><strong>Rajeshwari Jewellers</strong></td>
                        <td>POS Add-on</td>
                        <td>17 Jun 2025</td>
                        <td><strong>₹8,850</strong></td>
                        <td><span class="status-badge status-trial">● Pending</span></td>
                        <td><span class="status-badge status-trial">● Pending</span></td>
                        <td>
                            <button class="view-customer" type="button" title="View Order" data-quantity="1" data-invoice="INV-2025-8893">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="customer-id">ORD-10481</td>
                        <td><strong>Mahalaxmi Gold Palace</strong></td>
                        <td>Premium ERP License</td>
                        <td>18 Jun 2025</td>
                        <td><strong>₹35,400</strong></td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td><span class="status-badge status-active">● Processing</span></td>
                        <td>
                            <button class="view-customer" type="button" title="View Order" data-quantity="1" data-invoice="INV-2025-8894">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="customer-id">ORD-10482</td>
                        <td><strong>Shree Jewellers</strong></td>
                        <td>Gold Inventory Suite</td>
                        <td>18 Jun 2025</td>
                        <td><strong>₹1,18,800</strong></td>
                        <td><span class="status-badge status-active">● Paid</span></td>
                        <td><span class="status-badge status-active">● Completed</span></td>
                        <td>
                            <button class="view-customer" type="button" title="View Order" data-quantity="1" data-invoice="INV-2025-8895">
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
<!-- ================= EDIT ORDER MODAL ================= -->
<div class="modal fade" id="orderEditModal" tabindex="-1" aria-labelledby="orderEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="orderEditTitle">Edit Order details</h4>
                    <p>Update the selected record.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="orderEditForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="orderEditName" class="ticket-form-label">Name / title <span>*</span></label>
                            <input id="orderEditName" name="title" type="text" class="form-control ticket-form-control" placeholder="Enter name / title" required>
                        </div>
                        <div class="col-md-6">
                            <label for="orderEditStatus" class="ticket-form-label">Status <span>*</span></label>
                            <input id="orderEditStatus" name="status" type="text" class="form-control ticket-form-control" placeholder="Enter status" required>
                        </div>
                        <div class="col-md-6">
                            <label for="orderEditOwner" class="ticket-form-label">Owner <span>*</span></label>
                            <input id="orderEditOwner" name="owner" type="text" class="form-control ticket-form-control" placeholder="Enter owner" required>
                        </div>
                        <div class="col-md-6">
                            <label for="orderEditNote" class="ticket-form-label">Internal note <span>*</span></label>
                            <input id="orderEditNote" name="note" type="text" class="form-control ticket-form-control" placeholder="Enter internal note" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="orderEditForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>

<!-- ================= PROFILE OVERLAY & DRAWER ================= -->
<div class="profile-overlay" id="profileOverlay"></div>

<div class="profile-drawer" id="profileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">Detail view</div>
                <div class="profile-title">Order details</div>
            </div>
            <button class="close-profile" id="closeProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="profileAvatar">SH</div>
        <div>
            <div class="profile-customer-name" id="profileBusiness">Shree Jewellers</div>
            <div class="profile-customer-meta">
                <span id="profileCustomerId">ORD-10478</span>
                <span class="status-badge status-active" id="profileStatus">Active</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="overview" type="button">Overview</button>
     <button class="profile-tab" data-tab="personal">Customer</button>
        <button class="profile-tab" data-tab="payments">Payment</button>
        <button class="profile-tab" data-tab="activity">Timeline</button>
    </div>

       <div class="profile-body">

            <div class="profile-content active" id="tab-overview">

                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Order ID</label>
                        <strong id="orderOverviewId">ORD-10478</strong>
                    </div>

                    <div class="profile-field">
                        <label>Product Name</label>
                        <strong id="orderOverviewProduct">Basic ERP License</strong>
                    </div>

                    <div class="profile-field">
                        <label>Order Date</label>
                        <strong id="orderOverviewDate">15 Jun 2025</strong>
                    </div>

                    <div class="profile-field">
                        <label>Quantity</label>
                        <strong id="orderOverviewQuantity">1</strong>
                    </div>

                    <div class="profile-field">
                        <label>Total Amount</label>
                        <strong id="orderOverviewAmount">₹2,950</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Status</label>
                        <strong id="orderOverviewPayment">Refunded</strong>
                    </div>

                    <div class="profile-field">
                        <label>Delivery Status</label>
                        <strong id="orderOverviewDelivery">Cancelled</strong>
                    </div>

                    <div class="profile-field">
                        <label>Invoice</label>
                        <strong id="orderOverviewInvoice">INV-2025-8891</strong>
                    </div>

                </div>

            </div>

            <!-- PERSONAL -->

            <div class="profile-content" id="tab-personal">
                <div class="profile-grid">
                    <div class="profile-field">
                        <label>Owner Name</label>
                        <strong id="fieldPersonalOwner">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Email</label>
                        <strong id="fieldPersonalEmail">devendra@saijewellery.in</strong>
                    </div>

                    <div class="profile-field">
                        <label>Phone</label>
                        <strong id="fieldPersonalPhone">+91 98201 44567</strong>
                    </div>

                    <div class="profile-field">
                        <label>Customer ID</label>
                        <strong>JER-1048
                        </strong>
                    </div>

                    <div class="profile-field">
                        <label>Billing address</label>
                        <strong id="fieldnill">24, Zaveri Bazaar, Mumbai 400002</strong>
                    </div>

                    <div class="profile-field">
                        <label>Shipping address
                        </label>
                        <strong>24, Zaveri Bazaar, Mumbai 400002

                        </strong>
                    </div>
                </div>
            </div>


            

            <div class="profile-content" id="tab-payments">
                <div class="profile-grid">
                    <div class="profile-field">
                        <label>Transaction ID</label>
                        <strong>TXN-908821</strong>
                    </div>

                    <div class="profile-field">
                        <label>LPayment method</label>
                        <strong>UPI</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment gateway
                        </label>
                        <strong>Razorpay
                        </strong>
                    </div>

                    <div class="profile-field">
                        <label>Subtotal
                        </label>
                        <strong>₹8,850
                        </strong>
                    </div>



                    <div class="profile-field">
                        <label>GST
                        </label>
                        <strong>₹18,122
                        </strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment status
                        </label>
                        <strong>

                            Pending
                        </strong>
                    </div>
                </div>
            </div>




            <div class="profile-content" id="tab-activity">
                <ol class="order-timeline" id="orderTimeline" aria-label="Order activity timeline"></ol>
            </div>



        </div>



    <div class="profile-footer">
        <button id="editProfileBtn" type="button">
            <i class="bi bi-pencil me-2"></i> Edit
        </button>
        <button id="saveProfileBtn" class="save-btn" type="button">
            <i class="bi bi-check2 me-2"></i> Save changes
        </button>
    </div>
</div>
@endpush
