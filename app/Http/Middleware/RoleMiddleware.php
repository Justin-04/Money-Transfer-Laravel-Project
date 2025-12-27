<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // this is an extra safety check, an auth middleware layer preceeds this one
        if(!Auth::check()) {
            return redirect()->route('login');
        }

        $logged_in_user = Auth::user();
        \Log::info("RoleMiddleware: Logged in user role is: " . $logged_in_user->role);

        if (!in_array($logged_in_user->role, $roles)) {
            \Log::warning("RoleMiddleware: Unauthorized access attempt by user with role: " . $logged_in_user->role);
             return abort(401, "You are not authorized to access this route");
        }

        return $next($request);
    }
}
