<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckVendorExpired
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        
        if ($user && $user->role === 'vendor' && $user->vendor) {
            $vendor = $user->vendor;
            
            if ($vendor->isExpired() || $vendor->vendor_status === 'expired') {
                return redirect()
                    ->route('vendor.dashboard')
                    ->with('error', 'Your vendor registration has expired. Please contact administrator for renewal.');
            }
        }
        
        return $next($request);
    }
}