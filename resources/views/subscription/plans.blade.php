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

                <header class="page-header pricing-page-header">
                    <div class="page-header-copy">
                        <span class="eyebrow">AVAILABLE PLANS</span>
                        <h1>Choose the right JewelERP plan</h1>
                        <p>Compare features, benefits and team limits without leaving this page.</p>
                    </div>

                    <div class="pricing-header-actions">
                        <div class="billing-cycle-toggle" role="group" aria-label="Billing cycle">
                            <button class="billing-cycle-button {{ $activeCycle === 'monthly' ? 'active' : '' }}"
                                type="button" data-cycle="monthly"
                                aria-pressed="{{ $activeCycle === 'monthly' ? 'true' : 'false' }}">Monthly</button>
                            <button class="billing-cycle-button {{ $activeCycle !== 'monthly' ? 'active' : '' }}"
                                type="button" data-cycle="yearly"
                                aria-pressed="{{ $activeCycle !== 'monthly' ? 'true' : 'false' }}">Yearly</button>
                        </div>

                        <a class="pricing-close-button" href="{{ route('admin.subscription.index') }}"
                            aria-label="Close pricing plans">
                            <i class="bi bi-x-lg" aria-hidden="true"></i>
                        </a>
                    </div>
                </header>

                <div id="planAlertBox" class="alert alert-danger d-none mb-3" role="alert"></div>

                @php
                    $initialCycle = $activeCycle === 'monthly' ? 'monthly' : 'yearly';
                @endphp

                <div class="pricing-container">
                    @foreach ($plans as $key => $plan)
                        @php
                            $cycleData = $plan[$initialCycle];
                            $displayPrice = $cycleData['base_amount'];
                            $isCurrentPlan = $activeSubscription && $activePlanKey === $key;
                        @endphp
                        <div class="pricing-card {{ !empty($plan['is_popular']) ? 'popular-card' : '' }}">
                            @if (!empty($plan['is_popular']))
                                <div class="popular-badge">{{ $plan['popular_badge'] }}</div>
                            @endif

                            <div class="plan-top">
                                <div>
                                    <span class="plan-subtitle">{!! nl2br(e($plan['subtitle'])) !!}</span>
                                    <h2>{{ $plan['name'] }}</h2>
                                </div>

                                <span class="discount-badge plan-discount-badge"
                                    data-monthly="{{ $plan['monthly']['discount_badge'] }}"
                                    data-yearly="{{ $plan['yearly']['discount_badge'] }}">
                                    {{ $cycleData['discount_badge'] }}
                                </span>
                            </div>

                            <div class="plan-price">
                                <del class="plan-cut-price"
                                    data-monthly="₹{{ number_format($plan['monthly']['cut_price'], 0) }}"
                                    data-yearly="₹{{ number_format($plan['yearly']['cut_price'], 0) }}">
                                    ₹{{ number_format($cycleData['cut_price'], 0) }}
                                </del>
                                <div class="price">
                                    <strong class="plan-amount"
                                        data-monthly="₹{{ number_format($plan['monthly']['base_amount'], 0) }}"
                                        data-yearly="₹{{ number_format($plan['yearly']['base_amount'], 0) }}">
                                        ₹{{ number_format($displayPrice, 0) }}
                                    </strong>
                                    <span class="plan-price-period" data-monthly="/ month" data-yearly="/ year">
                                        {{ $initialCycle === 'yearly' ? '/ year' : '/ month' }}
                                    </span>
                                </div>
                                <small class="plan-billing-note" data-monthly="{{ $plan['monthly']['billing_note'] }}"
                                    data-yearly="{{ $plan['yearly']['billing_note'] }}">
                                    {{ $cycleData['billing_note'] }}
                                </small>
                            </div>

                            <p class="plan-description">{{ $plan['description'] }}</p>

                            <div class="plan-limits">
                                <div>
                                    <span>STORES</span>
                                    <strong>{{ $plan['stores'] }}</strong>
                                </div>
                                <div>
                                    <span>USERS</span>
                                    <strong>{{ $plan['users'] }}</strong>
                                </div>
                            </div>

                            @if ($isCurrentPlan)
                                <button type="button" class="plan-button current-button" disabled>
                                    {{ $activeSubscription->status === 'paused' ? 'Current Plan (Paused)' : 'Current Plan' }}
                                    <i class="bi bi-check2"></i>
                                </button>
                            @elseif ($activeSubscription)
                                <button type="button" class="plan-button" disabled
                                    title="Cancel your current subscription before choosing another plan">
                                    Cancel Current Plan First
                                </button>
                            @else
                                <button type="button" class="plan-button subscribe-plan-btn"
                                    data-plan="{{ $key }}" data-cycle="{{ $initialCycle }}">
                                    Upgrade
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            @endif

                            <p class="trial-text">{{ $plan['trial_text'] }}</p>

                            <div class="plan-divider"></div>

                            <h4>What's included</h4>

                            <ul class="feature-list {{ !empty($plan['feature_icon']) ? 'pro-features' : '' }}">
                                @foreach ($plan['features'] as $feature)
                                    <li>
                                        <i class="bi {{ $plan['feature_icon'] ?? 'bi-check2' }}"></i>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach

                    <!-- ENTERPRISE PLAN -->
                    <div class="pricing-card">
                        <div class="plan-top">
                            <div>
                                <span class="plan-subtitle">FOR LARGE JEWELLERY BUSINESSES</span>
                                <h2>Enterprise</h2>
                            </div>
                        </div>

                        <div class="enterprise-price">
                            <h2>Custom Quote</h2>
                        </div>

                        <p class="plan-description enterprise-description">
                            Flexible enterprise solutions designed for large jewellery businesses with custom requirements.
                        </p>

                        <div class="plan-limits">
                            <div>
                                <span>STORES</span>
                                <strong>Custom</strong>
                            </div>
                            <div>
                                <span>USERS</span>
                                <strong>Custom</strong>
                            </div>
                        </div>

                        <a href="mailto:support@jewelerp.in?subject=Enterprise%20Plan%20Enquiry"
                            class="plan-button enterprise-button">
                            Contact Sales
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <div class="enterprise-space"></div>

                        <div class="plan-divider"></div>

                        <h4>What's included</h4>

                        <ul class="feature-list">
                            <li><i class="bi bi-check2"></i>Custom store limits</li>
                            <li><i class="bi bi-check2"></i>Custom user limits</li>
                            <li><i class="bi bi-check2"></i>Tailored business solutions</li>
                            <li><i class="bi bi-check2"></i>Dedicated assistance</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedCycle = "{{ $initialCycle }}";
            const cycleButtons = document.querySelectorAll('.billing-cycle-button');
            const alertBox = document.getElementById('planAlertBox');

            function showPlanError(message) {
                if (!alertBox) {
                    alert(message);
                    return;
                }
                alertBox.textContent = message;
                alertBox.classList.remove('d-none');
                alertBox.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }

            cycleButtons.forEach(function(button) {
                button.addEventListener('click', function() {
                    selectedCycle = button.dataset.cycle;

                    cycleButtons.forEach(function(btn) {
                        const isActive = btn === button;
                        btn.classList.toggle('active', isActive);
                        btn.setAttribute('aria-pressed', String(isActive));
                    });

                    document.querySelectorAll(
                            '.plan-discount-badge, .plan-cut-price, .plan-amount, .plan-billing-note, .plan-price-period'
                            )
                        .forEach(function(el) {
                            if (el.dataset[selectedCycle]) {
                                el.textContent = el.dataset[selectedCycle];
                            }
                        });

                    document.querySelectorAll('.subscribe-plan-btn').forEach(function(btn) {
                        btn.dataset.cycle = selectedCycle;
                    });
                });
            });

            document.querySelectorAll('.subscribe-plan-btn').forEach(function(button) {
                button.addEventListener('click', async function() {
                    if (alertBox) {
                        alertBox.classList.add('d-none');
                    }

                    const originalHtml = button.innerHTML;
                    button.disabled = true;
                    button.textContent = 'Please wait...';

                    try {
                        const response = await fetch(
                            "{{ route('admin.subscription.create') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    plan_type: button.dataset.plan,
                                    billing_cycle: button.dataset.cycle ||
                                        selectedCycle
                                })
                            });

                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Subscription creation failed.');
                        }

                        const cashfree = Cashfree({
                            mode: "{{ config('cashfree.environment', 'sandbox') === 'production' ? 'production' : 'sandbox' }}"
                        });

                        cashfree.subscriptionsCheckout({
                            subsSessionId: result.subscription_session_id,
                            redirectTarget: '_self'
                        });
                    } catch (error) {
                        showPlanError(error.message);
                        button.disabled = false;
                        button.innerHTML = originalHtml;
                    }
                });
            });
        });
    </script>
@endsection
