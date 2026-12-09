@extends('layout.superadmin')

@section('title', 'Orders - JewelERP Super Admin')

@section('content')
    @php
        $totalInvoices = $invoices->count();

        $paidCount = $invoices
            ->filter(function ($invoice) {
                return in_array(strtolower((string) ($invoice->payment?->status ?? '')), [
                    'paid',
                    'success',
                    'successful',
                    'completed',
                ]);
            })
            ->count();

        $pendingCount = $invoices
            ->filter(function ($invoice) {
                return in_array(strtolower((string) ($invoice->payment?->status ?? '')), ['pending', 'initialized']);
            })
            ->count();

        $failedCount = $invoices
            ->filter(function ($invoice) {
                return in_array(strtolower((string) ($invoice->payment?->status ?? '')), [
                    'failed',
                    'cancelled',
                    'refunded',
                ]);
            })
            ->count();

        $paymentStatuses = $invoices->map(fn($invoice) => $invoice->payment?->status)->filter()->unique();
    @endphp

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
                    Track subscription invoices and payment details of your customers.
                </p>
            </div>

            <div class="header-actions">
                <button class="btn-custom" id="exportOrdersBtn" type="button">
                    <i class="bi bi-download me-2"></i> Export
                </button>
            </div>
        </div>

        <!-- STATS -->
        <div class="stats-card">
            <div class="stat-item">
                <div class="stat-label">All Invoices</div>
                <div class="stat-value">{{ $totalInvoices }}</div>
                <div class="stat-note">Total subscription invoices</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Paid</div>
                <div class="stat-value">{{ $paidCount }}</div>
                <div class="stat-note">Successful payments</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Pending</div>
                <div class="stat-value">{{ $pendingCount }}</div>
                <div class="stat-note">Awaiting payment</div>
            </div>

            <div class="stat-item">
                <div class="stat-label">Failed</div>
                <div class="stat-value">{{ $failedCount }}</div>
                <div class="stat-note">Unsuccessful payments</div>
            </div>
        </div>

        <!-- FILTERS -->
        <div class="filter-card">
            <div class="tabs-row">
                <button class="customer-tab active" type="button" data-tab-filter="all">
                    All Invoices
                </button>
                <button class="customer-tab" type="button" data-tab-filter="paid">
                    Paid
                </button>
                <button class="customer-tab" type="button" data-tab-filter="pending">
                    Pending
                </button>
                <button class="customer-tab" type="button" data-tab-filter="failed">
                    Failed
                </button>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-card">
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input type="text" id="customerSearch" placeholder="Search invoices...">
                </div>

                <div class="d-flex gap-2">
                    <select class="filter-select" id="orderStatusSelect">
                        <option value="">All Payment Status</option>
                        @foreach ($paymentStatuses as $paymentStatus)
                            <option value="{{ strtolower($paymentStatus) }}">
                                {{ ucfirst($paymentStatus) }}
                            </option>
                        @endforeach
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
                            <th>Invoice No. <i class="bi bi-arrow-up-short"></i></th>
                            <th>Business Name <i class="bi bi-arrow-up-short"></i></th>
                            <th>Plan <i class="bi bi-arrow-up-short"></i></th>
                            <th>Billing Cycle <i class="bi bi-arrow-up-short"></i></th>
                            <th>Invoice Date <i class="bi bi-arrow-up-short"></i></th>
                            <th>Amount <i class="bi bi-arrow-up-short"></i></th>
                            <th>Payment Status <i class="bi bi-arrow-up-short"></i></th>
                            <th></th>
                        </tr>
                    </thead>

                    <tbody id="customerTableBody">
                        @forelse($invoices as $invoice)
                            @php
                                $paymentStatus = strtolower((string) ($invoice->payment?->status ?? 'unavailable'));

                                $statusClass = in_array($paymentStatus, ['paid', 'success', 'successful', 'completed'])
                                    ? 'status-active'
                                    : (in_array($paymentStatus, ['pending', 'initialized'])
                                        ? 'status-trial'
                                        : 'status-expired');

                                $businessName =
                                    $invoice->subscription?->admin?->company ?: $invoice->customer_name ?: 'N/A';

                                $adminName = $invoice->subscription?->admin?->name ?? 'N/A';
                                $adminEmail =
                                    $invoice->subscription?->admin?->email ?: $invoice->customer_email ?: 'N/A';

                                $adminPhone = $invoice->subscription?->admin?->phone ?? 'N/A';

                                $searchText = strtolower(
                                    implode(' ', [
                                        $invoice->invoice_number,
                                        $businessName,
                                        $adminName,
                                        $adminEmail,
                                        $invoice->subscription?->plan_name,
                                        $invoice->subscription?->billing_cycle,
                                        $paymentStatus,
                                        $invoice->status,
                                    ]),
                                );
                            @endphp

                            <tr data-search="{{ $searchText }}" data-payment-status="{{ $paymentStatus }}"
                                data-invoice-id="{{ $invoice->invoice_number }}">
                                <td class="customer-id">
                                    {{ $invoice->invoice_number }}
                                </td>

                                <td>
                                    <strong>{{ $businessName }}</strong>
                                </td>

                                <td>
                                    {{ $invoice->subscription?->plan_name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ ucfirst($invoice->subscription?->billing_cycle ?? 'N/A') }}
                                </td>

                                <td>
                                    {{ $invoice->issued_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    <strong>
                                        {{ $invoice->currency ?? 'INR' }}
                                        {{ number_format((float) $invoice->total_amount, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        ● {{ ucfirst($paymentStatus) }}
                                    </span>
                                </td>

                                <td>
                                    <button class="view-customer" type="button" title="View Invoice"
                                        data-business="{{ $invoice->subscription?->admin?->company ?? ($invoice->customer_name ?? 'N/A') }}"
                                        data-id="{{ $invoice->invoice_number ?? 'N/A' }}"
                                        data-status="{{ $invoice->subscription?->status ?? ($invoice->status ?? 'Unknown') }}"
                                        data-owner="{{ $invoice->subscription?->admin?->name ?? 'N/A' }}"
                                        data-email="{{ $invoice->subscription?->admin?->email ?? ($invoice->customer_email ?? 'N/A') }}"
                                        data-phone="{{ $invoice->subscription?->admin?->phone ?? 'N/A' }}"
                                        data-date="{{ $invoice->issued_at?->format('d M Y') ?? 'N/A' }}" data-login="N/A"
                                        data-orders="{{ ($invoice->subscription?->plan_name ?? 'N/A') . ' - ' . ($invoice->subscription?->billing_cycle ?? 'N/A') }}">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    No subscription invoices found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div id="invoiceCount">
                    Showing {{ $totalInvoices }} invoice(s)
                </div>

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
    <!-- PROFILE OVERLAY & DRAWER -->
    <div class="profile-overlay" id="profileOverlay"></div>

    <div class="profile-drawer" id="profileDrawer">

        <div class="profile-header">
            <div class="profile-header-top">
                <div>
                    <div class="profile-small-label">Detail view</div>
                    <div class="profile-title">Invoice details</div>
                </div>

                <button class="close-profile" id="closeProfile" type="button">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div class="profile-customer-info">
            <div class="profile-avatar" id="profileAvatar">IN</div>

            <div>
                <div class="profile-customer-name" id="profileBusiness">-</div>

                <div class="profile-customer-meta">
                    <span id="profileCustomerId">-</span>
                    <span class="status-badge status-active" id="profileStatus">-</span>
                </div>
            </div>
        </div>

        <div class="profile-tabs">
            <button class="profile-tab active" data-tab="overview" type="button">
                Overview
            </button>

            <button class="profile-tab" data-tab="personal" type="button">
                Customer
            </button>

            <button class="profile-tab" data-tab="payments" type="button">
                Payment
            </button>

            <button class="profile-tab" data-tab="activity" type="button">
                Invoice
            </button>
        </div>

        <div class="profile-body">

            <!-- OVERVIEW -->
            <div class="profile-content active" id="tab-overview">
                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Invoice Number</label>
                        <strong id="detailInvoiceNumber">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Plan</label>
                        <strong id="detailPlan">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Billing Cycle</label>
                        <strong id="detailBillingCycle">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Invoice Date</label>
                        <strong id="detailInvoiceDate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Taxable Amount</label>
                        <strong id="detailTaxableAmount">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>GST Rate</label>
                        <strong id="detailGstRate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Invoice Status</label>
                        <strong id="detailInvoiceStatus">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Total Amount</label>
                        <strong id="detailTotalAmount">-</strong>
                    </div>

                </div>
            </div>

            <!-- CUSTOMER -->
            <div class="profile-content" id="tab-personal">
                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Business Name</label>
                        <strong id="detailBusinessName">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Admin Name</label>
                        <strong id="detailAdminName">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Email</label>
                        <strong id="detailEmail">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Phone</label>
                        <strong id="detailPhone">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>GSTIN</label>
                        <strong id="detailGstin">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Place of Supply</label>
                        <strong id="detailPlaceOfSupply">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Billing Address</label>
                        <strong id="detailBillingAddress">-</strong>
                    </div>

                </div>
            </div>

            <!-- PAYMENT -->
            <div class="profile-content" id="tab-payments">
                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Payment ID</label>
                        <strong id="detailPaymentId">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Method</label>
                        <strong id="detailPaymentMethod">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Date</label>
                        <strong id="detailPaymentDate">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>Payment Status</label>
                        <strong id="detailPaymentStatus">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>CGST</label>
                        <strong id="detailCgst">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>SGST</label>
                        <strong id="detailSgst">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>IGST</label>
                        <strong id="detailIgst">-</strong>
                    </div>

                </div>
            </div>

            <!-- INVOICE -->
            <div class="profile-content" id="tab-activity">
                <div class="profile-grid">

                    <div class="profile-field">
                        <label>Invoice Number</label>
                        <strong id="detailInvoiceNumberPdf">-</strong>
                    </div>

                    <div class="profile-field">
                        <label>PDF</label>

                        @if ($invoice)
                            <a href="{{ route('superadmin.subscription.invoice.download', $invoice->id) }}"
                                class="download-button">
                                <i class="bi bi-download"></i> Download
                            </a>
                        @else
                            <span class="text-muted small">Unavailable</span>
                        @endif
                    </div>

                </div>
            </div>

        </div>

        <div class="profile-footer">
            <button id="closeInvoiceDetails" type="button">
                Close
            </button>
        </div>

    </div>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput = document.getElementById('customerSearch');
            const statusSelect = document.getElementById('orderStatusSelect');
            const tableBody = document.getElementById('customerTableBody');
            const invoiceCount = document.getElementById('invoiceCount');

            const rows = Array.from(tableBody.querySelectorAll('tr[data-invoice-id]'));

            let activeTab = 'all';

            function getPaymentCategory(status) {
                status = (status || '').toLowerCase();

                if (['paid', 'success', 'successful', 'completed'].includes(status)) {
                    return 'paid';
                }

                if (['pending', 'initialized'].includes(status)) {
                    return 'pending';
                }

                if (['failed', 'cancelled', 'refunded'].includes(status)) {
                    return 'failed';
                }

                return 'other';
            }

            function filterInvoices() {
                const searchValue = (searchInput.value || '').toLowerCase().trim();
                const selectedStatus = (statusSelect.value || '').toLowerCase();

                let visibleCount = 0;

                rows.forEach(function(row) {
                    const rowSearch = row.dataset.search || '';
                    const paymentStatus = row.dataset.paymentStatus || '';
                    const category = getPaymentCategory(paymentStatus);

                    const matchesSearch = rowSearch.includes(searchValue);
                    const matchesStatus = !selectedStatus || paymentStatus === selectedStatus;
                    const matchesTab = activeTab === 'all' || category === activeTab;

                    const visible = matchesSearch && matchesStatus && matchesTab;

                    row.style.display = visible ? '' : 'none';

                    if (visible) {
                        visibleCount++;
                    }
                });

                invoiceCount.textContent = 'Showing ' + visibleCount + ' invoice(s)';
            }

            if (searchInput) {
                searchInput.addEventListener('input', filterInvoices);
            }

            if (statusSelect) {
                statusSelect.addEventListener('change', filterInvoices);
            }

            document.querySelectorAll('[data-tab-filter]').forEach(function(button) {
                button.addEventListener('click', function() {
                    document.querySelectorAll('[data-tab-filter]').forEach(function(tab) {
                        tab.classList.remove('active');
                    });

                    button.classList.add('active');
                    activeTab = button.dataset.tabFilter;

                    filterInvoices();
                });
            });

            // DRAWER
            const drawer = document.getElementById('profileDrawer');
            const overlay = document.getElementById('profileOverlay');

            function setDetail(id, value) {
                const element = document.getElementById(id);

                if (element) {
                    element.textContent = value || 'N/A';
                }
            }

            function openDrawer(button) {
                const data = button.dataset;

                setDetail('profileBusiness', data.business);
                setDetail('profileCustomerId', data.invoice);
                setDetail('profileStatus', data.paymentStatus);

                const avatar = document.getElementById('profileAvatar');
                if (avatar) {
                    avatar.textContent = (data.business || 'IN')
                        .trim()
                        .split(/\s+/)
                        .slice(0, 2)
                        .map(word => word.charAt(0))
                        .join('')
                        .toUpperCase();
                }

                setDetail('detailInvoiceNumber', data.invoice);
                setDetail('detailPlan', data.plan);
                setDetail('detailBillingCycle', data.cycle);
                setDetail('detailInvoiceDate', data.date);
                setDetail('detailTaxableAmount', data.currency + ' ' + data.taxable);
                setDetail('detailGstRate', data.gstRate + '%');
                setDetail('detailInvoiceStatus', data.invoiceStatus);
                setDetail('detailTotalAmount', data.currency + ' ' + data.total);

                setDetail('detailBusinessName', data.business);
                setDetail('detailAdminName', data.admin);
                setDetail('detailEmail', data.email);
                setDetail('detailPhone', data.phone);
                setDetail('detailGstin', data.customerGstin);
                setDetail('detailPlaceOfSupply', data.placeOfSupply);
                setDetail('detailBillingAddress', data.billingAddress);

                setDetail('detailPaymentId', data.paymentId);
                setDetail('detailPaymentMethod', data.paymentMethod);
                setDetail('detailPaymentDate', data.paymentDate);
                setDetail('detailPaymentStatus', data.paymentStatus);
                setDetail('detailCgst', data.currency + ' ' + data.cgst);
                setDetail('detailSgst', data.currency + ' ' + data.sgst);
                setDetail('detailIgst', data.currency + ' ' + data.igst);

                setDetail('detailInvoiceNumberPdf', data.invoice);
                setDetail('detailPdfPath', data.pdfPath);

                document.querySelectorAll('.profile-tab').forEach(function(tab) {
                    tab.classList.remove('active');
                });

                document.querySelectorAll('.profile-content').forEach(function(content) {
                    content.classList.remove('active');
                });

                document.querySelector('.profile-tab[data-tab="overview"]')?.classList.add('active');
                document.getElementById('tab-overview')?.classList.add('active');

                drawer.classList.add('active');
                overlay.classList.add('active');
            }

            function closeDrawer() {
                drawer.classList.remove('active');
                overlay.classList.remove('active');
            }

            document.querySelectorAll('.view-customer').forEach(function(button) {
                button.addEventListener('click', function() {
                    openDrawer(button);
                });
            });

            document.getElementById('closeProfile')?.addEventListener('click', closeDrawer);
            document.getElementById('closeInvoiceDetails')?.addEventListener('click', closeDrawer);
            overlay?.addEventListener('click', closeDrawer);

            // DRAWER TABS
            document.querySelectorAll('.profile-tab').forEach(function(button) {
                button.addEventListener('click', function() {
                    const tabName = button.dataset.tab;

                    document.querySelectorAll('.profile-tab').forEach(function(tab) {
                        tab.classList.remove('active');
                    });

                    document.querySelectorAll('.profile-content').forEach(function(content) {
                        content.classList.remove('active');
                    });

                    button.classList.add('active');
                    document.getElementById('tab-' + tabName)?.classList.add('active');
                });
            });

        });
    </script>
@endpush
