<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    /**
     * Redirect authenticated non-admin users to their role-specific dashboard
     * instead of allowing access to admin routes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If not authenticated or is admin, let the request through
        if (!$user || $user->role === 'admin') {
            return $next($request);
        }

        // Non-admin users should be redirected to their own dashboard
        $redirectUrl = match($user->role) {
            'semsar' => $user->is_verified ? route('semsar.dashboard') : route('auth.pending'),
            'proprietaire' => route('proprietaire.dashboard'),
            'client' => route('client.search'),
            default => '/',
        };

        return redirect($redirectUrl);
    }
}
