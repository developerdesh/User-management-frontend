<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthApi
{
    /**
     * Handle an incoming request.
     * Checks for the presence of the 'api_token' in the session.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // 1. Check if the API token exists in the session
        if (!Session::has('api_token')) {
            // If token is missing, redirect to the login page ('auth' route)
            return redirect()->route('auth')->with('error', 'You must log in to access this page.');
        }

        // 2. Token exists, so proceed with the request
        return $next($request);
    }
}