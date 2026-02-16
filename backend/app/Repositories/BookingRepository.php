<?php

namespace App\Repositories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BookingRepository
{
    /**
     * Récupère une réservation par ID avec relations
     *
     * @param int $id
     * @return Booking|null
     */
    public function findById(int $id): ?Booking
    {
        return Booking::with(['listing', 'listing.owner', 'client'])
            ->find($id);
    }

    /**
     * Récupère les réservations d'un client
     *
     * @param int $clientId
     * @return Collection
     */
    public function getByClientId(int $clientId): Collection
    {
        return Booking::where('client_id', $clientId)
            ->with(['listing', 'listing.owner:id,name,phone,role,is_verified'])
            ->latest()
            ->get();
    }

    /**
     * Récupère les réservations pour les listings d'un propriétaire/semsar
     *
     * @param int $ownerId
     * @return Collection
     */
    public function getByOwnerId(int $ownerId): Collection
    {
        return Booking::whereHas('listing', function($q) use ($ownerId) {
                $q->where('user_id', $ownerId);
            })
            ->with(['client:id,name,email,phone', 'listing:id,title,price'])
            ->latest()
            ->get();
    }

    /**
     * Récupère les réservations d'un listing
     *
     * @param int $listingId
     * @return Collection
     */
    public function getByListingId(int $listingId): Collection
    {
        return Booking::where('listing_id', $listingId)
            ->with(['client:id,name,email,phone'])
            ->latest()
            ->get();
    }

    /**
     * Crée une nouvelle réservation
     *
     * @param array $data
     * @return Booking
     */
    public function create(array $data): Booking
    {
        return Booking::create($data);
    }

    /**
     * Met à jour une réservation
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $booking = Booking::findOrFail($id);
        return $booking->update($data);
    }

    /**
     * Met à jour le statut d'une réservation
     *
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function updateStatus(int $id, string $status): bool
    {
        $booking = Booking::findOrFail($id);
        return $booking->update(['status' => $status]);
    }

    /**
     * Supprime une réservation
     *
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool
    {
        $booking = Booking::findOrFail($id);
        return $booking->delete();
    }

    /**
     * Vérifie si un utilisateur a déjà réservé un listing
     *
     * @param int $clientId
     * @param int $listingId
     * @return bool
     */
    public function hasBooking(int $clientId, int $listingId): bool
    {
        return Booking::where('client_id', $clientId)
            ->where('listing_id', $listingId)
            ->exists();
    }

    /**
     * Récupère les réservations avec pagination
     *
     * @param array $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        $query = Booking::with(['listing', 'client']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['client_id'])) {
            $query->where('client_id', $filters['client_id']);
        }

        if (isset($filters['listing_id'])) {
            $query->where('listing_id', $filters['listing_id']);
        }

        return $query->latest()->paginate($perPage);
    }
}
