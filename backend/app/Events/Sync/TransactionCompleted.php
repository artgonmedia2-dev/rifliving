<?php

namespace App\Events\Sync;

use App\Models\Booking;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransactionCompleted implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $version = '1.0'
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->booking->client_id),
            new PrivateChannel('user.' . $this->booking->listing->user_id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'transaction.completed',
            'version' => $this->version,
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'booking_id' => $this->booking->id,
                'listing_title' => $this->booking->listing->title,
                'amount' => $this->booking->listing->price,
                'status' => 'completed',
            ]
        ];
    }
}
