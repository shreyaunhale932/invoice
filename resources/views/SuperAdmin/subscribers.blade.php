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
                <div class="stat-value">{{ $totalSubscribers }}</div>
                <div class="stat-note">All time</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ $activeSubscribers }}</div>
                <div class="stat-note">Currently active</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Paused</div>
                <div class="stat-value">{{ $pausedSubscribers }}</div>
                <div class="stat-note">Currently paused</div>
            </div>


            <div class="stat-item">
                <div class="stat-label">Expired</div>
                <div class="stat-value">{{ $expiredSubscribers }}</div>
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
                        @forelse($subscriptions as $subscription)
                            <tr data-subscription-status="{{ ucfirst($subscription->status) }}">
                                <td class="customer-id">SUB-{{ $subscription->id }}</td>

                                <td><strong>{{ $subscription->admin_name ?? 'N/A' }}</strong></td>

                                <td>{{ $subscription->admin_email ?? '-' }}</td>

                                <td>{{ $subscription->plan_name ?? '-' }}</td>

                                <td><strong>₹{{ number_format($subscription->amount, 0) }}</strong></td>

                                <td>
                                    {{ $subscription->started_at ? \Carbon\Carbon::parse($subscription->started_at)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    {{ $subscription->ends_at ? \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    {{ $subscription->ends_at ? \Carbon\Carbon::parse($subscription->ends_at)->format('d M Y') : '-' }}
                                </td>

                                <td>
                                    @php
                                        $status = strtolower($subscription->status ?? 'pending');
                                    @endphp

                                    @if ($status == 'active')
                                        <span class="status-badge status-active">● Active</span>
                                    @elseif($status == 'trial')
                                        <span class="status-badge status-trial">● Trial</span>
                                    @elseif($status == 'expired')
                                        <span class="status-badge status-expired">● Expired</span>
                                    @else
                                        <span class="status-badge status-trial">● {{ ucfirst($status) }}</span>
                                    @endif
                                </td>

                                <td>
                                    <button class="view-customer view-subscriber" type="button" title="View Subscriber"
                                        data-id="{{ $subscription->id }}" data-name="{{ $subscription->admin_name }}"
                                        data-email="{{ $subscription->admin_email }}"
                                        data-plan="{{ $subscription->plan_name }}"
                                        data-amount="{{ $subscription->amount }}"
                                        data-start="{{ $subscription->started_at }}"
                                        data-end="{{ $subscription->ends_at }}" data-status="{{ $subscription->status }}"
                                        data-cycle="{{ $subscription->billing_cycle }}"
                                        data-payment-id="{{ $subscription->latest_payment->cashfree_payment_id ?? '' }}"
                                        data-payment-method="{{ $subscription->latest_payment->payment_method ?? '' }}"
                                        data-payment-date="{{ $subscription->latest_payment->paid_at ?? '' }}"
                                        data-payment-amount="{{ $subscription->latest_payment->amount ?? '' }}"
                                        data-payment-status="{{ $subscription->latest_payment->status ?? '' }}"
                                        data-pause-url="{{ route('superadmin.subscribers.pause', $subscription->id) }}"
                                        data-resume-url="{{ route('superadmin.subscribers.resume', $subscription->id) }}"
                                        data-cancel-url="{{ route('superadmin.subscribers.cancel', $subscription->id) }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No subscribers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div>
                    Showing {{ $subscriptions->firstItem() ?? 0 }}–{{ $subscriptions->lastItem() ?? 0 }}
                    of {{ $subscriptions->total() }}
                </div>

                <div class="pagination-buttons">
                    <a href="{{ $subscriptions->previousPageUrl() ?? '#' }}"
                        class="{{ $subscriptions->onFirstPage() ? 'disabled' : '' }}">
                        Previous
                    </a>

                    @foreach ($subscriptions->getUrlRange(1, $subscriptions->lastPage()) as $page => $url)
                        <a href="{{ $url }}"
                            class="{{ $subscriptions->currentPage() == $page ? 'active' : '' }}">
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $subscriptions->nextPageUrl() ?? '#' }}"
                        class="{{ !$subscriptions->hasMorePages() ? 'disabled' : '' }}">
                        Next
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    <!-- ================= EDIT SUBSCRIBER MODAL ================= -->
    <div class="modal fade" id="subscriberEditModal" tabindex="-1" aria-labelledby="subscriberEditTitle"
        aria-hidden="true">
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
                                <label for="subscriberEditName" class="ticket-form-label">Name / title
                                    <span>*</span></label>
                                <input id="subscriberEditName" name="title" type="text"
                                    class="form-control ticket-form-control" placeholder="Enter name / title" required>
                            </div>
                            <div class="col-md-6">
                                <label for="subscriberEditStatus" class="ticket-form-label">Status <span>*</span></label>
                                <input id="subscriberEditStatus" name="status" type="text"
                                    class="form-control ticket-form-control" placeholder="Enter status" required>
                            </div>
                            <div class="col-md-6">
                                <label for="subscriberEditOwner" class="ticket-form-label">Owner <span>*</span></label>
                                <input id="subscriberEditOwner" name="owner" type="text"
                                    class="form-control ticket-form-control" placeholder="Enter owner" required>
                            </div>
                            <div class="col-md-6">
                                <label for="subscriberEditNote" class="ticket-form-label">Internal note
                                    <span>*</span></label>
                                <input id="subscriberEditNote" name="note" type="text"
                                    class="form-control ticket-form-control" placeholder="Enter internal note" required>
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
                <div class="profile-customer-name" id="subscriberProfileName">Subscriber Name</div>
                <div class="profile-customer-meta">
                    <span id="subscriberProfileId">SUB-0000</span>
                    &nbsp;•&nbsp;
                    <span class="status-badge status-expired" id="subscriberProfileStatus">Active</span>
                </div>
            </div>
        </div>

        <div class="profile-tabs">
            <button class="profile-tab active" data-tab="overview" type="button">Overview</button>
            <button class="profile-tab" data-tab="personal">Customer</button>
            <button class="profile-tab" data-tab="orders">Payments</button>
        </div>

        <div class="profile-body">

            <div class="profile-content active" id="tab-overview">

                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Subscriber ID</label>
                        <strong id="profileSubscriberId">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Plan Name</label>
                        <strong id="profilePlanName">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Subscription Amount</label>
                        <strong id="profileAmount">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Start Date</label>
                        <strong id="profileStartDate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Expiry Date</label>
                        <strong data-subscriber-expiry id="profileExpiryDate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Renewal Date</label>
                        <strong data-subscriber-renewal id="profileRenewalDate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Subscription Status</label>
                        <strong id="profileSubscriptionStatus">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Status</label>
                        <strong id="profilePaymentStatus">-</strong>
                    </div>

                </div>

            </div>

            <!-- PERSONAL -->

            <div class="profile-content" id="tab-personal">
                <div class="profile-grid">
                    <div class="profile-field">
                        <label>Customer Name</label>
                        <strong id="profileCustomerName">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Email</label>
                        <strong id="profileCustomerEmail">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Mobile Number</label>
                        <strong id="profileMobileNumber">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Customer ID</label>
                        <strong id="profileCustomerId">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Account Status</label>
                        <strong id="profileAccountStatus">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Registration Date</label>
                        <strong id="profileRegistrationDate">-</strong>
                    </div>
                </div>
            </div>


            <!-- ORDERS -->

            <div class="profile-content" id="tab-orders">
                <div class="profile-grid">
                    <div class="profile-field">
                        <label>Transaction ID</label>
                        <strong id="profileTransactionId">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Method</label>
                        <strong id="profilePaymentMethod">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Last Payment</label>
                        <strong id="profileLastPayment">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Amount</label>
                        <strong id="profilePaymentAmount">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Invoice</label>
                        <strong id="profileInvoice">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Status</label>
                        <strong id="profileTransactionStatus">-</strong>
                    </div>
                </div>
            </div>




        </div>
        <div class="subscriber-actions">
            <button class="subscriber-action-button" id="extendSubscriptionBtn" type="button">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                Extend
            </button>
            <button class="subscriber-action-button subscriber-pause-button" id="pauseSubscriptionBtn" type="button">
                <i class="bi bi-pause-circle" aria-hidden="true"></i>
                <span>Pause Subscription</span>
            </button>
            <button class="subscriber-action-button subscriber-cancel-button" id="cancelSubscriptionBtn" type="button">
                <i class="bi bi-slash-circle" aria-hidden="true"></i>
                Cancel Subscription
            </button>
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

    <div class="modal fade subscriber-action-modal" id="extendSubscriptionModal" tabindex="-1"
        aria-labelledby="extendSubscriptionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content subscriber-action-modal-content">
                <div class="subscriber-action-modal-header">
                    <h2 id="extendSubscriptionTitle">Extend Subscription</h2>
                    <button type="button" class="subscriber-modal-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="subscriber-action-modal-body">
                    <p>Current expiry: <span id="subscriberCurrentExpiry">—</span>. Extension will be added on top.</p>
                    <div class="subscriber-extension-control">
                        <label for="subscriberExtensionDays">Add</label>
                        <input id="subscriberExtensionDays" type="number" min="1" step="1"
                            value="7">
                        <span>Months</span>
                    </div>
                    <p class="subscriber-new-expiry">New expiry: <strong id="subscriberNewExpiry">—</strong></p>
                    <p class="subscriber-action-error" id="subscriberExtensionError" role="alert" hidden></p>
                </div>
                <div class="subscriber-action-modal-footer">
                    <button type="button" class="subscriber-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="subscriber-modal-primary"
                        id="confirmExtendSubscriptionBtn">Extend</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade subscriber-action-modal" id="cancelSubscriptionModal" tabindex="-1"
        aria-labelledby="cancelSubscriptionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content subscriber-action-modal-content">
                <div class="subscriber-cancel-confirmation">
                    <div class="subscriber-confirmation-title">
                        <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                        <strong id="cancelSubscriptionTitle">Cancel this subscription?</strong>
                    </div>
                    <p>This will immediately cancel the subscription. The customer will lose their benefits.</p>
                </div>
                <div class="subscriber-action-modal-footer">
                    <button type="button" class="subscriber-modal-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="subscriber-modal-danger" id="confirmCancelSubscriptionBtn">Yes,
                        cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade subscriber-action-modal" id="pauseSubscriptionModal" tabindex="-1"
        aria-labelledby="pauseSubscriptionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content subscriber-action-modal-content">
                <div class="subscriber-cancel-confirmation">
                    <div class="subscriber-confirmation-title">
                        <i class="bi bi-pause-circle-fill" aria-hidden="true"></i>
                        <strong id="pauseSubscriptionTitle">Pause this subscription?</strong>
                    </div>
                    <p>The subscription will remain paused until you resume it.</p>
                </div>
                <div class="subscriber-action-modal-footer">
                    <button type="button" class="subscriber-modal-secondary" data-bs-dismiss="modal">Keep
                        active</button>
                    <button type="button" class="subscriber-modal-primary"
                        id="confirmPauseSubscriptionBtn">Pause</button>
                </div>
            </div>
        </div>
    </div>

    <form id="subscriberActionForm" method="POST" style="display:none;">
        @csrf
    </form>
@endpush
@section('scripts')
<script>
   
    let currentSubscriberActions = {};
    let currentSubscriberStatus = '';

    document.addEventListener('click', function(e) {
        const button = e.target.closest('.view-subscriber');
        if (!button) return;

        const data = button.dataset;

        const setValue = (id, value) => {
            const element = document.getElementById(id);
            if (element) element.textContent = value || '-';
        };

        const formatDate = (date) => {
            if (!date) return '-';

            const parsed = new Date(date.replace(' ', 'T'));

            if (isNaN(parsed)) return '-';

            return parsed.toLocaleDateString('en-GB', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        };

        const formatAmount = (value) => {
            if (!value) return '-';
            return '₹' + Number(value).toLocaleString('en-IN');
        };

        const status = (data.status || 'pending').toLowerCase();
        const name = data.name || 'N/A';

        currentSubscriberStatus = status;

        currentSubscriberActions = {
            pause: data.pauseUrl,
            resume: data.resumeUrl,
            cancel: data.cancelUrl
        };

        // Profile header
        setValue('subscriberProfileAvatar', name.substring(0, 2).toUpperCase());
        setValue('subscriberProfileName', name);
        setValue('subscriberProfileId', 'SUB-' + data.id);
        setValue('subscriberProfileStatus', status);

        const statusElement = document.getElementById('subscriberProfileStatus');

        if (statusElement) {
            statusElement.className = 'status-badge';

            if (status === 'active') {
                statusElement.classList.add('status-active');
            } else if (status === 'expired' || status === 'cancelled') {
                statusElement.classList.add('status-expired');
            } else {
                statusElement.classList.add('status-trial');
            }
        }

        // Overview
        setValue('profileSubscriberId', 'SUB-' + data.id);
        setValue('profilePlanName', data.plan);
        setValue('profileAmount', formatAmount(data.amount));
        setValue('profileStartDate', formatDate(data.start));
        setValue('profileExpiryDate', formatDate(data.end));
        setValue('profileRenewalDate', formatDate(data.end));
        setValue('profileSubscriptionStatus', status);
        setValue('profilePaymentStatus', data.paymentStatus);

        // Customer
        setValue('profileCustomerName', name);
        setValue('profileCustomerEmail', data.email);
        setValue('profileAccountStatus', status);
        setValue('profileRegistrationDate', formatDate(data.start));

        // Payments
        setValue('profileTransactionId', data.paymentId);
        setValue('profilePaymentMethod', data.paymentMethod);
        setValue('profileLastPayment', formatDate(data.paymentDate));
        setValue('profilePaymentAmount', formatAmount(data.paymentAmount));
        setValue('profileTransactionStatus', data.paymentStatus);
        setValue('profileInvoice', '-');

        // Pause / Resume button
        const pauseButton = document.getElementById('pauseSubscriptionBtn');

        if (pauseButton) {
            if (status === 'active') {
                pauseButton.style.display = '';
                pauseButton.innerHTML =
                    '<i class="bi bi-pause-circle"></i><span>Pause Subscription</span>';
            } else if (status === 'paused') {
                pauseButton.style.display = '';
                pauseButton.innerHTML =
                    '<i class="bi bi-play-circle"></i><span>Resume Subscription</span>';
            } else {
                pauseButton.style.display = 'none';
            }
        }

        // Cancel button
        const cancelButton = document.getElementById('cancelSubscriptionBtn');

        if (cancelButton) {
            cancelButton.style.display = ['active', 'paused'].includes(status) ? '' : 'none';
        }
    });

    // Open Pause / Resume confirmation
    document.getElementById('pauseSubscriptionBtn')?.addEventListener('click', function() {
        const isPaused = currentSubscriberStatus === 'paused';

        document.getElementById('pauseSubscriptionTitle').textContent =
            isPaused ? 'Resume this subscription?' : 'Pause this subscription?';

        document.querySelector('#pauseSubscriptionModal .subscriber-cancel-confirmation p')
            .textContent = isPaused ?
            'The subscription will be activated again.' :
            'The subscription will remain paused until you resume it.';

        document.getElementById('confirmPauseSubscriptionBtn').textContent =
            isPaused ? 'Resume' : 'Pause';

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('pauseSubscriptionModal')
        ).show();
    });

    // Confirm Pause / Resume
    document.getElementById('confirmPauseSubscriptionBtn')?.addEventListener('click', function() {
        const isPaused = currentSubscriberStatus === 'paused';

        submitSubscriberAction(
            isPaused ? currentSubscriberActions.resume : currentSubscriberActions.pause
        );
    });

    // Open Cancel confirmation
    document.getElementById('cancelSubscriptionBtn')?.addEventListener('click', function() {
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById('cancelSubscriptionModal')
        ).show();
    });

    // Confirm Cancel
    document.getElementById('confirmCancelSubscriptionBtn')?.addEventListener('click', function() {
        submitSubscriberAction(currentSubscriberActions.cancel);
    });

    // Submit action to Laravel
    function submitSubscriberAction(url) {
  
        if (!url) {
            alert('Action URL not found.');
            return;
        }

        const form = document.getElementById('subscriberActionForm');
        form.action = url;
        form.submit();
    }
</script>
@endsection
