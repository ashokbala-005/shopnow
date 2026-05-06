<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please login to access the admin panel.');
        }

        // Check if user is admin
        // Option 1: Check is_admin column (add to users table if needed)
        // if (!Auth::user()->is_admin) {
        //     abort(403, 'Access denied.');
        // }

        // Option 2 (simple): Check by email
        $adminEmails = explode(',', env('ADMIN_EMAILS', 'admin@shopnow.com'));
        if (!in_array(Auth::user()->email, $adminEmails)) {
            abort(403, 'Access denied. You are not an admin.');
        }

        return $next($request);
    }
}
