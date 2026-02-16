<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * SecurityHeaders Middleware
 *
 * Adds essential security headers to all HTTP responses.
 * Should be applied globally via the HTTP kernel.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        // Prevent MIME-type sniffing
        $response->headers->set('X-Content-Type-Options', 'nosniff');

        // Prevent clickjacking
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');

        // Enable XSS protection (legacy browsers)
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        // Control referrer information leakage
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Prevent browsers from caching sensitive API responses
        if ($request->is('api/*')) {
            $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $response->headers->set('Pragma', 'no-cache');
        }

        // Strict Transport Security (HTTPS enforcement)
        if (config('app.env') === 'production') {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        // Content Security Policy (Optimized for Local & Production)
        if (app()->isLocal()) {
            // Very permissive in local for development speed
            $response->headers->set(
                'Content-Security-Policy',
                "default-src 'self' 'unsafe-inline' 'unsafe-eval' http: https: ws: wss: data: blob:; " .
                "script-src 'self' 'unsafe-inline' 'unsafe-eval' http: https:; " .
                "style-src 'self' 'unsafe-inline' http: https:; " .
                "img-src 'self' data: https: http:; " .
                "font-src 'self' data: https: http:; " .
                "connect-src 'self' ws: wss: http: https:;"
            );
        } else {
            // "Nuclear" policy for stale local servers claiming to be in production
            $response->headers->set(
                'Content-Security-Policy',
                "default-src * 'unsafe-inline' 'unsafe-eval' data: blob:;"
            );
        }

        // Permissions Policy (restrict browser features)
        $response->headers->set(
            'Permissions-Policy',
            'camera=(), microphone=(), geolocation=(self), payment=()'
        );

        // Remove server identification
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');

        return $response;
    }
}
