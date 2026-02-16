<?php

namespace App\Http\Controllers;

use Exception;
use Log;
use App\Services\BookingService;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    use \App\Traits\ApiResponses;

    public function __construct(
        private BookingService $bookingService
    ) {}

    public function store(StoreBookingRequest $request)
    {
        try {
            $validated = $request->validated();
            $booking = $this->bookingService->createBooking($validated, $request->user()->id);
            return $this->success(new BookingResource($booking), 'Demande de visite envoyée', 201);
        } catch (Exception $e) {
            Log::error('Booking Store Error: ' . $e->getMessage());
            return $this->error($e->getMessage(), $e->getCode() ?: 500);
        }
    }
    
    public function myBookings(Request $request) {
        try {
            $user = $request->user();
            $bookings = $this->bookingService->getUserBookings($user->id, $user->role);
            return $this->success(BookingResource::collection($bookings));
        } catch (Exception $e) {
            Log::error('MyBookings Error: ' . $e->getMessage());
            return $this->error('Erreur lors de la récupération des réservations.', 500);
        }
    }

    public function updateStatus(UpdateBookingRequest $request, $id) {
        try {
            $validated = $request->validated();
            $booking = $this->bookingService->updateBookingStatus(
                $id, 
                $validated['status'], 
                $request->user()->id
            );
            return $this->success(new BookingResource($booking), 'Statut de la réservation mis à jour');
        } catch (Exception $e) {
            Log::error('Booking Status Update Error: ' . $e->getMessage());
            return $this->error($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
