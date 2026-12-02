<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\CmsBanner;
use App\Models\CmsSolution;
use App\Models\DemoRequest;
use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\TutorialVideo;
use App\Models\User;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class SuperAdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $period = $request->get('period', '30 Days');

        $totalBusinesses = Admin::count();
        $activeAdmins = Admin::where('status', 'active')->count();
        $inactiveAdmins = Admin::where('status', '!=', 'active')->count();
        $recentAdmins = Admin::latest()->take(5)->get();

        $totalDemoRequests = DemoRequest::count();
        $totalVisitors = Visitor::count();

        // 7-day registration growth bar chart data
        $registrationLabels = [];
        $registrationValues = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $registrationLabels[] = $day->format('D');
            $registrationValues[] = Admin::whereDate('created_at', $day)->count();
        }

        // Dynamic greeting based on time of day
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
        $userName = Auth::user()->name ?? 'Super Admin';

        return view('SuperAdmin.dashboard', compact(
            'period',
            'totalBusinesses',
            'activeAdmins',
            'inactiveAdmins',
            'recentAdmins',
            'totalDemoRequests',
            'totalVisitors',
            'registrationLabels',
            'registrationValues',
            'greeting',
            'userName'
        ));
    }

    public function customers()
    {
        $users = Admin::latest()->get();
        $states = $this->indianStates();

        $totalUsers = $users->count();
        $activeUsers = $users->where('status', 'active')->count();
        $inactiveUsers = $users->where('status', '!=', 'active')->count();
        $thisMonthUsers = $users->filter(function ($u) {
            return $u->created_at && $u->created_at->isCurrentMonth();
        })->count();

        return view('SuperAdmin.customers', compact(
            'users',
            'states',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'thisMonthUsers'
        ));
    }

    public function orders()
    {
        return view('SuperAdmin.orders');
    }

    // public function subscribers()
    // {
    //     return view('SuperAdmin.subscribers');
    // }
    public function subscribers()
    {
        $subscriptions = DB::table('admin_subscriptions as s')
            ->leftJoin('admins as a', 'a.id', '=', 's.admin_id')
            ->select(
                's.*',
                'a.name as admin_name',
                'a.email as admin_email'
            )
            ->orderByDesc('s.id')
            ->get();

        // Fetch latest successful payment for each subscription
        $subscriptions->transform(function ($subscription) {
            $subscription->latest_payment = DB::table('subscription_payments')
                ->where('admin_subscription_id', $subscription->id)
                ->where('status', 'success')
                ->orderByDesc('id')
                ->first();

            return $subscription;
        });

        $totalSubscribers = DB::table('admin_subscriptions')
            ->distinct()
            ->count('admin_id');

        $activeSubscribers = DB::table('admin_subscriptions')
            ->where('status', 'active')
            ->distinct()
            ->count('admin_id');

        $expiredSubscribers = DB::table('admin_subscriptions')
            ->where('status', 'expired')
            ->distinct()
            ->count('admin_id');

        $totalTransaction = DB::table('subscription_payments')
            ->where('status', 'success')
            ->sum('amount');

        return view('SuperAdmin.subscribers', compact(
            'subscriptions',
            'totalSubscribers',
            'activeSubscribers',
            'expiredSubscribers',
            'totalTransaction'
        ));
    }

    public function plans()
    {
        return view('SuperAdmin.plans');
    }

    public function coupons()
    {
        return view('SuperAdmin.coupons');
    }

    public function leads()
    {
        $demoRequests = DemoRequest::latest()->get();
        $visitors = Visitor::latest()->get();

        $newLeadsCount = $demoRequests->where('status', 'Pending')->count() + $visitors->count();
        $qualifiedCount = $demoRequests->whereIn('status', ['Contacted', 'Scheduled'])->count();
        $proposalsCount = $demoRequests->where('status', 'Scheduled')->count();
        $wonCount = $demoRequests->where('status', 'Completed')->count();

        return view('SuperAdmin.leads', compact(
            'demoRequests',
            'visitors',
            'newLeadsCount',
            'qualifiedCount',
            'proposalsCount',
            'wonCount'
        ));
    }

    public function supportTickets()
    {
        return view('SuperAdmin.support-tickets');
    }

    public function reports()
    {
        $totalBusinesses = Admin::count();
        $activeBusinesses = Admin::where('status', 'active')->count();

        return view('SuperAdmin.reports', compact('totalBusinesses', 'activeBusinesses'));
    }

    public function websiteCms()
    {
        $banners = CmsBanner::firstOrCreate([]);
        $solutionsCount = CmsSolution::count();
        $faqsCount = Faq::count();
        $testimonialsCount = Testimonial::count();
        $videosCount = TutorialVideo::count();

        return view('SuperAdmin.website-cms', compact(
            'banners',
            'solutionsCount',
            'faqsCount',
            'testimonialsCount',
            'videosCount'
        ));
    }

    public function notifications()
    {
        return view('SuperAdmin.notifications');
    }

    public function activityLogs()
    {
        return view('SuperAdmin.activity-logs');
    }

    public function adminTeam()
    {
        $superAdmins = User::where('role', 'superadmin')->get();

        return view('SuperAdmin.admin-team', compact('superAdmins'));
    }

    public function staffUsers()
    {
        $users = User::all();

        return view('SuperAdmin.staff-users', compact('users'));
    }

    public function settingsPage()
    {
        return view('SuperAdmin.settings');
    }

    public function createAdmin()
    {
        $users = Admin::all();
        $states = $this->indianStates();
        return view('UserManagement/users', compact('users', 'states'));
    }

    public function storeAdmin(Request $request, \App\Services\TenantService $tenantService)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username',
            'email' => 'required|email|unique:admins,email',
            'phone' => 'required|string|max:15',
            'company' => 'nullable|string|max:255',
            'password' => 'required|min:6|confirmed',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'pincode' => 'nullable|string',
        ]);

        $stateCodes = Admin::indianStateCodes();
        $stateCode = $request->filled('state') ? ($stateCodes[$request->state] ?? null) : null;

        $admin = Admin::create([
            'name' => $request->first_name . ' ' . $request->last_name,
            'username' => $request->username,
            'email' => $request->email,
            'company' => $request->company,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => $request->status,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'state_code' => $stateCode,
            'pincode' => $request->pincode,
            'verification_status' => 'verified',
            'is_profile_completed' => $request->filled('city') && $request->filled('state'),
        ]);

        try {
            $dbName = $tenantService->createTenant($admin);
            $admin->update(['db_name' => $dbName]);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Admin created but database setup failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Admin added and database initialized successfully.');
    }

    public function updateAdmin(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'phone' => 'required|string|max:15',
            'company' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'state' => 'nullable|string',
            'pincode' => 'nullable|string',
            'password' => 'nullable|min:6',
        ]);

        $stateCodes = Admin::indianStateCodes();
        $stateCode = $request->filled('state') ? ($stateCodes[$request->state] ?? $admin->state_code) : $admin->state_code;

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'company' => $request->company,
            'status' => $request->status,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'state_code' => $stateCode,
            'pincode' => $request->pincode,
            'is_profile_completed' => $request->filled('city') && $request->filled('state'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->back()->with('success', 'Admin updated successfully.');
    }

    public function destroyAdmin($id)
    {
        $admin = Admin::findOrFail($id);

        try {
            DB::beginTransaction();

            $dbName = $admin->db_name;
            $admin->delete();

            if (!empty($dbName)) {
                DB::statement("DROP DATABASE IF EXISTS `{$dbName}`");
            }

            DB::commit();

            return redirect()->back()->with('success', 'Admin and tenant database deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Failed to delete admin', [
                'admin_id' => $id,
                'database' => $admin->db_name,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Failed to delete admin: ' . $e->getMessage());
        }
    }

    public function settings()
    {
        return view('Settings/settings');
    }

    private function indianStates(): array
    {
        return [
            'Andhra Pradesh',
            'Arunachal Pradesh',
            'Assam',
            'Bihar',
            'Chhattisgarh',
            'Goa',
            'Gujarat',
            'Haryana',
            'Himachal Pradesh',
            'Jharkhand',
            'Karnataka',
            'Kerala',
            'Madhya Pradesh',
            'Maharashtra',
            'Manipur',
            'Meghalaya',
            'Mizoram',
            'Nagaland',
            'Odisha',
            'Punjab',
            'Rajasthan',
            'Sikkim',
            'Tamil Nadu',
            'Telangana',
            'Tripura',
            'Uttar Pradesh',
            'Uttarakhand',
            'West Bengal',
            'Andaman and Nicobar Islands',
            'Chandigarh',
            'Dadra and Nagar Haveli and Daman and Diu',
            'Delhi',
            'Jammu and Kashmir',
            'Ladakh',
            'Lakshadweep',
            'Puducherry',
        ];
    }
}
