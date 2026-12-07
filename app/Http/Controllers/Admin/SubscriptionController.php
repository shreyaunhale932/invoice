<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminSubscription;
use App\Models\SubscriptionInvoice;
use App\Models\SubscriptionPayment;
use App\Services\CashfreeSubscriptionService;
use App\Services\SubscriptionInvoiceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class SubscriptionController extends Controller
{
    private function planCatalog(): array
    {
        return [
            'basic' => [
                'key' => 'basic',
                'name' => 'Basic',
                'subtitle' => 'FOR SMALL STORES',
                'is_popular' => false,
                'description' => 'Essential billing and inventory tools to run your jewellery store with confidence.',
                'stores' => '1 Store',
                'users' => '5 Users',
                'trial_text' => '30 days free · Cancel anytime',
                'monthly' => [
                    'name' => 'Basic Monthly',
                    'amount' => 2973.60,
                    'base_amount' => 2520,
                    'cut_price' => 3500,
                    'discount_badge' => 'SAVE 15%',
                    'billing_note' => 'Billed monthly ',
                ],
                'yearly' => [
                    'name' => 'Basic Yearly',
                    'amount' => 34810,
                    'base_amount' => 29500,
                    'monthly_equivalent' => 2520,
                    'cut_price' => 3500,
                    'discount_badge' => 'SAVE 29%',
                    'billing_note' => 'Billed annually ',
                ],
                'features' => [
                    'Create and manage invoices',
                    'Basic inventory tracking',
                    'GST-ready invoices',
                    'Multi-user access',
                    'Customer management',
                    'Gold & silver rate entry',
                    'WhatsApp bill sharing',
                    'Daily sales summary',
                    'Purchase Management',
                ],
            ],
            'pro' => [
                'key' => 'pro',
                'name' => 'Pro',
                'subtitle' => "FOR GROWING\nBUSINESSES",
                'is_popular' => true,
                'popular_badge' => 'MOST POPULAR',
                'description' => 'Faster billing, smart automation, and better control as your business grows.',
                'stores' => '5 Stores',
                'users' => '30 Users',
                'trial_text' => '30 days free · Cancel anytime',
                'monthly' => [
                    'name' => 'Pro Monthly',
                    'amount' => 4956,
                    'base_amount' => 4200,
                    'cut_price' => 5999,
                    'discount_badge' => 'SAVE 30%',
                    'billing_note' => 'Billed monthly ',
                ],
                'yearly' => [
                    'name' => 'Pro Yearly',
                    'amount' => 58646,
                    'base_amount' => 49700,
                    'monthly_equivalent' => 4142,
                    'cut_price' => 5999,
                    'discount_badge' => 'SAVE 31%',
                    'billing_note' => 'Billed annually ',
                ],
                'features' => [
                    'Everything in Basic',
                    'Advanced inventory tracking',
                    'Low stock alerts',
                    'Customer purchase history',
                ],
                'feature_icon' => 'bi-check2-circle',
            ],
            'premium' => [
                'key' => 'premium',
                'name' => 'Premium',
                'subtitle' => "FOR ESTABLISHED\nTEAMS",
                'is_popular' => false,
                'description' => 'Complete operational control with powerful reporting and priority assistance.',
                'stores' => '20 Stores',
                'users' => '100 Users',
                'trial_text' => '30 days free · Cancel anytime',
                'monthly' => [
                    'name' => 'Premium Monthly',
                    'amount' => 7351.40,
                    'base_amount' => 6230,
                    'cut_price' => 8999,
                    'discount_badge' => 'SAVE 31%',
                    'billing_note' => 'Billed monthly ',
                ],
                'yearly' => [
                    'name' => 'Premium Yearly',
                    'amount' => 81774,
                    'base_amount' => 69300,
                    'monthly_equivalent' => 5775,
                    'cut_price' => 8999,
                    'discount_badge' => 'SAVE 36%',
                    'billing_note' => 'Billed annually ',
                ],
                'features' => [
                    'Everything in Pro',
                    'Advanced reports & analysis',
                    'Excel & PDF exports',
                    'Priority support',
                    'Monthly business review',
                ],
            ],
        ];
    }

    private function resolvePlanKey(?AdminSubscription $subscription): ?string
    {
        return $subscription?->resolvePlanKey();
    }

    public function create(Request $request, CashfreeSubscriptionService $cashfree)
    {
        $request->validate([
            'plan_type' => 'required|in:basic,pro,premium',
            'billing_cycle' => 'required|in:monthly,yearly',
        ]);

        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.',
            ], 401);
        }

        // Prevent another subscription while one is active
        $activeSubscription = AdminSubscription::where('admin_id', $admin->id)
            ->whereIn('status', ['active', 'paused'])
            ->exists();

        if ($activeSubscription) {
            return response()->json([
                'success' => false,
                'message' => 'You already have an active or paused subscription. Please resume or cancel it before purchasing another plan.',
            ], 422);
        }

        $planType = $request->plan_type;
        $billingCycle = $request->billing_cycle;
        $catalog = $this->planCatalog();
        $plan = $catalog[$planType][$billingCycle] ?? null;

        $planId = config("cashfree.plans.{$planType}.{$billingCycle}");

        if (!$plan || !$planId) {
            return response()->json([
                'success' => false,
                'message' => 'Selected subscription plan is not configured yet.',
            ], 422);
        }

        // Unique merchant subscription reference
        $subscriptionId = 'JELERP_' . $admin->id . '_' . strtoupper(Str::random(10));

        // Save pending subscription
        $subscription = AdminSubscription::create([
            'admin_id' => $admin->id,
            'plan_name' => $plan['name'],
            'billing_cycle' => $billingCycle,
            'amount' => $plan['amount'],
            'currency' => 'INR',
            'cashfree_plan_id' => $planId,
            'cashfree_subscription_id' => $subscriptionId,
            'status' => 'pending',
        ]);

        try {
            $returnUrl = route('admin.subscription.return');

            $response = $cashfree->createSubscription(
                $admin,
                $planId,
                $subscriptionId,
                $returnUrl
            );

            $subscription->update([
                'cf_subscription_id' => $response['cf_subscription_id'] ?? null,
                'subscription_session_id' => $response['subscription_session_id'] ?? null,
                'cashfree_status' => $response['subscription_status'] ?? null,
                'authorization_status' =>
                $response['authorization_details']['authorization_status'] ?? null,
                'next_schedule_date' => $response['next_schedule_date'] ?? null,
            ]);

            $request->session()->put('pending_subscription_id', $subscription->id);

            return response()->json([
                'success' => true,
                'message' => 'Subscription created successfully.',
                'subscription_id' => $subscription->id,
                'subscription_session_id' =>
                $response['subscription_session_id'] ?? null,
                'cashfree_status' => $response['subscription_status'] ?? null,
            ]);
        } catch (Throwable $e) {
            $subscription->update([
                'status' => 'failed',
            ]);

            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to create subscription. Please try again.',
            ], 500);
        }
    }

    /**
     * Fetch the latest subscription status from Cashfree and update the local record.
     *
     * @return array{cashfree_status: ?string, authorization_status: ?string, local_status: string}
     */
    private function syncSubscriptionWithCashfree(AdminSubscription $subscription, CashfreeSubscriptionService $cashfree): array
    {
        $response = $cashfree->getSubscription(
            $subscription->cashfree_subscription_id
        );

        $cashfreeStatus = $response['subscription_status'] ?? null;
        $authorizationStatus = $response['authorization_details']['authorization_status'] ?? null;

        $subscription->update([
            'cashfree_status' => $cashfreeStatus,
            'authorization_status' => $authorizationStatus,
            'next_schedule_date' => $response['next_schedule_date'] ?? null,
        ]);

        // Activate only after Cashfree confirms ACTIVE
        if ($cashfreeStatus === 'ACTIVE') {
            $startedAt = $subscription->started_at ?? now();
            $subscription->update([
                'status' => 'active',
                'started_at' => $startedAt,
                'ends_at' => $subscription->ends_at ?? $subscription->calculatePeriodEnd($startedAt),
            ]);
        }

        return [
            'cashfree_status' => $cashfreeStatus,
            'authorization_status' => $authorizationStatus,
            'local_status' => $subscription->fresh()->status,
        ];
    }

    /**
     * Stateless landing endpoint for Cashfree's return_url.
     *
     * Runs without session/cookie middleware so cross-site POST redirects from Cashfree
     * (where SameSite=Lax cookies are omitted) do not overwrite the active login cookie.
     */
    public function handleReturn(Request $request)
    {
        $completePath = parse_url(route('admin.subscription.return.complete'), PHP_URL_PATH)
            ?: '/plan-subscription/return-complete';

        $query = $request->query();
        if (!empty($query)) {
            $completePath .= '?' . http_build_query($query);
        }

        return response()
            ->view('subscription.return', ['redirectUrl' => $completePath])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    /**
     * Authenticated return completion handler reached via same-origin navigation.
     */
    public function returnComplete(Request $request, CashfreeSubscriptionService $cashfree)
    {
        $admin = Auth::guard('admin')->user();
        $pendingId = $request->session()->pull('pending_subscription_id');

        $subscription = AdminSubscription::where('admin_id', $admin->id)
            ->when($pendingId, fn($query) => $query->where('id', $pendingId))
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        if (!$subscription && $pendingId) {
            $subscription = AdminSubscription::where('admin_id', $admin->id)
                ->where('status', 'pending')
                ->latest('id')
                ->first();
        }

        if ($subscription) {
            try {
                $this->syncSubscriptionWithCashfree($subscription, $cashfree);
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('admin.subscription.index')
            ->with('success', 'Cashfree subscription authorization completed. Your subscription status will be updated shortly.');
    }

    public function verify($id, CashfreeSubscriptionService $cashfree)
    {
        $admin = Auth::guard('admin')->user();

        // Find this admin's subscription in the central database
        $subscription = AdminSubscription::where('id', $id)
            ->where('admin_id', $admin->id)
            ->firstOrFail();

        try {
            $syncResult = $this->syncSubscriptionWithCashfree($subscription, $cashfree);

            return response()->json([
                'success' => true,
                'cashfree_status' => $syncResult['cashfree_status'],
                'authorization_status' => $syncResult['authorization_status'],
                'local_status' => $syncResult['local_status'],
                'message' => 'Subscription status verified.',
            ]);
        } catch (Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Unable to verify subscription with Cashfree.',
            ], 500);
        }
    }

    public function index()
    {
        $admin = Auth::guard('admin')->user();

        $activeSubscription = AdminSubscription::where('admin_id', $admin->id)
            ->whereIn('status', ['active', 'paused'])
            ->latest('id')
            ->first();

        $summary = null;

        if ($activeSubscription) {
            $cycle = strtolower((string) ($activeSubscription->billing_cycle ?: 'monthly'));
            $isYearly = $cycle === 'yearly';

            $purchaseDate = $activeSubscription->started_at ?? $activeSubscription->created_at ?? Carbon::now();
            $expiryDate = $activeSubscription->ends_at ?? $activeSubscription->calculatePeriodEnd($purchaseDate);

            $totalDays = max(1, (int) $purchaseDate->copy()->startOfDay()->diffInDays($expiryDate->copy()->startOfDay(), false));
            $daysRemaining = max(0, (int) Carbon::now()->startOfDay()->diffInDays($expiryDate->copy()->startOfDay(), false));
            $elapsedDays = max(0, $totalDays - $daysRemaining);
            $progressPercent = (int) min(100, max(5, round(($elapsedDays / $totalDays) * 100)));

            $renewalTotal = (float) $activeSubscription->amount;
            $renewalBase = round($renewalTotal / 1.18, 2);
            $renewalGst = round($renewalTotal - $renewalBase, 2);

            $planKey = $this->resolvePlanKey($activeSubscription);
            $shortName = $planKey ? ucfirst($planKey) : $activeSubscription->plan_name;

            $catalog = $this->planCatalog();
            $displayAmount = $catalog[$planKey][$cycle]['base_amount'] ?? $renewalBase;

            $summary = [
                'plan_title' => str_contains(strtolower($activeSubscription->plan_name), 'plan')
                    ? $activeSubscription->plan_name
                    : ($shortName . ' Plan'),
                'plan_short' => $shortName,
                'plan_key' => $planKey,
                'billing_cycle' => $cycle,
                'billing_cycle_label' => $isYearly ? 'Yearly' : 'Monthly',
                'billing_period_text' => $isYearly ? 'Yearly billing' : 'Monthly billing',
                'duration_label' => $isYearly ? '12 months' : '1 month',
                'display_monthly' => $displayAmount,
                'renewal_base' => $renewalBase,
                'renewal_gst' => $renewalGst,
                'renewal_total' => $renewalTotal,
                'purchase_date' => $purchaseDate->format('d M Y'),
                'expiry_date' => $expiryDate->format('d M Y'),
                'days_remaining' => $daysRemaining,
                'progress_percent' => $progressPercent,
                'display_amount' => $displayAmount,
                'display_unit' => $isYearly ? '/ year' : '/ month',
                'status' => strtolower($activeSubscription->status),
            ];
        }

        $payments = SubscriptionPayment::with(['subscription', 'invoice'])
            ->whereHas('subscription', function ($query) use ($admin) {
                $query->where('admin_id', $admin->id);
            })
            ->latest('id')
            ->get();

        return view('subscription.index', compact('activeSubscription', 'summary', 'payments'));
    }

    public function plans()
    {
        $admin = Auth::guard('admin')->user();

        $activeSubscription = AdminSubscription::where('admin_id', $admin->id)
            ->whereIn('status', ['active', 'paused'])
            ->latest('id')
            ->first();

        $activePlanKey = $this->resolvePlanKey($activeSubscription);
        $activeCycle = $activeSubscription ? strtolower((string) $activeSubscription->billing_cycle) : null;
        $plans = $this->planCatalog();

        return view('subscription.plans', compact('activeSubscription', 'activePlanKey', 'activeCycle', 'plans'));
    }

    public function downloadInvoice(SubscriptionInvoice $invoice, SubscriptionInvoiceService $invoiceService)
    {
        $admin = Auth::guard('admin')->user();
        $invoice->load('subscription');

        if (!$invoice->subscription || (int) $invoice->subscription->admin_id !== (int) $admin->id) {
            abort(403, 'Unauthorized invoice access.');
        }

        if (!$invoice->pdf_path || !Storage::disk('local')->exists($invoice->pdf_path)) {
            $invoice = $invoiceService->generatePdf($invoice);
        }

        $filename = str_replace('/', '_', $invoice->invoice_number) . '.pdf';

        return Storage::disk('local')->download($invoice->pdf_path, $filename);
    }
    private function getManageableSubscription(string $status): AdminSubscription
    {
        $admin = Auth::guard('admin')->user();

        return AdminSubscription::where('admin_id', $admin->id)
            ->where('status', $status)
            ->latest('id')
            ->firstOrFail();
    }

    /**
     * Pause subscription immediately.
     */
    public function pause(CashfreeSubscriptionService $cashfree)
    {
        try {
            $subscription = $this->getManageableSubscription('active');

            $cashfree->manageSubscription(
                $subscription->cashfree_subscription_id,
                'PAUSE'
            );

            $subscription->update([
                'status' => 'paused',
                'cashfree_status' => 'PAUSED',
            ]);

            return back()->with('success', 'Subscription paused successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to pause subscription. Please try again.');
        }
    }

    /**
     * Resume a paused subscription.
     */
    public function resume(CashfreeSubscriptionService $cashfree)
    {
        try {
            $subscription = $this->getManageableSubscription('paused');

            // Fetch the latest schedule from Cashfree.
            $response = $cashfree->getSubscription(
                $subscription->cashfree_subscription_id
            );

            $nextSchedule = $response['next_schedule_date'] ?? null;

            // Prefer the next scheduled date returned by Cashfree.
            if ($nextSchedule && Carbon::parse($nextSchedule)->isFuture()) {
                $nextChargeDate = Carbon::parse($nextSchedule);
            } else {
                // If the previous schedule has passed, calculate the next billing date.
                $nextChargeDate = Carbon::now('Asia/Kolkata');

                if ($subscription->billing_cycle === 'yearly') {
                    $nextChargeDate->addYear();
                } else {
                    $nextChargeDate->addMonth();
                }

                $nextChargeDate->setTime(10, 0, 0);
            }

            $nextScheduledTime = $nextChargeDate
                ->timezone('Asia/Kolkata')
                ->toIso8601String();

            $cashfree->manageSubscription(
                $subscription->cashfree_subscription_id,
                'ACTIVATE',
                [
                    'next_scheduled_time' => $nextScheduledTime,
                ]
            );

            $subscription->update([
                'status' => 'active',
                'cashfree_status' => 'ACTIVE',
                'next_schedule_date' => $nextChargeDate,
            ]);

            return back()->with('success', 'Subscription resumed successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to resume subscription. Please try again.');
        }
    }

    /**
     * Cancel subscription.
     */
    public function cancel(CashfreeSubscriptionService $cashfree)
    {
        try {
            $subscription = $this->getManageableSubscription('active');

            $cashfree->manageSubscription(
                $subscription->cashfree_subscription_id,
                'CANCEL'
            );

            $subscription->update([
                'status' => 'cancelled',
                'cashfree_status' => 'CANCELLED',
                'cancelled_at' => now(),
            ]);

            return back()->with('success', 'Subscription cancelled successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'Unable to cancel subscription. Please try again.');
        }
    }
}
