<?php

namespace App\Listeners;

use App\Events\BookingStatusUpdated;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendBookingStatusUpdatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    public function __construct(
        private NotificationService $notificationService
    ) {}

    /**
     * Handle the event.
     */
    public function handle(BookingStatusUpdated $event): void
    {
        $booking = $event->booking;
        $client = $booking->client;
        
        $this->notificationService->notifyBookingStatusUpdated($client, $booking);
    }
}
