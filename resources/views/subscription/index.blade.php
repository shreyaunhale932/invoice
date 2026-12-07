@extends('layout.newlayout')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet"
        href="{{ asset('assets/css/admin-billing.css') }}?v={{ file_exists(public_path('assets/css/admin-billing.css')) ? filemtime(public_path('assets/css/admin-billing.css')) : '1' }}">
@endpush

@section('content')
    <div class="page-wrapper page-wrapper-new">
        <div class="admin-billing-shell">
            <div class="billing-page">

                <header class="page-header">
                    <span class="eyebrow">BILLING &amp; PRICING</span>
                    <h1>Billing &amp; Pricing</h1>
                    <p>Manage your subscription, renewals and invoices.</p>
                </header>

                <!-- Subscription Cards -->
                <section class="subscription-grid">

                    <!-- Current Subscription -->
                    <article class="subscription-card current-plan">
                        <div class="plan-header">
                            <div class="plan-icon"><i class="bi bi-stack"></i></div>
                            <div class="plan-details">
                                <span class="small-label">CURRENT SUBSCRIPTION</span>
                                <h2>{{ $summary ? $summary['plan_title'] : 'No Active Plan' }}</h2>
                            </div>
                            @if ($summary)
                                <span class="active-badge {{ $activeSubscription->status === 'paused' ? 'inactive' : '' }}">
                                    {{ strtoupper($activeSubscription->status) }}
                                </span>
                            @else
                                <span class="active-badge inactive">INACTIVE</span>
                            @endif
                        </div>

                        <div class="plan-price">
                            @if ($summary)
                                <strong>₹{{ number_format($summary['display_amount'], 0) }}</strong>
                                <span>{{ $summary['display_unit'] }}</span>
                                <b>|</b>
                                <span class="billing-period">{{ $summary['billing_period_text'] }}</span>
                            @else
                                <strong>₹0</strong>
                                <span>/ month</span>
                                <b>|</b>
                                <span class="billing-period">Select a plan to activate</span>
                            @endif
                        </div>

                        <div class="plan-actions">
                            @if ($summary)
                                @if (in_array(strtolower($summary['status'] ?? ''), ['expired', 'cancelled']))
                                    <button class="primary-button" type="button" data-bs-toggle="modal"
                                        data-bs-target="#renewalModal">
                                        Renew Plan
                                    </button>
                                @endif
                                <a href="{{ route('admin.subscription.plans') }}" class="secondary-button">
                                    View Plans
                                </a>
                                <button class="primary-button" type="button" data-bs-toggle="modal"
                                    data-bs-target="#manageSubscriptionModal">
                                    Manage Subscription
                                </button>
                            @else
                                <a href="{{ route('admin.subscription.plans') }}" class="primary-button">
                                    Choose a Plan
                                </a>
                            @endif
                        </div>
                    </article>

                    <!-- Billing Cycle -->
                    <article class="subscription-card cycle-card">
                        <div class="billing-info-grid">
                            <div>
                                <span class="small-label">Billing cycle</span>
                                <strong>{{ $summary ? $summary['billing_cycle_label'] : '—' }}</strong>
                            </div>
                            <div>
                                <span class="small-label">Purchase date</span>
                                <strong>{{ $summary ? $summary['purchase_date'] : '—' }}</strong>
                            </div>
                            <div>
                                <span class="small-label">Expiry date</span>
                                <strong>{{ $summary ? $summary['expiry_date'] : '—' }}</strong>
                            </div>
                        </div>

                        <div class="days-remaining">
                            <span class="small-label">Days remaining</span>
                            <strong>{{ $summary ? $summary['days_remaining'] . ' days' : '0 days' }}</strong>
                        </div>

                        <div class="progress-labels">
                            <span>Subscription validity</span>
                            <span>{{ $summary ? $summary['days_remaining'] . ' days remaining' : 'No active cycle' }}</span>
                        </div>

                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ $summary ? $summary['progress_percent'] : 0 }}%;">
                            </div>
                        </div>
                    </article>

                </section>

                <!-- Billing Records -->
                <section class="invoice-section">
                    <div class="invoice-header">
                        <div>
                            <span class="eyebrow">BILLING RECORDS</span>
                            <h2>Billing &amp; Invoices</h2>
                            <p>Your recent Jewelerp subscription payments.</p>
                        </div>

                        @if ($payments->count() > 5)
                            <button class="view-all-button" type="button" id="toggleAllInvoicesBtn">
                                View All
                            </button>
                        @endif
                    </div>

                    <div class="invoice-table-wrapper">
                        <table class="invoice-table">
                            <thead>
                                <tr>
                                    <th>INVOICE NUMBER</th>
                                    <th>DATE</th>
                                    <th>PLAN</th>
                                    <th>AMOUNT</th>
                                    <th>GST</th>
                                    <th>PAYMENT STATUS</th>
                                    <th>DOWNLOAD PDF</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($payments as $index => $payment)
                                    @php
                                        $invoice = $payment->invoice;
                                        $gstAmount = $invoice
                                            ? (float) $invoice->cgst_amount +
                                                (float) $invoice->sgst_amount +
                                                (float) $invoice->igst_amount
                                            : 0;
                                        $baseAmount = $invoice
                                            ? (float) $invoice->taxable_amount
                                            : (float) $payment->amount;
                                        $status = strtolower((string) $payment->status);
                                        $statusClass =
                                            $status === 'success'
                                                ? 'paid'
                                                : ($status === 'failed'
                                                    ? 'failed'
                                                    : 'pending');
                                        $statusLabel =
                                            $status === 'success' ? 'PAID' : strtoupper($status ?: 'PENDING');
                                    @endphp
                                    <tr class="{{ $index >= 5 ? 'extra-invoice-row d-none' : '' }}">
                                        <td class="invoice-number">
                                            {{ $invoice?->invoice_number ?? ($payment->cashfree_payment_id ?? 'PAY-' . $payment->id) }}
                                        </td>
                                        <td>{{ ($invoice?->issued_at ?? ($payment->paid_at ?? $payment->created_at))?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td>{{ $payment->subscription?->plan_name ?? 'Subscription' }}</td>
                                        <td>₹{{ number_format($baseAmount, 2) }}</td>
                                        <td>₹{{ number_format($gstAmount, 2) }}</td>
                                        <td>
                                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                        </td>
                                        <td>
                                            @if ($invoice)
                                                <a href="{{ route('admin.subscription.invoice.download', $invoice->id) }}"
                                                    class="download-button">
                                                    <i class="bi bi-download"></i> Download
                                                </a>
                                            @else
                                                <span class="text-muted small">Unavailable</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">
                                            No billing or invoice records found yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

            </div>
        </div>
    </div>

    @if ($summary && $activeSubscription)
        <div class="modal fade renewal-modal" id="renewalModal" tabindex="-1" aria-labelledby="renewalModalLabel"
            aria-describedby="renewalModalDescription" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <div class="renewal-modal-heading">
                            <span class="renewal-eyebrow">RENEW SUBSCRIPTION</span>
                            <h2 class="modal-title" id="renewalModalLabel">Confirm your renewal</h2>
                            <p id="renewalModalDescription">
                                Review the pricing before confirming this subscription change.
                            </p>
                        </div>

                        <button class="renewal-close" type="button" data-bs-dismiss="modal" aria-label="Close">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="renewal-plans">
                            <div class="renewal-plan-card">
                                <span>Current plan</span>
                                <strong>{{ $summary['plan_short'] }}</strong>
                                <small>₹{{ number_format($summary['renewal_base'], 0) }}</small>
                            </div>

                            <i class="bi bi-arrow-right renewal-plan-arrow" aria-hidden="true"></i>

                            <div class="renewal-plan-card renewal-plan-next">
                                <span>Renewing plan</span>
                                <strong>{{ $summary['plan_short'] }}</strong>
                                <small>₹{{ number_format($summary['renewal_base'], 0) }}</small>
                            </div>
                        </div>

                        <div class="renewal-summary">
                            <div class="renewal-summary-row">
                                <span>Renewal duration</span>
                                <strong>{{ $summary['duration_label'] }}</strong>
                            </div>
                            <div class="renewal-summary-row">
                                <span>Selected plan amount</span>
                                <strong>₹{{ number_format($summary['renewal_base'], 2) }}</strong>
                            </div>
                            <div class="renewal-summary-row">
                                <span>Renewal amount</span>
                                <strong>₹{{ number_format($summary['renewal_base'], 2) }}</strong>
                            </div>
                            <div class="renewal-summary-row">
                                <span>GST (18%)</span>
                                <strong>₹{{ number_format($summary['renewal_gst'], 2) }}</strong>
                            </div>
                            <div class="renewal-summary-row renewal-total">
                                <span>Final payable amount</span>
                                <strong>₹{{ number_format($summary['renewal_total'], 2) }}</strong>
                            </div>
                        </div>

                        <div class="renewal-notice" id="renewalNoticeBox">
                            The plan updates only after payment confirmation.
                        </div>
                    </div>

                    <div class="modal-footer renewal-modal-footer">
                        <button class="renewal-cancel" type="button" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button class="renewal-confirm" type="button" id="confirmRenewalBtn"
                            data-verify-url="{{ route('admin.subscription.verify', $activeSubscription->id) }}">
                            Confirm Renewal
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if ($summary && $activeSubscription)
        <div class="modal fade" id="manageSubscriptionModal" tabindex="-1"
            aria-labelledby="manageSubscriptionModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="manageSubscriptionModalLabel">
                            Manage Subscription
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p>Choose what you want to do with your current subscription.</p>

                        <div class="d-grid gap-3">

                            @if ($activeSubscription->status === 'active')
                                <form method="POST" action="{{ route('admin.subscription.pause') }}"
                                    onsubmit="return confirm('Are you sure you want to pause your subscription?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-warning w-100">
                                        Pause Subscription
                                    </button>
                                </form>
                            @endif

                            @if ($activeSubscription->status === 'paused')
                                <form method="POST" action="{{ route('admin.subscription.resume') }}"
                                    onsubmit="return confirm('Are you sure you want to resume your subscription?')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success w-100">
                                        Resume Subscription
                                    </button>
                                </form>
                            @endif

                            @if (in_array($activeSubscription->status, ['active', 'paused']))
                                <form method="POST" action="{{ route('admin.subscription.cancel') }}"
                                    onsubmit="return confirm('Are you sure you want to cancel your subscription? This action cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        Cancel Subscription
                                    </button>
                                </form>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleAllBtn = document.getElementById('toggleAllInvoicesBtn');
            if (toggleAllBtn) {
                let expanded = false;
                toggleAllBtn.addEventListener('click', function() {
                    expanded = !expanded;
                    document.querySelectorAll('.extra-invoice-row').forEach(function(row) {
                        row.classList.toggle('d-none', !expanded);
                    });
                    toggleAllBtn.textContent = expanded ? 'Show Less' : 'View All';
                });
            }

            const confirmRenewalBtn = document.getElementById('confirmRenewalBtn');
            if (confirmRenewalBtn) {
                confirmRenewalBtn.addEventListener('click', async function() {
                    const notice = document.getElementById('renewalNoticeBox');
                    const verifyUrl = confirmRenewalBtn.dataset.verifyUrl;
                    confirmRenewalBtn.disabled = true;
                    confirmRenewalBtn.textContent = 'Checking status...';

                    try {
                        const response = await fetch(verifyUrl, {
                            headers: {
                                'Accept': 'application/json'
                            }
                        });
                        const data = await response.json();

                        if (response.ok && data.success) {
                            if (notice) {
                                notice.textContent = 'Your active subscription mandate is ' + (data
                                        .cashfree_status || 'ACTIVE') +
                                    ' and renews automatically on your next billing date.';
                            }
                            setTimeout(function() {
                                window.location.reload();
                            }, 1200);
                        } else {
                            throw new Error(data.message || 'Unable to verify subscription status.');
                        }
                    } catch (error) {
                        if (notice) {
                            notice.textContent = error.message;
                        }
                        confirmRenewalBtn.disabled = false;
                        confirmRenewalBtn.textContent = 'Confirm Renewal';
                    }
                });
            }
        });
    </script>
@endsection
