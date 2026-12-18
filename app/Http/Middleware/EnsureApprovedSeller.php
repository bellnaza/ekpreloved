<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Seller area: approved sellers only; everyone else is sent to the "Sell with EK" page. */
class EnsureApprovedSeller
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! \App\Models\Setting::marketplaceOn() || ! $request->user()?->isApprovedSeller()) {
            return redirect()->route('sell');
        }

        return $next($request);
    }
}
