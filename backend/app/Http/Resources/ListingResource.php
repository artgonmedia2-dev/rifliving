<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'price' => (float) $this->price,
            'type' => $this->type,
            'category' => $this->category,
            'city' => $this->city,
            'district' => $this->district,
            'address' => $this->address,
            'surface' => (int) $this->surface,
            'rooms' => (int) $this->rooms,
            'bathrooms' => (int) $this->bathrooms,
            'latitude' => $this->latitude ? (float) $this->latitude : null,
            'longitude' => $this->longitude ? (float) $this->longitude : null,
            'photos' => $this->photos ?: [],
            'status' => $this->status,
            'is_featured' => (bool) $this->is_featured,
            'owner' => new UserResource($this->whenLoaded('owner')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
