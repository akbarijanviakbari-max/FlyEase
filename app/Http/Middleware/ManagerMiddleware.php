<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ManagerMiddleware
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
        
        // Manager routes are accessible by Managers (user_type == 2) and Admins (user_type != 1 && user_type != 2)
        if ($user->user_type == '2' || ($user->user_type != '1' && $user->user_type != '2')) {
            return $next($request);
        }

        abort(403, 'Unauthorized Access');
    }
}
