<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class BookingPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        // Tous les utilisateurs authentifiés peuvent voir leurs réservations
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Booking $booking): bool
    {
        // Le client peut voir sa réservation, le propriétaire de l'annonce aussi
        return $booking->client_id === $user->id 
            || $booking->listing->user_id === $user->id 
            || $user->role === 'admin';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        // Seuls les clients peuvent créer des réservations
        return $user->role === 'client';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Le propriétaire de l'annonce peut confirmer/refuser, le client peut annuler
        if ($user->role === 'admin') {
            return true;
        }
        
        if ($booking->listing->user_id === $user->id) {
            // Le propriétaire peut confirmer/refuser
            return true;
        }
        
        if ($booking->client_id === $user->id && $booking->status === 'en_attente') {
            // Le client peut annuler sa demande en attente
            return true;
        }
        
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Booking $booking): bool
    {
        // Seul le client peut supprimer sa propre réservation (annulation)
        return $booking->client_id === $user->id || $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Booking $booking): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Booking $booking): bool
    {
        return $user->role === 'admin';
    }
}
