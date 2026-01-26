<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AdminMiddleware
 * 
 * This middleware ensures that only users with admin privileges can access
 * protected routes. Non-admin users will receive a 403 Forbidden response.
 */
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!$request->user()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if user has admin privileges
        // If is_admin is false or null, deny access
        if (!$request->user()->is_admin) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        // User is an admin, allow the request to proceed
        return $next($request);
    }
}
