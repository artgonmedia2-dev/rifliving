<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Agency;
use App\Models\AgencyUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AgencyTeamController extends BaseApiController
{
    /**
     * List team members of an agency.
     */
    public function index(int $agencyId)
    {
        $agency = Agency::findOrFail($agencyId);
        $this->authorizeTeamAccess($agency);

        $members = $agency->members()
            ->select('users.id', 'users.name', 'users.email', 'users.phone', 'users.role')
            ->get()
            ->map(fn($user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'global_role' => $user->role,
                'agency_role' => $user->pivot->agency_role,
                'status' => $user->pivot->status,
                'joined_at' => $user->pivot->created_at->toIso8601String(),
            ]);

        return $this->success($members, 'Équipe récupérée');
    }

    /**
     * Invite / add a member to the agency.
     */
    public function store(Request $request, int $agencyId)
    {
        $agency = Agency::findOrFail($agencyId);
        $this->authorizeTeamAccess($agency, 'manage_team');

        $validator = Validator::make($request->all(), [
            'user_id' => 'required_without:email|exists:users,id',
            'email' => 'required_without:user_id|email|exists:users,email',
            'agency_role' => 'required|in:manager,agent,assistant',
        ]);

        if ($validator->fails()) {
            return $this->error('Données invalides', 422, $validator->errors());
        }

        // Check agent limit
        if ($agency->hasReachedAgentLimit()) {
            return $this->error(
                "Limite d'agents atteinte ({$agency->max_agents}). Passez à un plan supérieur.",
                403
            );
        }

        $userId = $request->user_id;
        if (!$userId && $request->email) {
            $userId = User::where('email', $request->email)->first()->id;
        }

        // Check if user is already a member
        if ($agency->hasMember(User::find($userId))) {
            return $this->error('Cet utilisateur est déjà membre de cette agence.', 409);
        }

        $membership = AgencyUser::create([
            'user_id' => $userId,
            'agency_id' => $agency->id,
            'agency_role' => $request->agency_role,
            'status' => 'active',
        ]);

        return $this->success($membership, 'Membre ajouté avec succès', 201);
    }

    /**
     * Update a member's role.
     */
    public function update(Request $request, int $agencyId, int $userId)
    {
        $agency = Agency::findOrFail($agencyId);
        $this->authorizeTeamAccess($agency, 'manage_team');

        $validator = Validator::make($request->all(), [
            'agency_role' => 'sometimes|in:manager,agent,assistant',
            'status' => 'sometimes|in:active,suspended',
        ]);

        if ($validator->fails()) {
            return $this->error('Données invalides', 422, $validator->errors());
        }

        $membership = AgencyUser::where('agency_id', $agencyId)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Cannot change owner role
        if ($membership->agency_role === 'owner') {
            return $this->error("Le rôle du propriétaire ne peut pas être modifié.", 403);
        }

        $membership->update($validator->validated());

        return $this->success($membership->fresh(), 'Membre mis à jour');
    }

    /**
     * Remove a member from the agency.
     */
    public function destroy(int $agencyId, int $userId)
    {
        $agency = Agency::findOrFail($agencyId);
        $this->authorizeTeamAccess($agency, 'manage_team');

        $membership = AgencyUser::where('agency_id', $agencyId)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Cannot remove the owner
        if ($membership->agency_role === 'owner') {
            return $this->error("Impossible de retirer le propriétaire de l'agence.", 403);
        }

        $membership->delete();

        return $this->success(null, 'Membre retiré de l\'agence');
    }

    /**
     * Authorize team management access.
     */
    private function authorizeTeamAccess(Agency $agency, ?string $permission = null): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if (!$agency->hasMember($user)) {
            abort(403, 'Accès non autorisé.');
        }

        if ($permission && !$user->hasAgencyPermission($permission, $agency->id)) {
            abort(403, "Permission '$permission' requise.");
        }
    }
}
