@extends('layout.superadmin')

@section('title', 'Plans & Pricing - JewelERP Super Admin')

@section('content')
<div class="pricing-page">
    <div class="breadcrumb-area">
        <a href="{{ route('superadmin.dashboard') }}">JewelERP</a>
        <i class="bi bi-chevron-right"></i>
        <span class="current">Plans &amp; Pricing</span>
    </div>

    <div class="pricing-header">
        <div>
            <h1>Plans &amp; Pricing</h1>
            <p>Configure pricing, limits and entitlements for every plan.</p>
        </div>
        <button class="create-plan-btn" type="button" onclick="openCreateModal()">
            <i class="bi bi-plus-lg"></i> Create plan
        </button>
    </div>

    <div class="billing-wrapper">
        <span class="save-label">Save 20%</span>
        <div class="billing-switch" role="group" aria-label="Billing period">
            <button class="billing-option active" type="button" data-period="monthly">Monthly</button>
            <!-- <button class="billing-option" type="button" data-period="quarterly">Quarterly</button>
            <button class="billing-option" type="button" data-period="halfyearly">Half-Yearly</button> -->
            <button class="billing-option" type="button" data-period="yearly">Yearly</button>
        </div>
    </div>

    <div class="pricing-container">
        <div class="row g-2 justify-content-center" id="pricingCards">
            <!-- BASIC PLAN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="pricing-card" data-plan="Basic">
                    <div class="plan-top-line"></div>
                    <h3 class="plan-name">Basic</h3>
                    <p class="plan-description">For independent jewellery stores</p>
                    <div class="plan-price"><strong class="price-value" data-monthly="2500">₹2,500</strong><span class="price-period">/month</span></div>
                    <p class="billing-note"></p>
                    <button class="edit-plan-btn" type="button" onclick="editPlan(this)"><i class="bi bi-pencil"></i> Edit plan</button>
                    <div class="plan-divider"></div>
                    <ul class="plan-features">
                        <li><i class="bi bi-check2"></i><span>3 users</span></li>
                        <li><i class="bi bi-check2"></i><span>1 branch</span></li>
                        <li><i class="bi bi-check2"></i><span>1,000 invoices</span></li>
                        <li><i class="bi bi-check2"></i><span>5 GB</span></li>
                        <li><i class="bi bi-check2"></i><span>14-day free trial</span></li>
                    </ul>
                </div>
            </div>

            <!-- STANDARD PLAN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="pricing-card" data-plan="Standard">
                    <div class="plan-top-line second"></div>
                    <h3 class="plan-name">Standard</h3>
                    <p class="plan-description">For growing jewellery businesses</p>
                    <div class="plan-price"><strong class="price-value" data-monthly="4500">₹4,500</strong><span class="price-period">/month</span></div>
                    <p class="billing-note"></p>
                    <button class="edit-plan-btn" type="button" onclick="editPlan(this)"><i class="bi bi-pencil"></i> Edit plan</button>
                    <div class="plan-divider"></div>
                    <ul class="plan-features">
                        <li><i class="bi bi-check2"></i><span>10 users</span></li>
                        <li><i class="bi bi-check2"></i><span>3 branches</span></li>
                        <li><i class="bi bi-check2"></i><span>Unlimited invoices</span></li>
                        <li><i class="bi bi-check2"></i><span>25 GB</span></li>
                        <li><i class="bi bi-check2"></i><span>14-day free trial</span></li>
                    </ul>
                </div>
            </div>

            <!-- PREMIUM PLAN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="pricing-card popular" data-plan="Premium">
                    <span class="popular-badge">Most popular</span>
                    <div class="plan-top-line third"></div>
                    <h3 class="plan-name">Premium</h3>
                    <p class="plan-description">For established multi-store brands</p>
                    <div class="plan-price"><strong class="price-value" data-monthly="7500">₹7,500</strong><span class="price-period">/month</span></div>
                    <p class="billing-note"></p>
                    <button class="edit-plan-btn" type="button" onclick="editPlan(this)"><i class="bi bi-pencil"></i> Edit plan</button>
                    <div class="plan-divider"></div>
                    <ul class="plan-features">
                        <li><i class="bi bi-check2"></i><span>30 users</span></li>
                        <li><i class="bi bi-check2"></i><span>10 branches</span></li>
                        <li><i class="bi bi-check2"></i><span>Unlimited invoices</span></li>
                        <li><i class="bi bi-check2"></i><span>100 GB</span></li>
                        <li><i class="bi bi-check2"></i><span>14-day free trial</span></li>
                    </ul>
                </div>
            </div>

            <!-- ENTERPRISE PLAN -->
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="pricing-card" data-plan="Enterprise">
                    <div class="plan-top-line fourth"></div>
                    <h3 class="plan-name">Enterprise</h3>
                    <p class="plan-description">For large chains and manufacturers</p>
                    <div class="plan-price"><strong class="price-value" data-custom="true">Custom</strong></div>
                    <p class="billing-note"></p>
                    <button class="edit-plan-btn" type="button" onclick="editPlan(this)"><i class="bi bi-pencil"></i> Edit plan</button>
                    <div class="plan-divider"></div>
                    <ul class="plan-features">
                        <li><i class="bi bi-check2"></i><span>Unlimited users</span></li>
                        <li><i class="bi bi-check2"></i><span>Unlimited branches</span></li>
                        <li><i class="bi bi-check2"></i><span>Unlimited invoices</span></li>
                        <li><i class="bi bi-check2"></i><span>Custom storage</span></li>
                        <li><i class="bi bi-check2"></i><span>14-day free trial</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('modals')
<!-- PLAN MODAL -->
<div class="modal fade" id="planModal" tabindex="-1" aria-labelledby="planModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered create-ticket-dialog">
        <div class="modal-content create-ticket-modal">
            <div class="modal-header create-ticket-header">
                <div class="create-ticket-icon">
                    <i class="bi bi-plus-lg"></i>
                </div>
                <div class="create-ticket-heading">
                    <h4 id="planModalTitle">Create Plan</h4>
                    <p>Build a new subscription plan.</p>
                </div>
                <button type="button" class="ticket-close-btn" data-bs-dismiss="modal" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="modal-body create-ticket-body">
                <form id="planForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="planName" class="ticket-form-label">Plan name <span>*</span></label>
                            <input type="text" class="form-control ticket-form-control" id="planName" placeholder="Enter plan name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="planPrice" class="ticket-form-label">Monthly price <span>*</span></label>
                            <input type="number" class="form-control ticket-form-control" id="planPrice" placeholder="Enter monthly price" min="0" step="1" required>
                        </div>
                        <div class="col-md-6 create-only-field">
                            <label for="userLimit" class="ticket-form-label">User limit <span>*</span></label>
                            <input type="number" class="form-control ticket-form-control" id="userLimit" placeholder="Enter user limit" min="1" required>
                        </div>
                        <div class="col-md-6 create-only-field">
                            <label for="branchLimit" class="ticket-form-label">Branch limit <span>*</span></label>
                            <input type="number" class="form-control ticket-form-control" id="branchLimit" placeholder="Enter branch limit" min="1" required>
                        </div>
                        <div class="col-md-6 edit-only-field" hidden>
                            <label for="planTrial" class="ticket-form-label">Trial duration</label>
                            <input type="text" class="form-control ticket-form-control" id="planTrial" placeholder="Enter trial duration" disabled>
                        </div>
                        <div class="col-md-6 edit-only-field" hidden>
                            <label for="planStorage" class="ticket-form-label">Storage</label>
                            <input type="text" class="form-control ticket-form-control" id="planStorage" placeholder="Enter storage" disabled>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer create-ticket-footer">
                <button type="button" class="ticket-cancel-btn" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="planForm" class="ticket-save-btn">Save changes</button>
            </div>
        </div>
    </div>
</div>
@endpush
