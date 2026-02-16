<?php

namespace App\Events\Sync;

use App\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserStatusChanged implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public User $user,
        public string $status, // online, offline, away
        public string $version = '1.0'
    ) {}

    public function broadcastOn(): array
    {
        return [
            new Channel('system.global'),
            new PrivateChannel('user.' . $this->user->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'user.status_changed',
            'version' => $this->version,
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'user_id' => $this->user->id,
                'status' => $this->status,
            ]
        ];
    }
}
