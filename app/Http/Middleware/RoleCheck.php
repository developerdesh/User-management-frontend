<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     * Checks if the user's role matches any of the required roles.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  The required role names (e.g., 'admin', 'manager')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Get the role name that was stored in the session during dashboard load
        $userRole = Session::get('user_role');

        // If the user's role is not defined or is not in the required list of roles
        if (!$userRole || !in_array($userRole, $roles)) {
            // Redirect the user to the dashboard with an error message
            return redirect()->route('dashboard')->with('error', 'Access denied. You do not have the required role.');
        }

        return $next($request);
    }
}