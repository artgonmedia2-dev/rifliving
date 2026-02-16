<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'listing_id' => $this->listing_id,
            'client_id' => $this->client_id,
            'requested_date' => $this->requested_date?->toIso8601String(),
            'status' => $this->status,
            'message' => $this->message,
            'listing' => new ListingResource($this->whenLoaded('listing')),
            'client' => new UserResource($this->whenLoaded('client')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
