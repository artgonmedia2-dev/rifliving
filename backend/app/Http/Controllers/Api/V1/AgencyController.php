<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Agency;
use App\Models\AgencyUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AgencyController extends BaseApiController
{
    /**
     * List all agencies (admin) or user's agencies.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $agencies = Agency::with(['members' => fn($q) => $q->limit(5)])
                ->paginate(15);
        } else {
            $agencies = $user->agencies()->wherePivot('status', 'active')->get();
        }

        return $this->success($agencies, 'Agences récupérées');
    }

    /**
     * Create a new agency.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:agencies,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return $this->error('Données invalides', 422, $validator->errors());
        }

        $agency = Agency::create($validator->validated());

        // The creator becomes the owner
        AgencyUser::create([
            'user_id' => Auth::id(),
            'agency_id' => $agency->id,
            'agency_role' => 'owner',
            'status' => 'active',
        ]);

        return $this->success($agency->load('members'), 'Agence créée avec succès', 201);
    }

    /**
     * Get agency details.
     */
    public function show(int $id)
    {
        $agency = Agency::with(['members', 'listings'])->findOrFail($id);

        $this->authorizeAgencyAccess($agency);

        return $this->success([
            'agency' => $agency,
            'stats' => [
                'total_members' => $agency->activeMembers()->count(),
                'total_properties' => $agency->listings()->count(),
                'total_bookings' => $agency->bookings()->count(),
                'agent_limit' => $agency->max_agents,
                'property_limit' => $agency->max_properties,
            ],
        ]);
    }

    /**
     * Update agency settings.
     */
    public function update(Request $request, int $id)
    {
        $agency = Agency::findOrFail($id);
        $this->authorizeAgencyAccess($agency, 'manage_settings');

        $data = $request->only(['name', 'email', 'phone', 'address', 'city']);

        if ($request->hasFile('logo')) {
            if ($agency->logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($agency->logo);
            }
            $data['logo'] = $request->file('logo')->store('agencies/logos', 'public');
        } elseif ($request->logo && is_string($request->logo)) {
            // Support for direct path or other string updates if needed
            $data['logo'] = $request->logo;
        }

        $agency->update($data);

        return $this->success($agency->fresh(), 'Agence mise à jour');
    }

    /**
     * Get agency analytics.
     */
    public function analytics(int $id)
    {
        $agency = Agency::findOrFail($id);
        $this->authorizeAgencyAccess($agency, 'view_analytics');

        $analytics = [
            'team' => [
                'total' => $agency->activeMembers()->count(),
                'by_role' => [
                    'managers' => $agency->members()->wherePivot('agency_role', 'manager')->count(),
                    'agents' => $agency->members()->wherePivot('agency_role', 'agent')->count(),
                    'assistants' => $agency->members()->wherePivot('agency_role', 'assistant')->count(),
                ],
            ],
            'properties' => [
                'total' => $agency->listings()->count(),
                'active' => $agency->listings()->where('status', 'disponible')->count(),
                'sold' => $agency->listings()->where('status', 'vendu')->count(),
                'rented' => $agency->listings()->where('status', 'loué')->count(),
            ],
            'bookings' => [
                'total' => $agency->bookings()->count(),
                'pending' => $agency->bookings()->where('status', 'en attente')->count(),
                'confirmed' => $agency->bookings()->where('status', 'confirmée')->count(),
            ],
            'limits' => [
                'agents_used' => $agency->activeMembers()->count(),
                'agents_max' => $agency->max_agents,
                'properties_used' => $agency->listings()->count(),
                'properties_max' => $agency->max_properties,
            ],
        ];

        return $this->success($analytics, 'Analytics agence');
    }

    /**
     * Authorize that the current user can access this agency.
     */
    private function authorizeAgencyAccess(Agency $agency, ?string $permission = null): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if (!$agency->hasMember($user)) {
            abort(403, 'Accès non autorisé à cette agence.');
        }

        if ($permission && !$user->hasAgencyPermission($permission, $agency->id)) {
            abort(403, "Permission '$permission' requise.");
        }
    }
}
