<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

/** Fortify has no sign-up limiter: max 5 new accounts per IP per hour (plus the honeypot field). */
class ThrottleSignups
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post') && $request->is('register')) {
            $key = 'signup:'.$request->ip();
            abort_if(RateLimiter::tooManyAttempts($key, 5), 429, 'Too many sign-ups from this connection. Please try again later.');
            RateLimiter::hit($key, 3600);
        }

        return $next($request);
    }
}
