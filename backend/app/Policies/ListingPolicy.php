<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ListingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir les annonces
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Listing $listing): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir une annonce
        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Seuls les semsars, propriétaires et admins peuvent créer des annonces
        if (!in_array($user->role, ['semsar', 'proprietaire', 'admin'])) {
            return false;
        }

        // Si c'est un semsar, il doit être vérifié
        if ($user->role === 'semsar' && !$user->is_verified) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Listing $listing): bool
    {
        // Seul le propriétaire de l'annonce ou un admin peut la modifier
        return $listing->user_id === $user->id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Listing $listing): bool
    {
        // Seul le propriétaire de l'annonce ou un admin peut la supprimer
        return $listing->user_id === $user->id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Listing $listing): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Listing $listing): bool
    {
        return $user->role === 'admin';
    }
}
