<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Listing;
use App\Repositories\BookingRepository;
use App\Repositories\ListingRepository;
use App\Events\BookingCreated;
use App\Events\BookingStatusUpdated;
use Illuminate\Support\Facades\Log;

class BookingService
{
    public function __construct(
        private BookingRepository $bookingRepository,
        private ListingRepository $listingRepository
    ) {}

    /**
     * Crée une nouvelle réservation
     *
     * @param array $data
     * @param int $clientId
     * @return Booking
     * @throws \Exception
     */
    public function createBooking(array $data, int $clientId): Booking
    {
        $listing = $this->listingRepository->findById($data['listing_id']);

        if (!$listing) {
            throw new \Exception('Annonce non trouvée');
        }

        // Vérifier que le client ne réserve pas sa propre annonce
        if ($listing->user_id === $clientId) {
            throw new \Exception('Vous ne pouvez pas réserver votre propre annonce');
        }

        // Vérifier que l'annonce est disponible
        if ($listing->status !== 'disponible') {
            throw new \Exception('Cette annonce n\'est plus disponible');
        }

        // Vérifier si l'utilisateur a déjà réservé cette annonce
        if ($this->bookingRepository->hasBooking($clientId, $listing->id)) {
            throw new \Exception('Vous avez déjà réservé cette annonce');
        }

        $booking = $this->bookingRepository->create([
            'listing_id' => $data['listing_id'],
            'client_id' => $clientId,
            'requested_date' => $data['requested_date'],
            'message' => $data['message'] ?? null,
            'status' => 'en_attente',
        ]);

        // Dispatch event
        event(new BookingCreated($booking));

        return $booking->load(['listing', 'client']);
    }

    /**
     * Met à jour le statut d'une réservation
     *
     * @param int $bookingId
     * @param string $status
     * @param int $userId
     * @return Booking
     * @throws \Exception
     */
    public function updateBookingStatus(int $bookingId, string $status, int $userId): Booking
    {
        $booking = $this->bookingRepository->findById($bookingId);

        if (!$booking) {
            throw new \Exception('Réservation non trouvée');
        }

        // Vérifier que l'utilisateur a le droit de modifier cette réservation
        $listing = $booking->listing;
        $canUpdate = false;

        if ($userId === $listing->user_id) {
            // Le propriétaire peut confirmer/refuser
            $canUpdate = in_array($status, ['confirme', 'annule']);
        } elseif ($userId === $booking->client_id && $booking->status === 'en_attente') {
            // Le client peut annuler sa demande en attente
            $canUpdate = $status === 'annule';
        }

        if (!$canUpdate) {
            throw new \Exception('Vous n\'avez pas le droit de modifier cette réservation');
        }

        $this->bookingRepository->updateStatus($bookingId, $status);
        $booking->refresh();

        // Dispatch event
        event(new BookingStatusUpdated($booking->load(['listing', 'client'])));

        return $booking;
    }

    /**
     * Récupère les réservations d'un utilisateur
     *
     * @param int $userId
     * @param string $role
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserBookings(int $userId, string $role): \Illuminate\Database\Eloquent\Collection
    {
        if ($role === 'client') {
            return $this->bookingRepository->getByClientId($userId);
        } else {
            return $this->bookingRepository->getByOwnerId($userId);
        }
    }
}
