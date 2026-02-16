<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            abort(401, 'Non authentifié');
        }

        $userRole = auth()->user()->role;
        
        if (!in_array($userRole, $roles)) {
            abort(403, 'Accès non autorisé pour ce rôle');
        }

        // Vérification supplémentaire pour semsar
        if ($userRole === 'semsar' && !auth()->user()->is_verified) {
            abort(403, 'Votre compte semsar doit être vérifié avant de continuer');
        }

        return $next($request);
    }
}
