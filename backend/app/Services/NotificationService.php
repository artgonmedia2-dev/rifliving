<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\BookingCreatedNotification;
use App\Notifications\BookingStatusUpdatedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    /**
     * Envoie une notification de réservation créée
     *
     * @param User $owner
     * @param \App\Models\Booking $booking
     * @return void
     */
    public function notifyBookingCreated(User $owner, \App\Models\Booking $booking): void
    {
        try {
            $owner->notify(new BookingCreatedNotification($booking));
        } catch (\Exception $e) {
            Log::error('Erreur envoi notification réservation créée: ' . $e->getMessage());
        }
    }

    /**
     * Envoie une notification de changement de statut de réservation
     *
     * @param User $client
     * @param \App\Models\Booking $booking
     * @return void
     */
    public function notifyBookingStatusUpdated(User $client, \App\Models\Booking $booking): void
    {
        try {
            $client->notify(new BookingStatusUpdatedNotification($booking));
        } catch (\Exception $e) {
            Log::error('Erreur envoi notification statut réservation: ' . $e->getMessage());
        }
    }

    /**
     * Envoie une notification personnalisée
     *
     * @param User $user
     * @param string $title
     * @param string $message
     * @param array $data
     * @return void
     */
    public function sendCustomNotification(User $user, string $title, string $message, array $data = [], ?string $actionUrl = null, ?string $actionText = null): void
    {
        try {
            $user->notify(new \App\Notifications\CustomNotification(
                $title,
                $message,
                $data,
                $actionUrl,
                $actionText
            ));
            Log::info("Notification personnalisée envoyée à {$user->id}: {$title}");
        } catch (\Exception $e) {
            Log::error('Erreur envoi notification personnalisée: ' . $e->getMessage());
        }
    }
}
