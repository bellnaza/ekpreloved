<?php

use App\Http\Middleware\EnsureApprovedSeller;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\ThrottleSignups;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // SecurePay posts back from its own domain, so it cannot send our CSRF token.
        // These endpoints are protected by the HMAC checksum instead.
        $middleware->validateCsrfTokens(except: ['payment/securepay/callback', 'payment/securepay/return']);
        // cPanel / Cloudflare sit in front of the app
        $middleware->trustProxies(at: '*');
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: [ThrottleSignups::class]);
        $middleware->alias(['seller' => EnsureApprovedSeller::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
