<?php

namespace App\Events\Sync;

use App\Models\User;
use App\Models\LeadIntelligence;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeadAssigned implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public User $agent,
        public LeadIntelligence $lead,
        public string $version = '1.0'
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->agent->id),
            new PrivateChannel('lead.' . $this->lead->id),
        ];
    }

    public function broadcastWith(): array
    {
        return [
            'event' => 'lead.assigned',
            'version' => $this->version,
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'lead_id' => $this->lead->id,
                'client_name' => $this->lead->user->name,
                'score' => $this->lead->score,
                'classification' => $this->lead->classification,
            ],
            'metadata' => [
                'agent_id' => $this->agent->id,
            ]
        ];
    }
}
