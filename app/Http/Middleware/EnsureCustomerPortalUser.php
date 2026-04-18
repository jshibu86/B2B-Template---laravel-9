<?php

namespace App\Http\Middleware;

use App\Support\PortalAccess;
use Closure;
use Illuminate\Http\Request;

class EnsureCustomerPortalUser
{
    public function handle(Request $request, Closure $next)
    {
        if (!PortalAccess::isCustomer($request->user())) {
            return redirect()->route("admin-portal.dashboard");
        }

        return $next($request);
    }
}
