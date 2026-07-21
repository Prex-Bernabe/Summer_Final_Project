<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if locale is set in session
        if (Session::has('locale')) {
            $locale = Session::get('locale');
        } elseif ($request->user()) {
            // If user is logged in, check their preference
            $locale = $request->user()->locale ?? config('app.locale');
        } else {
            $locale = config('app.locale');
        }

        // Validate locale
        if (! in_array($locale, ['en', 'tl'])) {
            $locale = 'en';
        }

        App::setLocale($locale);

        return $next($request);
    }
}
