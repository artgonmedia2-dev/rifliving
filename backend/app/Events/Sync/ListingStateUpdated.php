<?php

namespace App\Events\Sync;

use App\Models\Listing;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ListingStateUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public Listing $listing,
        public string $changeType = 'update' // update, delete, status_change
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('public.listings'),
            new PrivateChannel('listings.' . $this->listing->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->listing->id,
            'status' => $this->listing->status,
            'price' => $this->listing->price,
            'change_type' => $this->changeType,
            'updated_at' => $this->listing->updated_at->toIso8601String(),
        ];
    }
}
