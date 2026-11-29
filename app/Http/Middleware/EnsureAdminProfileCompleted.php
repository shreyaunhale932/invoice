<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminProfileCompleted
{
    /**
     * Restrict admin access to software routes until first-login profile details are completed.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();

            if (!$admin->hasCompletedProfile()) {
                $allowedRoutes = [
                    'admin.complete-profile',
                    'admin.complete-profile.store',
                    'logout',
                ];

                if (!$request->routeIs($allowedRoutes)) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Please complete your profile details (city, state, address, pincode) before using the software.',
                            'redirect' => route('admin.complete-profile'),
                        ], 403);
                    }

                    return redirect()->route('admin.complete-profile')
                        ->with('info', 'Please complete your business and location details (city, state, address, pincode) to access the software.');
                }
            }
        }

        return $next($request);
    }
}
