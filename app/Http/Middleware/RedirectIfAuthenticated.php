<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if (Auth::guard('admin')->check() && ($request->is('admin/login'))) {
            return redirect()->route(ADMIN_HOME);
        }
        if (Auth::user() && ($request->is('/login') || $request->is('regiser'))) {
            return redirect()->route(ROUTE_FE_HOME);
        }
        return $next($request);
    }
}
