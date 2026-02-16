<?php

namespace App\Http\Middleware;

use App\Models\AgencyUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * TenantScope Middleware
 *
 * Resolves the authenticated user's active agency and injects
 * the agency_id into the request attributes. This value is then
 * picked up by the BelongsToAgency trait's global scope to
 * automatically filter all tenant-aware queries.
 *
 * Usage: Apply to route groups that require tenant isolation.
 *   - If user has an agency → scope everything to that agency.
 *   - If user is admin → no scope applied (global access).
 *   - If user has no agency → proceed without scope (backwards-compatible).
 */
class TenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return $next($request);
        }

        // Super admins bypass tenant scoping entirely
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Resolve active agency membership
        $membership = AgencyUser::where('user_id', $user->id)
            ->where('status', 'active')
            ->first();

        if ($membership) {
            // Inject tenant context into the request
            $request->attributes->set('agency_id', $membership->agency_id);
            $request->attributes->set('agency_role', $membership->agency_role);
        }

        return $next($request);
    }
}
