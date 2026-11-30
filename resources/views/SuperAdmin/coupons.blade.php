@extends('layout.superadmin')

@section('title', 'Coupons & Offers - JewelERP Super Admin')

@section('content')
<div class="customer-page">
    <!-- BREADCRUMB -->
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <span class="current">Coupons &amp; Offers</span>
    </div>

    <!-- HEADER -->
    <div class="page-header">
        <div>
            <h1 class="page-title">Coupons &amp; Offers</h1>
            <p class="page-description">
                Create global discounts, promotional offers and measure campaign usage.
            </p>
        </div>

        <div class="header-actions">
            <button class="btn-custom" type="button">
                <i class="bi bi-download me-2"></i> Export
            </button>

            <button class="btn-custom btn-primary-custom" id="addCustomerBtn" type="button" data-bs-toggle="modal" data-bs-target="#customerModal" data-modal-mode="create">
                <i class="bi bi-plus-lg me-2"></i> Create coupon
            </button>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-card">
        <div class="stat-item">
            <div class="stat-label">Active coupons</div>
            <div class="stat-value">18</div>
            <div class="stat-note">4 campaigns running</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Total redemptions</div>
            <div class="stat-value">2,814</div>
            <div class="stat-note">+18% this month</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Discounts granted</div>
            <div class="stat-value">₹8.42L</div>
            <div class="stat-note">Within budget</div>
        </div>

        <div class="stat-item">
            <div class="stat-label">Revenue generated</div>
            <div class="stat-value">₹42.8L</div>
            <div class="stat-note">5.1x return</div>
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
                <select class="filter-select">
                    <option>All status</option>
                    <option>Active</option>
                    <option>Scheduled</option>
                    <option>Expired</option>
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
            <table class="customer-table coupon-offer-table">
                <thead>
                    <tr>
                        <th>Coupon code</th>
                        <th>Coupon / offer name</th>
                        <th>Discount type</th>
                        <th>Value</th>
                        <th>Validity</th>
                        <th>Usage limit / used</th>
                        <th>Per customer</th>
                        <th>Customer eligibility</th>
                        <th>Applicable plans</th>
                        <th>Minimum purchase</th>
                        <th>Enable coupon</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="customerTableBody">
                    <tr>
                        <td><strong class="coupon-code">ANNUAL10</strong></td>
                        <td><span class="coupon-name">Annual Growth Offer</span></td>
                        <td>Percentage</td>
                        <td>10%</td>
                        <td>01 Jun — 30 Jun 2025</td>
                        <td>500 / 184</td>
                        <td>1</td>
                        <td>Annual subscribers</td>
                        <td>Premium, Enterprise</td>
                        <td>₹25,000</td>
                        <td>
                            <div class="coupon-enable-cell">
                                <button class="coupon-enable-switch is-on" type="button" role="switch" aria-checked="true" aria-label="Disable ANNUAL10">
                                    <span></span>
                                </button>
                                <span class="coupon-enable-label">Enabled</span>
                            </div>
                        </td>
                        <td>
                            <button class="view-customer" type="button"
                                data-name="Annual Growth Offer"
                                data-owner="Annual subscribers"
                                data-email="Premium, Enterprise"
                                data-phone="500 / 184"
                                data-id="ANNUAL10"
                                data-coupon-ref="CPN-1042"
                                data-date="01 Jun — 30 Jun 2025"
                                data-orders="184"
                                data-status="Enabled"
                                data-business="Annual Growth Offer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong class="coupon-code">DIWALI25</strong></td>
                        <td><span class="coupon-name">Diwali Festival Offer</span></td>
                        <td>Percentage</td>
                        <td>25%</td>
                        <td>15 Oct — 05 Nov 2025</td>
                        <td>750 / 0</td>
                        <td>1</td>
                        <td>Eligible customers</td>
                        <td>Yearly plans</td>
                        <td>₹40,000</td>
                        <td>
                            <div class="coupon-enable-cell">
                                <button class="coupon-enable-switch" type="button" role="switch" aria-checked="false" aria-label="Enable DIWALI25">
                                    <span></span>
                                </button>
                                <span class="coupon-enable-label">Scheduled</span>
                            </div>
                        </td>
                        <td>
                            <button class="view-customer" type="button"
                                data-name="Diwali Festival Offer"
                                data-owner="Eligible customers"
                                data-email="Yearly plans"
                                data-phone="750 / 0"
                                data-id="DIWALI25"
                                data-date="15 Oct — 05 Nov 2025"
                                data-orders="0"
                                data-status="Scheduled"
                                data-business="Diwali Festival Offer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong class="coupon-code">RENEW15</strong></td>
                        <td><span class="coupon-name">Renewal Loyalty Offer</span></td>
                        <td>Percentage</td>
                        <td>15%</td>
                        <td>01 Jun — 31 Aug 2025</td>
                        <td>300 / 92</td>
                        <td>1</td>
                        <td>Renewing customers</td>
                        <td>Premium</td>
                        <td>₹20,000</td>
                        <td>
                            <div class="coupon-enable-cell">
                                <button class="coupon-enable-switch is-on" type="button" role="switch" aria-checked="true" aria-label="Disable RENEW15">
                                    <span></span>
                                </button>
                                <span class="coupon-enable-label">Enabled</span>
                            </div>
                        </td>
                        <td>
                            <button class="view-customer" type="button"
                                data-name="Renewal Loyalty Offer"
                                data-owner="Renewing customers"
                                data-email="Premium"
                                data-phone="300 / 92"
                                data-id="RENEW15"
                                data-date="01 Jun — 31 Aug 2025"
                                data-orders="92"
                                data-status="Enabled"
                                data-business="Renewal Loyalty Offer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td><strong class="coupon-code">WELCOME2500</strong></td>
                        <td><span class="coupon-name">New Customer Welcome</span></td>
                        <td>Fixed</td>
                        <td>₹2,500</td>
                        <td>01 Jan — 31 Dec 2025</td>
                        <td>1,000 / 428</td>
                        <td>1</td>
                        <td>First signup</td>
                        <td>All plans</td>
                        <td>₹10,000</td>
                        <td>
                            <div class="coupon-enable-cell">
                                <button class="coupon-enable-switch is-on" type="button" role="switch" aria-checked="true" aria-label="Disable WELCOME2500">
                                    <span></span>
                                </button>
                                <span class="coupon-enable-label">Enabled</span>
                            </div>
                        </td>
                        <td>
                            <button class="view-customer" type="button"
                                data-name="New Customer Welcome"
                                data-owner="First signup"
                                data-email="All plans"
                                data-phone="1,000 / 428"
                                data-id="WELCOME2500"
                                data-date="01 Jan — 31 Dec 2025"
                                data-orders="428"
                                data-status="Enabled"
                                data-business="New Customer Welcome">
                                <i class="bi bi-eye"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="table-footer">
            <div>Showing 1–4 of 4</div>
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
<!-- ================= CREATE / EDIT COUPON MODAL ================= -->
<!-- <div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="customerModalTitle">Create Coupon</h4>
                    <p>Configure a new global coupon or promotional offer.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="customerForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="couponCode" class="ticket-form-label">Coupon Code <span>*</span></label>
                            <input id="couponCode" name="business" type="text" class="form-control ticket-form-control" placeholder="SAVE20" required>
                        </div>
                        <div class="col-md-6">
                            <label for="couponTitle" class="ticket-form-label">Title <span>*</span></label>
                            <input id="couponTitle" name="owner" type="text" class="form-control ticket-form-control" placeholder="Save 20% on all orders" required>
                        </div>
                        <div class="col-md-6">
                            <label for="couponValue" class="ticket-form-label">Discount Value (% or ₹) <span>*</span></label>
                            <input id="couponValue" name="email" type="number" class="form-control ticket-form-control" placeholder="20" min="1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="couponValidityText" class="ticket-form-label">Valid Period <span>*</span></label>
                            <input id="couponValidityText" name="phone" type="text" class="form-control ticket-form-control" placeholder="01 Jun — 30 Jun 2025" required>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="customerForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div> -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="customerModalTitle">Create Coupon</h4>
                    <p>Configure a new global coupon or promotional offer.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="modal-body create-ticket-body">
                <form id="customerForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="couponCode" class="ticket-form-label">Coupon Code <span>*</span></label>
                            <input id="couponCode" name="couponCode" type="text" class="form-control ticket-form-control" placeholder="SAVE20" required>
                        </div>
                        <div class="col-md-6">
                            <label for="couponTitle" class="ticket-form-label">Title <span>*</span></label>
                            <input id="couponTitle" name="couponTitle" type="text" class="form-control ticket-form-control" placeholder="Save 20% on all orders" required>
                        </div>
                        <div class="col-md-12">
                            <label for="couponDescription" class="ticket-form-label">Description</label>
                            <textarea id="couponDescription" name="couponDescription" class="form-control ticket-form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="discountType" class="ticket-form-label">Discount Type <span>*</span></label>
                            <select id="discountType" name="discountType" class="form-select ticket-form-control" required>
                                <option value="percentage">Select Type</option>
                            <option value="percentage">% Off</option>
                                <option value="flat">Flat off</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="firstOrderOnly" name="firstOrderOnly">
                                <label class="form-check-label" for="firstOrderOnly">First Order Only</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label for="validPeriod" class="ticket-form-label">* Valid Period</label>
                            <div class="input-group">
                                <input type="date" class="form-control ticket-form-control" aria-label="Start date">
                                <span class="input-group-text">-</span>
                                <input type="date" class="form-control ticket-form-control" aria-label="End date">
                                <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="customerForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>
<!-- ================= PROFILE OVERLAY & DRAWER ================= -->
<div class="profile-overlay" id="profileOverlay"></div>

<div class="profile-drawer coupon-details-drawer" id="profileDrawer">
    <div class="profile-header">
        <div class="profile-header-top">
            <div>
                <div class="profile-small-label">DETAIL VIEW</div>
                <div class="profile-title">Coupon &amp; offer details</div>
            </div>
            <button class="close-profile" id="closeProfile" type="button">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
    </div>

    <div class="profile-customer-info">
        <div class="profile-avatar" id="profileAvatar">AN</div>
        <div>
            <div class="profile-customer-name" id="profileBusiness">Annual Growth Offer</div>
            <div class="profile-customer-meta">
                <span id="profileCustomerId">CPN-1042</span>
                &nbsp;•&nbsp;
                <span class="status-badge status-active" id="profileStatus">Active</span>
            </div>
        </div>
    </div>

    <div class="profile-tabs">
        <button class="profile-tab active" data-tab="settings" type="button">Settings</button>
        <button class="profile-tab" data-tab="usage" type="button">Usage</button>
    </div>

    <div class="profile-body">
        <div class="profile-content active" id="tab-settings">
            <section class="coupon-detail-section">
                <div class="coupon-detail-section-heading">Coupon controls</div>
                <p class="coupon-detail-help">Adjust how this coupon is offered to customers. Changes apply when you save.</p>

                <div class="coupon-control-list">
                    <div class="coupon-control-row">
                        <div>
                            <strong>Enable coupon</strong>
                            <span>Allow eligible customers to apply this coupon</span>
                        </div>
                        <div class="coupon-detail-switch-wrap">
                            <button class="coupon-detail-toggle is-on" type="button" role="switch" aria-checked="true" data-setting="enabled" aria-label="Enable coupon">
                                <span></span>
                            </button>
                            <span class="coupon-detail-toggle-state">On</span>
                        </div>
                    </div>
                    <div class="coupon-control-row">
                        <div>
                            <strong>First signup only</strong>
                            <span>Show this coupon only on a customer's first subscription</span>
                        </div>
                        <div class="coupon-detail-switch-wrap">
                            <button class="coupon-detail-toggle" type="button" role="switch" aria-checked="false" data-setting="firstSignupOnly" aria-label="First signup only">
                                <span></span>
                            </button>
                            <span class="coupon-detail-toggle-state">Off</span>
                        </div>
                    </div>
                    <div class="coupon-control-row">
                        <div>
                            <strong>One use per customer</strong>
                            <span>Prevent the same customer from using it more than once</span>
                        </div>
                        <div class="coupon-detail-switch-wrap">
                            <button class="coupon-detail-toggle is-on" type="button" role="switch" aria-checked="true" data-setting="oneUsePerCustomer" aria-label="One use per customer">
                                <span></span>
                            </button>
                            <span class="coupon-detail-toggle-state">On</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="coupon-detail-section coupon-offer-details">
                <div class="coupon-detail-section-heading">Offer details</div>
                <div class="coupon-offer-grid">
                    <div class="coupon-offer-field">
                        <span>Coupon Code</span>
                        <strong id="couponDetailCode">ANNUAL10</strong>
                    </div>
                    <div class="coupon-offer-field">
                        <span>Discount</span>
                        <strong id="couponDetailDiscount">10%</strong>
                    </div>
                    <div class="coupon-offer-field">
                        <span>Customer Eligibility</span>
                        <strong id="couponDetailEligibility">Annual subscribers</strong>
                    </div>
                    <div class="coupon-offer-field">
                        <span>Applicable Plans</span>
                        <strong id="couponDetailPlans">Premium, Enterprise</strong>
                    </div>
                </div>
            </section>
        </div>

        <div class="profile-content" id="tab-usage">
            <div class="coupon-offer-grid coupon-usage-grid">
                <div class="coupon-offer-field">
                    <span>Coupon code</span>
                    <strong>ANNUAL10</strong>
                </div>
                <div class="coupon-offer-field">
                    <span>Total usage
                    </span>
                    <strong>500 / 184
                    </strong>
                </div>
                <div class="coupon-offer-field">
                    <span>Discount value</span>
                    <strong>10%</strong>
                </div>


                <div class="coupon-offer-field">
                    <span>

                        Applicable plans</span>
                    <strong>

                        Premium, Enterprise
                    </strong>
                </div>

                <div class="coupon-offer-field">
                    <span>

                        Minimum purchase
                    </span>
                    <strong id="couponUsageValidity">

                        ₹25,000
                    </strong>
                </div>

                <div class="coupon-offer-field">
                    <span>

                        Validity
                    </span>
                    <strong>

                        01 Jun — 30 Jun 2025

                    </strong>
                </div>
            </div>
        </div>
    </div>

    <div class="profile-footer">
        <button id="editProfileBtn" type="button" data-bs-toggle="modal" data-bs-target="#customerModal" data-modal-mode="edit">
            <i class="bi bi-pencil me-2" id="editProfileIcon"></i><span id="editProfileLabel">Edit</span>
        </button>

        <button id="saveProfileBtn" class="save-btn" type="button">
            <i class="bi bi-check2 me-2"></i> Save changes
        </button>
    </div>
</div>
@endpush