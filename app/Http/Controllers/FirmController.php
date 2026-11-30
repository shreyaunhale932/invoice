<?php

namespace App\Http\Controllers;

use App\Models\Firm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

class FirmController extends Controller
{
    /**
     * Get the current admin's firm plan and limit summary.
     *
     * @return array<string, mixed>
     */
    private function firmPlanContext(): array
    {
        $admin = Auth::guard('admin')->user();
        $currentCount = Firm::count();

        if ($admin) {
            return $admin->firmPlanSummary($currentCount);
        }

        $limit = 1;
        $canAddFirm = $currentCount < $limit;

        return [
            'subscription' => null,
            'plan_key' => null,
            'plan_label' => 'No Active Plan',
            'has_active_plan' => false,
            'limit' => $limit,
            'current_count' => $currentCount,
            'is_unlimited' => false,
            'can_add_firm' => $canAddFirm,
            'limit_reached_message' => $canAddFirm
                ? null
                : 'Your current plan allows up to 1 firm. Please choose a plan to add more firms.',
        ];
    }

    /**
     * Display a listing of firms.
     */
    public function index()
    {
        $firms = Firm::all();
        $firmPlan = $this->firmPlanContext();

        return view('firms.index', compact('firms', 'firmPlan'));
    }

    /**
     * Show the form for creating a new firm.
     */
    public function create()
    {
        $firmPlan = $this->firmPlanContext();

        if (!$firmPlan['can_add_firm']) {
            return redirect()->route('firms.index')
                ->with('error', $firmPlan['limit_reached_message']);
        }

        return view('firms.create', compact('firmPlan'));
    }

    /**
     * Store a newly created firm in storage.
     */
    public function store(Request $request)
    {
        $firmPlan = $this->firmPlanContext();

        if (!$firmPlan['can_add_firm']) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $firmPlan['limit_reached_message'],
                    'redirect' => route('admin.subscription.plans'),
                ], 403);
            }

            return redirect()->route('firms.index')
                ->with('error', $firmPlan['limit_reached_message']);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'gstin' => 'nullable|string',
            'pan' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $firm = Firm::create($request->all());

        // Seed accounting data for the new firm
        Artisan::call('db:seed', ['--class' => 'AccountingSeeder']);

        // If it's the first firm, select it automatically
        if (Firm::count() === 1) {
            Session::put('selected_firm_id', $firm->id);
            Session::put('selected_firm_name', $firm->name);
            return redirect()->route('admin.dashboard')->with('success', 'First firm created and selected successfully.');
        }

        return redirect()->route('firms.index')->with('success', 'Firm created successfully.');
    }

    /**
     * Show the firm selection page.
     */
    public function select()
    {
        $firms = Firm::all();
        $firmPlan = $this->firmPlanContext();

        return view('firms.select', compact('firms', 'firmPlan'));
    }

    /**
     * Switch the active firm.
     */
    public function switch(Request $request)
    {
        $request->validate([
            'firm_id' => 'required|exists:firms,id',
        ]);

        $firm = Firm::findOrFail($request->firm_id);
        Session::put('selected_firm_id', $firm->id);
        Session::put('selected_firm_name', $firm->name);

        return redirect()->route('admin.dashboard')->with('success', "Switched to {$firm->name} successfully.");
    }

    /**
     * Show the form for editing the specified firm.
     */
    public function edit($firm)
    {
        $firm = Firm::findOrFail($firm);  // ✅ get single record
        return view('firms.edit', compact('firm'));
    }

    /**
     * Update the specified firm in storage.
     */
    public function update(Request $request, $firm)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $firm = Firm::findOrFail($firm);
        $firm->update($request->all());

        if (Session::get('selected_firm_id') == $firm->id) {
            Session::put('selected_firm_name', $firm->name);
        }

        return redirect()->route('firms.index')->with('success', 'Firm updated successfully.');
    }

    /**
     * Remove the specified firm from storage.
     */
    public function destroy($id)
    {
        $firm = Firm::findOrFail($id);

        $selectedFirmId = Session::get('selected_firm_id');

        // If selected firm is being deleted and more than one firm exists
        if ($selectedFirmId == $firm->id && Firm::count() > 1) {
            return redirect()->back()
                ->with('error', 'Cannot delete the active firm. Please switch to another firm first.');
        }

        // Optional: prevent deleting last remaining firm
        if (Firm::count() == 1) {
            return redirect()->back()
                ->with('error', 'At least one firm must exist.');
        }

        $firm->delete();

        // Clear session if deleted firm was selected
        if ($selectedFirmId == $firm->id) {
            Session::forget('selected_firm_id');
            Session::forget('selected_firm_name');
        }

        return redirect()->route('firms.index')
            ->with('success', 'Firm deleted successfully.');
    }
}
