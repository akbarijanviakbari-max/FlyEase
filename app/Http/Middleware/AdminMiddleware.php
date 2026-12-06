<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please log in to access this page.');
        }

        $user = auth()->user();
        
        // Admin is any user_type other than '1' (Customer) and '2' (Manager). e.g., '3' or '0'
        if ($user->user_type != '1' && $user->user_type != '2') {
            return $next($request);
        }

        abort(403, 'Unauthorized Access');
    }
}
