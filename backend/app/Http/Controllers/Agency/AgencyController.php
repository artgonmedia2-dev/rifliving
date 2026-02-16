<?php

namespace App\Http\Controllers\Agency;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\AgencyUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AgencyController extends Controller
{
    /**
     * Agency dashboard — stats, recent activity.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $agency = $this->getUserAgency($user);

        if (!$agency) {
            return redirect()->route('agency.create')
                ->with('info', 'Vous n\'avez pas encore d\'agence. Créez-en une !');
        }

        $stats = [
            'members_count' => $agency->activeMembers()->count(),
            'listings_count' => $agency->listings()->count(),
            'bookings_count' => $agency->bookings()->count(),
            'messages_count' => $agency->messages()->count(),
        ];

        $members = $agency->members()
            ->withPivot('agency_role', 'status')
            ->orderByPivot('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentListings = $agency->listings()
            ->latest()
            ->limit(5)
            ->get();

        $agencyRole = $agency->getRoleOf($user);

        return view('agency.dashboard', compact('agency', 'stats', 'members', 'recentListings', 'agencyRole'));
    }

    /**
     * Team management page.
     */
    public function team()
    {
        $user = auth()->user();
        $agency = $this->getUserAgency($user);

        if (!$agency) {
            return redirect()->route('agency.create');
        }

        $members = $agency->members()
            ->withPivot('agency_role', 'status', 'created_at')
            ->orderByPivot('agency_role')
            ->get();

        $agencyRole = $agency->getRoleOf($user);
        $canManageTeam = in_array($agencyRole, ['owner', 'manager']);

        return view('agency.team', compact('agency', 'members', 'agencyRole', 'canManageTeam'));
    }

    /**
     * Invite a new member to the agency.
     */
    public function inviteMember(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'agency_role' => 'required|in:manager,agent,assistant',
        ]);

        $user = auth()->user();
        $agency = $this->getUserAgency($user);
        $agencyRole = $agency->getRoleOf($user);

        if (!in_array($agencyRole, ['owner', 'manager'])) {
            return back()->with('error', 'Vous n\'avez pas la permission d\'inviter des membres.');
        }

        if ($agency->hasReachedAgentLimit()) {
            return back()->with('error', 'Limite d\'agents atteinte pour votre plan.');
        }

        $invitee = User::where('email', $request->email)->first();

        if ($agency->hasMember($invitee)) {
            return back()->with('error', 'Cet utilisateur est déjà membre de l\'agence.');
        }

        $agency->members()->attach($invitee->id, [
            'agency_role' => $request->agency_role,
            'status' => 'active',
        ]);

        return back()->with('success', $invitee->name . ' a été ajouté à l\'agence.');
    }

    /**
     * Update a member's role.
     */
    public function updateRole(Request $request, $userId)
    {
        $request->validate([
            'agency_role' => 'required|in:manager,agent,assistant',
        ]);

        $user = auth()->user();
        $agency = $this->getUserAgency($user);
        $agencyRole = $agency->getRoleOf($user);

        if ($agencyRole !== 'owner') {
            return back()->with('error', 'Seul le propriétaire peut modifier les rôles.');
        }

        $agency->members()->updateExistingPivot($userId, [
            'agency_role' => $request->agency_role,
        ]);

        return back()->with('success', 'Rôle mis à jour avec succès.');
    }

    /**
     * Remove a member from the agency.
     */
    public function removeMember($userId)
    {
        $user = auth()->user();
        $agency = $this->getUserAgency($user);
        $agencyRole = $agency->getRoleOf($user);

        if (!in_array($agencyRole, ['owner', 'manager'])) {
            return back()->with('error', 'Permission refusée.');
        }

        // Cannot remove the owner
        $targetRole = $agency->getRoleOf(User::find($userId));
        if ($targetRole === 'owner') {
            return back()->with('error', 'Impossible de retirer le propriétaire de l\'agence.');
        }

        $agency->members()->detach($userId);

        return back()->with('success', 'Membre retiré de l\'agence.');
    }

    /**
     * Agency settings page.
     */
    public function settings()
    {
        $user = auth()->user();
        $agency = $this->getUserAgency($user);

        if (!$agency) {
            return redirect()->route('agency.create');
        }

        $agencyRole = $agency->getRoleOf($user);
        $canManageSettings = in_array($agencyRole, ['owner', 'manager']);

        return view('agency.settings', compact('agency', 'agencyRole', 'canManageSettings'));
    }

    /**
     * Update agency settings.
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();
        $agency = $this->getUserAgency($user);
        $agencyRole = $agency->getRoleOf($user);

        if (!in_array($agencyRole, ['owner', 'manager'])) {
            return back()->with('error', 'Permission refusée.');
        }

        $data = $request->only(['name', 'email', 'phone', 'address', 'city']);

        if ($request->hasFile('logo')) {
            if ($agency->logo) {
                Storage::disk('public')->delete($agency->logo);
            }
            $data['logo'] = $request->file('logo')->store('agencies/logos', 'public');
        }

        $agency->update($data);

        return back()->with('success', 'Paramètres de l\'agence mis à jour.');
    }

    /**
     * Show agency creation form.
     */
    public function create()
    {
        $user = auth()->user();
        $existingAgency = $this->getUserAgency($user);

        if ($existingAgency) {
            return redirect()->route('agency.dashboard')
                ->with('info', 'Vous avez déjà une agence.');
        }

        return view('agency.create');
    }

    /**
     * Store a new agency.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:agencies,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'logo' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();

        $data = $request->only(['name', 'email', 'phone', 'address', 'city']);
        $data['status'] = 'active';
        $data['subscription_plan'] = 'free';
        $data['max_agents'] = 5;
        $data['max_properties'] = 50;

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('agencies/logos', 'public');
        }

        $agency = Agency::create($data);

        // Attach the creator as the owner
        $agency->members()->attach($user->id, [
            'agency_role' => 'owner',
            'status' => 'active',
        ]);

        return redirect()->route('agency.dashboard')
            ->with('success', 'Votre agence a été créée avec succès !');
    }

    /**
     * Helper to get the user's current agency.
     */
    private function getUserAgency($user): ?Agency
    {
        return Agency::whereHas('members', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('agency_users.status', 'active');
        })->first();
    }
}
