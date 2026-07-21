<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Blocks anyone who isn't signed in with role = 'admin' from reaching
     * the hotel-admin screens (booking approvals, catalog management).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->role !== 'admin') {
            abort(403, 'This area is reserved for Subo Hotel staff.');
        }

        return $next($request);
    }
}
